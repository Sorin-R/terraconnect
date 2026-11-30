import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import * as SkeletonUtils from 'three/addons/utils/SkeletonUtils.js';
import { Avatar } from './avatar.js';
import { REFLECT_LAYER } from './reflection.js';

/*
 * Rigged human avatar: the Quaternius CC0 mannequin from the supplied bundle
 * (public/models/humanoid.glb: 65-joint skin, in-place clips Idle / Walk / Run, ~1.83 m, faces +Z).
 * Adapted from the bundle's avatar.js for this project's Three.js version and controller:
 *  - the controller owns position and heading; the clips only animate the body,
 *  - Idle / Walk / Run follow the player's speed with cross-fades,
 *  - emotes and the jump tuck are layered on top of the clips by turning bones,
 *  - neon rim look in the player's chosen colour (setColor),
 *  - same interface as the procedural Avatar, which is shown until the model has loaded
 *    and kept as a fallback if it can't load.
 */

const MODEL_URL = '/metaverse/models/humanoid.glb';
const CLIPS = { idle: 'Idle', walk: 'Walk', run: 'Run' };
// Ground speed each clip is authored for (m/s), used to scale playback so feet roughly match movement
const CLIP_SPEED = { walk: 1.5, run: 3.6 };
const FADE = 0.2;

let gltfPromise = null;
function loadModel(manager) {
  if (!gltfPromise) gltfPromise = new GLTFLoader(manager).loadAsync(MODEL_URL);
  return gltfPromise;
}

/** Neon version of a GLB material: tinted body, emissive glow and a Fresnel rim in `color`. */
function neonMaterial(original, color) {
  const m = original.clone();
  const joints = original.name === 'M_Joints';
  m.userData.joints = joints;
  m.userData.uRim = { value: new THREE.Color(color) };
  m.metalness = 0.24;
  m.roughness = 0.38;
  m.onBeforeCompile = (shader) => {
    shader.uniforms.uRim = m.userData.uRim;
    shader.fragmentShader = shader.fragmentShader
      .replace('#include <common>', '#include <common>\nuniform vec3 uRim;')
      .replace('#include <opaque_fragment>', `
        float rim = pow(1.0 - clamp(dot(normal, normalize(vViewPosition)), 0.0, 1.0), 3.0);
        outgoingLight += rim * uRim * 1.6;
        #include <opaque_fragment>
      `);
  };
  return m;
}

export class HumanAvatar {
  constructor(color = '#2f6bff', manager = undefined) {
    this.root = new THREE.Group();
    this.color = color;
    this.phase = 0;
    this.speed = 0;
    this.emote = null;
    this.ready = false;
    // Procedural body until the model arrives (and as a fallback)
    this.fallback = new Avatar(color);
    this.root.add(this.fallback.root);

    loadModel(manager).then((gltf) => this.attach(gltf)).catch((err) => {
      console.warn('Avatar model could not load; using the built-in avatar.', err);
    });
  }

  attach(gltf) {
    // Independent copy: own skeleton, own materials, own mixer
    const model = SkeletonUtils.clone(gltf.scene);
    this.materials = [];
    model.traverse((o) => {
      if (!o.isMesh) return;
      o.frustumCulled = false; // skinned bounds don't follow the animation
      o.material = Array.isArray(o.material)
        ? o.material.map((m) => this.track(neonMaterial(m, this.color)))
        : this.track(neonMaterial(o.material, this.color));
    });
    this.bones = {};
    model.traverse((o) => { if (o.isBone) this.bones[o.name] = o; });

    // body = pivot for whole-body moves (spin, backflip); the model hangs off it
    this.body = new THREE.Group();
    this.body.add(model);
    this.model = model;
    this.mixer = new THREE.AnimationMixer(model);
    this.actions = {};
    for (const [state, name] of Object.entries(CLIPS)) {
      const clip = gltf.animations.find((a) => a.name === name);
      if (clip) this.actions[state] = this.mixer.clipAction(clip);
    }
    if (!this.actions.idle) return; // unusable file: keep the fallback
    this.state = 'idle';
    this.actions.idle.play();
    this.mixer.update(0);
    this.addEyes(model);

    // Swap the procedural body (and its glow pool on the floor) for the model
    this.root.remove(this.fallback.root);
    this.root.add(this.body);
    // Every avatar (yours and other visitors') shows in the glass floor
    this.body.traverse((o) => o.layers.enable(REFLECT_LAYER));
    this.setColor(this.color);
    this.ready = true;
  }

  track(m) { this.materials.push(m); return m; }

  /**
   * Glowing eyes on the mannequin's face. Placed from the actual skinned face surface (front of the
   * head at eye height), then parented to the Head bone so they follow every head movement.
   */
  addEyes(model) {
    const head = this.bones.Head;
    let mesh = null;
    model.traverse((o) => { if (o.isSkinnedMesh && !mesh) mesh = o; });
    if (!head || !mesh) return;
    // Work in the model's own frame (feet at 0, facing +Z), whatever the avatar's position/heading
    const parent = model.parent;
    const holder = new THREE.Group();
    holder.add(model);
    holder.updateMatrixWorld(true);
    const v = new THREE.Vector3();
    const pts = [];
    for (let i = 0; i < mesh.geometry.attributes.position.count; i++) {
      mesh.getVertexPosition(i, v).applyMatrix4(mesh.matrixWorld);
      if (v.y > 1.63 && v.y < 1.72) pts.push(v.clone());
    }
    holder.remove(model);
    if (parent) parent.add(model); // put it back where it was
    if (!pts.length) return;
    const frontZ = Math.max(...pts.map((p) => p.z));
    const front = pts.filter((p) => p.z > frontZ - 0.02);
    const cx = front.reduce((s, p) => s + p.x, 0) / front.length;
    const eyeY = 1.678;

    const geo = new THREE.SphereGeometry(0.0115, 14, 10);
    geo.scale(1.65, 0.8, 0.45); // almond-shaped, flat against the face
    const mat = new THREE.MeshBasicMaterial({ color: new THREE.Color(1.35, 1.4, 1.55), toneMapped: false });
    // Measured points are in the frame of the model's parent: convert via the real world transforms
    const frame = parent ?? new THREE.Group();
    frame.updateMatrixWorld(true);
    const frameQ = frame.getWorldQuaternion(new THREE.Quaternion());
    const headQ = head.getWorldQuaternion(new THREE.Quaternion());
    const headS = head.getWorldScale(new THREE.Vector3());
    for (const side of [-1, 1]) {
      const eye = new THREE.Mesh(geo, mat);
      const world = frame.localToWorld(new THREE.Vector3(cx + side * 0.033, eyeY, frontZ - 0.004));
      head.worldToLocal(eye.position.copy(world));
      eye.quaternion.copy(headQ).invert().multiply(frameQ); // face the avatar's forward (+Z)
      eye.scale.set(1 / headS.x, 1 / headS.y, 1 / headS.z); // undo any armature scale
      eye.rotateZ(-side * 0.1);                      // slight almond tilt
      head.add(eye);
    }
  }

  setColor(hex) {
    this.color = hex;
    this.fallback.setColor(hex);
    if (!this.materials) return;
    const c = new THREE.Color(hex);
    for (const m of this.materials) {
      m.color.copy(c).multiplyScalar(m.userData.joints ? 0.25 : 0.55);
      m.emissive.copy(c);
      m.emissiveIntensity = m.userData.joints ? 0.12 : 0.42;
      m.userData.uRim.value.copy(c).lerp(new THREE.Color('#ffffff'), 0.15);
    }
  }

  playEmote(name) {
    if (!EMOTES[name]) return;
    if (!this.ready) { this.fallback.playEmote(name); return; }
    this.emote = { name, t: 0, dur: EMOTES[name].dur };
  }

  setState(state) {
    if (state === this.state || !this.actions[state]) return;
    const prev = this.actions[this.state];
    const next = this.actions[state];
    next.reset().play();
    // Keep the stride in step when switching between walk and run
    if (prev && this.state !== 'idle' && state !== 'idle') next.time = (prev.time / prev.getClip().duration) * next.getClip().duration;
    next.crossFadeFrom(prev, FADE, false);
    this.state = state;
  }

  /** Same signature as the procedural Avatar: speed in m/s, airborne 0..1 while jumping. */
  update(dt, speed, t, airborne = 0) {
    if (!this.ready) {
      this.fallback.update(dt, speed, t, airborne);
      this.phase = this.fallback.phase;
      return;
    }
    this.speed = THREE.MathUtils.lerp(this.speed, speed, 1 - Math.exp(-10 * dt));
    const s = this.speed;
    // Normal speed is 7 m/s and Shift runs at 14 m/s: both use the jog clip (sped up for the sprint);
    // the walk clip is for slow movement (a light push on the joystick)
    const state = s < 0.4 ? 'idle' : s < 5 ? 'walk' : 'run';
    this.setState(state);
    if (state !== 'idle') {
      // Scale the clip to the ground speed so feet roughly keep contact
      // A bigger avatar covers more ground per stride, so its clips' ground speed scales with it
      this.actions[state].timeScale = THREE.MathUtils.clamp(s / (CLIP_SPEED[state] * this.root.scale.x), 0.7, 2.4);
    }
    this.mixer.update(dt);

    // Two foot-falls per walk/run cycle → phase advances 2π per cycle (used for footstep sounds)
    const a = this.actions[this.state];
    if (this.state !== 'idle') this.phase = Math.floor(this.phase / (2 * Math.PI)) * 2 * Math.PI + (a.time / a.getClip().duration) * 2 * Math.PI;

    // Reset whole-body offsets, then layer the jump tuck and any emote on top of the clip
    this.body.position.set(0, 0, 0);
    this.body.rotation.set(0, 0, 0);
    this.root.updateMatrixWorld(true);
    if (airborne > 0) {
      for (const sd of ['l', 'r']) {
        this.turn(`thigh_${sd}`, X, -0.9 * airborne);
        this.turn(`calf_${sd}`, X, 1.4 * airborne);
      }
    }
    if (this.emote) {
      const e = this.emote;
      e.t += dt;
      if (e.t >= e.dur || s > 0.8) { this.emote = null; return; } // walking cancels emotes
      const w = Math.min(1, e.t / 0.2, (e.dur - e.t) / 0.2);
      EMOTES[e.name].pose(this, e.t, e.t / e.dur, w);
    }
  }

  /**
   * Turn a bone about an axis given in the avatar's own frame (X = its left→right... see below),
   * whatever the bone's local axes are. Used for emotes on top of the playing clip.
   * Avatar frame: +Z forward, +Y up, +X towards its left hand (its right hand is at -X).
   */
  turn(name, axis, angle) {
    const bone = this.bones[name];
    if (!bone || !angle) return;
    const rootQ = this.root.getWorldQuaternion(_q1);
    const parentQ = bone.parent.getWorldQuaternion(_q2);
    const worldAxis = _v.copy(axis).applyQuaternion(rootQ).normalize();
    const delta = _q3.setFromAxisAngle(worldAxis, angle);
    // local = parent⁻¹ · delta · parent · local
    const conj = _q4.copy(parentQ).invert();
    bone.quaternion.premultiply(conj.multiply(delta).multiply(parentQ));
    bone.updateMatrixWorld(true);
  }
}

const X = new THREE.Vector3(1, 0, 0);
const Y = new THREE.Vector3(0, 1, 0);
const Z = new THREE.Vector3(0, 0, 1);
const _q1 = new THREE.Quaternion(), _q2 = new THREE.Quaternion(), _q3 = new THREE.Quaternion(), _q4 = new THREE.Quaternion();
const _v = new THREE.Vector3();

/*
 * Emotes for the rigged body, layered on the playing clip with weight w (fades in/out over 0.2 s).
 * Axis conventions (avatar frame): turning the right arm about +Z by a negative angle lifts it out
 * to the side; about +X by a negative angle swings a limb forward.
 */
const EMOTES = {
  wave: {
    dur: 2.4,
    pose(a, t, u, w) {
      a.turn('upperarm_r', Z, -2.5 * w);
      a.turn('lowerarm_r', Z, -(0.4 + 0.45 * Math.sin(t * 11)) * w);
    },
  },
  dance: {
    dur: 4.5,
    pose(a, t, u, w) {
      const beat = Math.abs(Math.sin(t * 6));
      a.body.position.y = beat * 0.1 * w;
      a.turn('spine_01', Y, Math.sin(t * 3) * 0.35 * w);
      a.turn('spine_02', Z, Math.sin(t * 3) * 0.18 * w);
      for (const [sd, sgn] of [['l', 1], ['r', -1]]) {
        a.turn(`upperarm_${sd}`, X, (-1.3 + Math.sin(t * 6 + sgn) * 0.6) * w);
        a.turn(`lowerarm_${sd}`, X, -1.2 * w);
        a.turn(`thigh_${sd}`, X, -0.35 * beat * w);
        a.turn(`calf_${sd}`, X, 0.6 * beat * w);
      }
    },
  },
  salute: {
    dur: 2.0,
    pose(a, t, u, w) {
      a.turn('upperarm_r', Z, -1.45 * w);
      a.turn('upperarm_r', Y, 0.5 * w);
      a.turn('lowerarm_r', Y, 1.9 * w);
    },
  },
  clap: {
    dur: 2.2,
    pose(a, t, u, w) {
      const c = 0.5 + 0.5 * Math.sin(t * 14);
      for (const [sd, sgn] of [['l', 1], ['r', -1]]) {
        a.turn(`upperarm_${sd}`, X, -1.2 * w);
        a.turn(`upperarm_${sd}`, Y, -sgn * (0.25 + 0.35 * c) * w);
        a.turn(`lowerarm_${sd}`, X, -0.5 * w);
      }
    },
  },
  spin: {
    dur: 1.6,
    pose(a, t, u, w) {
      const e = u * u * (3 - 2 * u);
      a.body.rotation.y = e * Math.PI * 4;
      a.turn('upperarm_l', Z, 1.4 * w);
      a.turn('upperarm_r', Z, -1.4 * w);
    },
  },
  backflip: {
    dur: 1.3,
    pose(a, t, u) {
      const lift = 4 * 1.3 * u * (1 - u);
      const turn = THREE.MathUtils.smoothstep(u, 0.12, 0.88) * Math.PI * 2;
      const tuck = Math.sin(Math.PI * u);
      // Rotate about the hips (≈1 m up) rather than the feet
      a.body.rotation.x = -turn;
      a.body.position.y = lift + (1 - Math.cos(turn));
      a.body.position.z = Math.sin(turn);
      a.root.updateMatrixWorld(true);
      for (const sd of ['l', 'r']) {
        a.turn(`thigh_${sd}`, X, -1.5 * tuck);
        a.turn(`calf_${sd}`, X, 2.0 * tuck);
        a.turn(`upperarm_${sd}`, X, -1.5 * tuck);
      }
    },
  },
};

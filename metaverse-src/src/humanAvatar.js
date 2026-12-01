import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import * as SkeletonUtils from 'three/addons/utils/SkeletonUtils.js';
import { Avatar } from './avatar.js';
import { REFLECT_LAYER } from './reflection.js';

/*
 * Rigged human avatar: the mannequin from Quaternius's CC0 Universal Animation Library
 * (public/models/avatar-mannequin.glb, 1.83 m, faces +Z, 65-joint rig with in-place clips
 * Idle / Walk / Run). It glows in the player's colour with a rim light, so players are told apart.
 *  - the controller owns position and heading; the clips only animate the body,
 *  - Idle / Walk / Run follow the player's speed with cross-fades,
 *  - emotes and the jump tuck are layered on top of the clips by turning bones,
 *  - the dressed man / woman (avatar-male.glb, avatar-female.glb, same rig) are still supported by
 *    this code: their T-shirt takes the player's colour and the skin tone tints their skin. Point
 *    MODEL_URLS back at them to bring them back,
 *  - same interface as the procedural Avatar, which is shown until a model has loaded and kept as a
 *    fallback if it can't load. Only the models actually needed are downloaded.
 */

// Every figure uses the mannequin for now (the man / woman setting is hidden in index.html)
const MANNEQUIN = '/metaverse/models/avatar-mannequin.glb';
const MODEL_URLS = { m: MANNEQUIN, f: MANNEQUIN };
const CLIPS = { idle: 'Idle', walk: 'Walk', run: 'Run' };
// Ground speed each clip is authored for (m/s), used to scale playback so feet roughly match movement
const CLIP_SPEED = { walk: 1.4, run: 3.4 };
const FADE = 0.2;
// The woman's idle (4.6 s) raises her right hand to her hair from about 2.4 s: keep only the calm
// first part (seconds). Measured from her hand height across the clip.
// (Only for the dressed woman's own model; the mannequin's idle is calm throughout.)
const CALM_IDLE = { '/metaverse/models/avatar-female.glb': 2.3 };
// Skin tones: multipliers on the models' fair skin texture, from fair (as authored) to dark
export const SKIN_TONES = ['#ffffff', '#f2d3bd', '#d9a882', '#b47f58', '#86583a', '#5a3824'];

const gltfPromises = {};
function loadModel(figure, manager) {
  const url = MODEL_URLS[figure];
  gltfPromises[url] ??= new GLTFLoader(manager).loadAsync(url);
  return gltfPromises[url];
}

/**
 * Copy of a model material. Textures stay as authored; only the T-shirt takes the player's colour
 * (skin and other clothes are never tinted by it).
 */
function avatarMaterial(original) {
  const m = original.clone();
  m.userData.shirt = /^Outfit_TShirt/.test(original.name);
  m.userData.skin = /^MI_Superhero_/.test(original.name); // body skin (fair texture, tinted per skin tone)
  m.userData.baseColor = original.color.clone();
  // Mannequin: glowing body and darker joints in the player's colour, with a rim light (see setColor)
  m.userData.neon = original.name === 'M_Main' ? 'main' : original.name === 'M_Joints' ? 'joints' : null;
  if (m.userData.neon) {
    m.metalness = 0.24;
    m.roughness = 0.38;
    const rim = m.userData.rim = { value: new THREE.Color() };
    m.onBeforeCompile = (shader) => {
      shader.uniforms.rimColor = rim;
      shader.fragmentShader = 'uniform vec3 rimColor;\n' +shader.fragmentShader.replace('#include <opaque_fragment>', `
        float rim = pow(1.0 - clamp(dot(normal, normalize(vViewPosition)), 0.0, 1.0), 4.0);
        outgoingLight += rim * rimColor;
        #include <opaque_fragment>
      `);
    };
    m.customProgramCacheKey = () => 'tc-mannequin-rim';
  }
  // The world is lit for glowing figures and is very dark: let each texture light itself a little
  // so faces, clothes and hair read clearly at night
  if (m.map) {
    m.emissiveMap = m.map;
    m.emissive.copy(m.color); // follows the material's own colour (hair is a pale texture tinted dark)
    m.emissiveIntensity = 0.45;
  }
  if (m.userData.shirt) {
    // Exact shirt colour: keep the lighting's brightness (folds and shading) but not its hue, so the
    // world's blue night lights can't turn green into teal or yellow into grey
    m.onBeforeCompile = (shader) => {
      shader.fragmentShader = shader.fragmentShader.replace('#include <opaque_fragment>', `
        float litLum = dot(outgoingLight, vec3(0.2126, 0.7152, 0.0722));
        float baseLum = max(dot(diffuseColor.rgb, vec3(0.2126, 0.7152, 0.0722)), 0.02);
        outgoingLight = diffuseColor.rgb * (litLum / baseLum);
        #include <opaque_fragment>
      `);
    };
  }
  return m;
}

export class HumanAvatar {
  constructor(color = '#2f6bff', manager = undefined, figure = 'm', skin = 0) {
    this.root = new THREE.Group();
    this.figure = MODEL_URLS[figure] ? figure : 'm';
    this.skin = SKIN_TONES[skin] ? skin : 0;
    this.color = color;
    this.phase = 0;
    this.speed = 0;
    this.emote = null;
    this.ready = false;
    // Procedural body until the model arrives (and as a fallback)
    this.fallback = new Avatar(color);
    this.root.add(this.fallback.root);
    this.load(manager);
  }

  load(manager) {
    const figure = this.figure;
    loadModel(figure, manager).then((gltf) => {
      if (figure === this.figure) this.attach(gltf); // ignore a model that was swapped away meanwhile
    }).catch((err) => {
      console.warn('Avatar model could not load; using the built-in avatar.', err);
    });
  }

  attach(gltf) {
    // Independent copy: own skeleton, own materials, own mixer
    const model = SkeletonUtils.clone(gltf.scene);
    const materials = [];
    model.traverse((o) => {
      if (!o.isMesh) return;
      o.frustumCulled = false; // skinned bounds don't follow the animation
      o.material = Array.isArray(o.material)
        ? o.material.map((m) => { const c = avatarMaterial(m); materials.push(c); return c; })
        : (() => { const c = avatarMaterial(o.material); materials.push(c); return c; })();
    });
    const bones = {};
    model.traverse((o) => { if (o.isBone) bones[o.name] = o; });
    const mixer = new THREE.AnimationMixer(model);
    const actions = {};
    for (const [state, name] of Object.entries(CLIPS)) {
      let clip = gltf.animations.find((a) => a.name === name);
      if (!clip) continue;
      const calm = state === 'idle' ? CALM_IDLE[MODEL_URLS[this.figure]] : null;
      if (calm) {
        // Keep only the calm part of the idle (the rest is a hand-to-hair gesture); played forwards
        // then backwards so the loop has no jump
        clip = clip.clone();
        clip.duration = calm;
        clip.trim();
      }
      actions[state] = mixer.clipAction(clip);
      if (calm) actions[state].setLoop(THREE.LoopPingPong, Infinity);
    }
    if (!actions.idle) return; // unusable file: keep what's shown

    // body = pivot for whole-body moves (spin, backflip); the model hangs off it
    const body = new THREE.Group();
    body.add(model);
    body.traverse((o) => o.layers.enable(REFLECT_LAYER)); // every avatar shows in the glass floor

    // Swap out whatever was shown (the procedural body, or the other figure's model)
    if (this.body) {
      this.root.remove(this.body);
      this.mixer?.stopAllAction();
      for (const m of this.materials ?? []) m.dispose();
    } else {
      this.root.remove(this.fallback.root);
    }
    Object.assign(this, { model, body, bones, mixer, actions, materials, state: 'idle' });
    actions.idle.play();
    mixer.update(0);
    this.root.add(body);
    this.setColor(this.color);
    this.setSkin(this.skin);
    this.ready = true;
  }

  /** Skin tone: index into SKIN_TONES (0 = fair, as authored … 5 = dark). */
  setSkin(index) {
    if (!SKIN_TONES[index]) return;
    this.skin = index;
    if (!this.materials) return;
    const tone = new THREE.Color(SKIN_TONES[index]);
    for (const m of this.materials) {
      if (!m.userData.skin) continue;
      m.color.copy(m.userData.baseColor).multiply(tone);
      if (m.emissiveMap) m.emissive.copy(m.color); // its self-light follows the tone
    }
  }

  /** 'm' or 'f': switch between the man and the woman (loads that model the first time). */
  setFigure(figure) {
    if (!MODEL_URLS[figure] || figure === this.figure) return;
    const same = MODEL_URLS[figure] === MODEL_URLS[this.figure];
    this.figure = figure;
    if (same) return; // same model either way: nothing to swap
    this.load();
  }

  setColor(hex) {
    this.color = hex;
    this.fallback.setColor(hex);
    if (!this.materials) return;
    const c = new THREE.Color(hex);
    for (const m of this.materials) {
      if (m.userData.neon) {
        // Mannequin, after the supplied look (blue: body #0874dc, joints #07346f, glow #0089e5,
        // rim #14abff), with the player's colour in place of the blue
        const joints = m.userData.neon === 'joints';
        m.color.copy(c).multiplyScalar(joints ? 0.3 : 0.85);
        m.emissive.copy(c);
        m.emissiveIntensity = joints ? 0.14 : 0.46;
        m.userData.rim.value.copy(c).lerp(_white, 0.35).multiplyScalar(1.3);
        continue;
      }
      // Only the T-shirt takes the player's colour. It has no texture, so it also gets a self-light in
      // that colour (the night is dark); its shader keeps the hue exact (see avatarMaterial)
      if (!m.userData.shirt) continue;
      m.color.copy(c);
      m.emissive.copy(c);
      m.emissiveIntensity = 0.4;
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
    // Walking (4.5 m/s) uses the walk clip; Shift (14 m/s) uses the run clip, sped up
    const state = s < 0.4 ? 'idle' : s < 7 ? 'walk' : 'run';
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
const _white = new THREE.Color(1, 1, 1);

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
  // A natural dance turn: a small wind-up the other way, then one full turn that eases in and out,
  // stepping round (feet lift alternately instead of gliding), arms slightly out for balance and a
  // slight lift through the turn
  spin: {
    dur: 1.5,
    pose(a, t, u, w) {
      const WIND = 0.18;                                   // share of the time spent winding up
      const k = Math.max(0, (u - WIND) / (1 - WIND));      // progress through the turn 0..1
      const turn = k * k * (3 - 2 * k);
      a.body.rotation.y = u < WIND
        ? -0.35 * Math.sin((u / WIND) * Math.PI / 2)
        : -0.35 + (Math.PI * 2 + 0.35) * turn;
      a.body.position.y = Math.sin(Math.PI * k) * 0.04;
      a.root.updateMatrixWorld(true);
      // Arms lift a little away from the body for balance (elbows keep the clip's natural bend)
      for (const [sd, sg] of [['l', 1], ['r', -1]]) a.turn(`upperarm_${sd}`, Z, sg * 0.3 * w);
      // Three small steps round the turn: left, right, left
      if (k > 0 && k < 1) {
        const ph = k * 3, step = Math.floor(ph);
        const lift = Math.sin((ph - step) * Math.PI) * w;
        const sd = step % 2 === 0 ? 'l' : 'r';
        a.turn(`thigh_${sd}`, X, -0.45 * lift);
        a.turn(`calf_${sd}`, X, 0.8 * lift);
      }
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

import * as THREE from 'three';
import { emblemTexture } from './textures.js';

// Hologram material: dark core with a bright Fresnel rim, which bloom turns into the neon outline.
export function hologramMaterial(core = '#081a5c', rim = '#4f8cff', rimPower = 2.2, rimStrength = 2.4) {
  return new THREE.ShaderMaterial({
    uniforms: {
      uCore: { value: new THREE.Color(core) },
      uRim: { value: new THREE.Color(rim) },
      uPower: { value: rimPower },
      uStrength: { value: rimStrength },
    },
    vertexShader: /* glsl */ `
      varying vec3 vN; varying vec3 vV;
      void main() {
        vec4 mv = modelViewMatrix * vec4(position, 1.0);
        vN = normalize(normalMatrix * normal);
        vV = normalize(-mv.xyz);
        gl_Position = projectionMatrix * mv;
      }`,
    fragmentShader: /* glsl */ `
      uniform vec3 uCore; uniform vec3 uRim; uniform float uPower; uniform float uStrength;
      varying vec3 vN; varying vec3 vV;
      void main() {
        float f = pow(1.0 - clamp(dot(normalize(vN), normalize(vV)), 0.0, 1.0), uPower);
        vec3 col = uCore + uRim * f * uStrength + uRim * 0.06;
        gl_FragColor = vec4(col, 1.0);
      }`,
  });
}

/**
 * Smooth body part: a surface of revolution through the given (radius, height) profile points,
 * smoothed with a spline so muscles taper naturally (bicep → elbow, thigh → knee, chest → waist).
 */
function lathe(mat, profile, { sx = 1, sz = 1, segments = 22 } = {}) {
  const curve = new THREE.SplineCurve(profile.map(([r, y]) => new THREE.Vector2(r, y)));
  const pts = curve.getPoints(Math.max(24, profile.length * 6)).map((p) => new THREE.Vector2(Math.max(0, p.x), p.y));
  const geo = new THREE.LatheGeometry(pts, segments);
  geo.scale(sx, 1, sz);
  geo.computeVertexNormals();
  return new THREE.Mesh(geo, mat);
}

function ellipsoid(mat, r, sx, sy, sz, seg = 18) {
  const geo = new THREE.SphereGeometry(r, seg, Math.round(seg * 0.75));
  geo.scale(sx, sy, sz);
  return new THREE.Mesh(geo, mat);
}

/**
 * Procedural glowing human, built from smooth anatomical shapes on a simple skeleton
 * (torso, head, shoulders/elbows, hips/knees) that the walk cycle and emotes animate.
 * About 1.78 m tall; faces +Z in local space.
 */
export class Avatar {
  constructor(color = '#2f6bff') {
    this.root = new THREE.Group();
    this.body = new THREE.Group();
    this.root.add(this.body);
    this.phase = 0;
    this.speed = 0;
    this.mat = hologramMaterial('#03093a', color, 2.0, 2.0);
    this.setColor(color);

    const m = this.mat;
    const add = (parent, mesh, x, y, z) => { mesh.position.set(x, y, z); parent.add(mesh); return mesh; };
    const pivot = (parent, x, y, z) => { const g = new THREE.Group(); g.position.set(x, y, z); parent.add(g); return g; };

    // Torso: hips → waist → ribcage → chest → shoulder slope → neck base (pivot at the hips)
    this.torso = pivot(this.body, 0, 0.95, 0);
    add(this.torso, lathe(m, [
      [0.0, -0.15], [0.09, -0.13], [0.15, -0.06], [0.155, 0.03], [0.138, 0.14], [0.13, 0.22],
      [0.15, 0.32], [0.178, 0.42], [0.185, 0.5], [0.165, 0.56], [0.1, 0.61], [0.055, 0.635], [0.0, 0.64],
    ], { sx: 1.28, sz: 0.62, segments: 28 }), 0, 0, 0);
    // Pectorals and shoulder blades give the chest shape
    for (const s of [-1, 1]) {
      add(this.torso, ellipsoid(m, 0.08, 1.2, 0.78, 0.5), s * 0.08, 0.45, 0.07);
      add(this.torso, ellipsoid(m, 0.07, 1.0, 1.0, 0.45), s * 0.085, 0.47, -0.07);
    }
    // Neck
    add(this.torso, lathe(m, [[0.0, 0.6], [0.06, 0.6], [0.053, 0.66], [0.05, 0.73], [0.0, 0.735]], { sz: 0.92, segments: 16 }), 0, 0, 0);

    // Trapezius: slopes from the neck down to each shoulder, so shoulders don't look like balls
    for (const s of [-1, 1]) {
      const trap = add(this.torso, ellipsoid(m, 0.07, 1.6, 0.55, 0.8), s * 0.095, 0.585, -0.012);
      trap.rotation.z = -s * 0.42;
    }
    // Glutes
    for (const s of [-1, 1]) add(this.torso, ellipsoid(m, 0.085, 1.0, 1.0, 0.78), s * 0.072, -0.03, -0.055);

    // Head: skull + jaw/chin, slightly forward of the neck
    this.head = pivot(this.torso, 0, 0.73, 0);
    add(this.head, ellipsoid(m, 0.115, 0.86, 1.1, 1.0, 22), 0, 0.115, 0.005);
    add(this.head, ellipsoid(m, 0.078, 0.95, 0.85, 1.0), 0, 0.045, 0.032);
    // Face: nose and ears
    const nose = add(this.head, ellipsoid(m, 0.017, 0.8, 1.5, 1.1, 10), 0, 0.088, 0.117);
    nose.rotation.x = -0.3;
    for (const s of [-1, 1]) add(this.head, ellipsoid(m, 0.026, 0.42, 1.15, 0.8, 10), s * 0.097, 0.105, -0.004);
    // Short hair: a cap over the top and back of the skull, in a darker shade of the avatar colour
    this.hairMat = hologramMaterial('#020510', color, 2.4, 1.6);
    add(this.head, ellipsoid(this.hairMat, 0.118, 0.9, 0.93, 1.04, 22), 0, 0.163, -0.022);
    this.setColor(color);
    // Eyes: small, almond-shaped and nearly level (human, rather than alien slits)
    const eyeMat = new THREE.MeshBasicMaterial({ color: new THREE.Color(1.1, 1.15, 1.3), toneMapped: false });
    for (const s of [-1, 1]) {
      const eye = add(this.head, ellipsoid(eyeMat, 0.012, 1.7, 0.75, 0.5, 10), s * 0.037, 0.118, 0.106);
      eye.rotation.z = s * 0.12;
    }
    // Chest emblem: the Terra Connect "TC" mark
    const emblem = add(this.torso, new THREE.Mesh(
      new THREE.PlaneGeometry(0.13, 0.13),
      new THREE.MeshBasicMaterial({ map: emblemTexture(), transparent: true, depthWrite: false, toneMapped: false, color: new THREE.Color(1.15, 1.15, 1.25) })
    ), 0, 0.43, 0.125);
    emblem.renderOrder = 2;

    // Arms: deltoid, upper arm (bicep) → elbow → forearm → wrist → hand
    this.arms = [-1, 1].map((s) => {
      const shoulder = pivot(this.torso, s * 0.235, 0.52, 0);
      add(shoulder, ellipsoid(m, 0.066, 1.05, 1.0, 0.85), s * 0.004, -0.015, 0); // deltoid, blended into the arm
      add(shoulder, lathe(m, [
        [0.0, 0.03], [0.05, 0.022], [0.06, -0.02], [0.062, -0.08], [0.056, -0.15], [0.046, -0.24], [0.041, -0.3], [0.036, -0.325], [0.0, -0.33],
      ], { sz: 0.95, segments: 16 }), 0, 0, 0);
      const elbow = pivot(shoulder, 0, -0.29, 0);
      add(elbow, ellipsoid(m, 0.035, 1, 1, 0.9, 12), 0, 0, 0); // hidden inside the limbs, fills the bend
      add(elbow, lathe(m, [
        [0.0, 0.035], [0.034, 0.03], [0.042, 0.005], [0.05, -0.06], [0.041, -0.16], [0.031, -0.24], [0.026, -0.262], [0.0, -0.268],
      ], { sz: 0.85, segments: 16 }), 0, 0, 0);
      // Hand: palm, gently curled fingers and a thumb
      add(elbow, ellipsoid(m, 0.04, 0.65, 1.0, 0.95, 14), 0, -0.285, 0.004);
      const fingers = add(elbow, ellipsoid(m, 0.036, 0.62, 1.12, 0.78, 12), 0, -0.34, 0.01);
      fingers.rotation.x = 0.28;
      add(elbow, ellipsoid(m, 0.016, 0.9, 1.6, 0.9, 10), s * -0.03, -0.29, 0.024); // thumb
      shoulder.rotation.z = s * 0.06;
      return { shoulder, elbow, s };
    });

    // Legs: thigh → knee → calf → ankle → foot
    this.legs = [-1, 1].map((s) => {
      const hip = pivot(this.body, s * 0.095, 0.95, 0);
      add(hip, lathe(m, [
        [0.0, 0.05], [0.07, 0.04], [0.09, 0.0], [0.096, -0.07], [0.086, -0.2], [0.068, -0.35], [0.055, -0.44], [0.048, -0.475], [0.0, -0.48],
      ], { sz: 0.95, segments: 18 }), 0, 0, 0);
      const knee = pivot(hip, 0, -0.45, 0);
      add(knee, ellipsoid(m, 0.047, 1, 1, 0.92, 12), 0, 0, 0.004);
      add(knee, lathe(m, [
        [0.0, 0.045], [0.045, 0.04], [0.054, 0.0], [0.065, -0.1], [0.055, -0.2], [0.038, -0.34], [0.032, -0.43], [0.0, -0.44],
      ], { sz: 0.92, segments: 18 }), 0, 0, -0.008);
      // Shoe: rounded upper on a flat sole
      add(knee, ellipsoid(m, 0.055, 0.85, 0.62, 2.0, 14), 0, -0.448, 0.06);
      const sole = new THREE.BoxGeometry(0.092, 0.024, 0.25);
      add(knee, new THREE.Mesh(sole, m), 0, -0.47, 0.065);
      return { hip, knee, s };
    });
  }

  setColor(hex) {
    this.mat.uniforms.uRim.value.set(hex);
    this.mat.uniforms.uCore.value.set(hex).multiplyScalar(0.3);
    if (this.hairMat) {
      // Hair: same hue, much darker body with a softer rim
      this.hairMat.uniforms.uRim.value.set(hex).multiplyScalar(0.8);
      this.hairMat.uniforms.uCore.value.set(hex).multiplyScalar(0.08);
    }
    this.color = hex;
  }

  /** Start an emote by name (see EMOTES). Walking cancels it. */
  playEmote(name) {
    if (!EMOTES[name]) return;
    this.emote = { name, t: 0, dur: EMOTES[name].dur };
  }

  /**
   * @param speed    metres/second, used to pick idle / walk / run blend
   * @param airborne 0..1, legs tuck while jumping
   */
  update(dt, speed, t, airborne = 0) {
    // Reset the joints only emotes touch, so poses never get stuck
    this.body.rotation.set(0, 0, 0);
    this.body.position.z = 0;
    this.torso.rotation.z = 0;
    for (const { elbow } of this.arms) elbow.rotation.z = 0;
    for (const { hip } of this.legs) hip.rotation.z = 0;

    this.speed = THREE.MathUtils.lerp(this.speed, speed, 1 - Math.exp(-10 * dt));
    const s = this.speed;
    const walk = Math.min(s / 4, 1);          // 0 idle → 1 walking
    const run = THREE.MathUtils.clamp((s - 4.5) / 3.5, 0, 1); // 0 walk → 1 run
    this.phase += dt * (s > 0.05 ? 2.4 + s * 1.15 : 0);
    const p = this.phase;

    const legAmp = 0.5 * walk + 0.35 * run;
    const armAmp = 0.45 * walk + 0.55 * run;
    for (const { hip, knee, s: side } of this.legs) {
      const sp = side < 0 ? Math.sin(p) : -Math.sin(p);
      const cp = side < 0 ? Math.cos(p) : -Math.cos(p);
      hip.rotation.x = -sp * legAmp;
      knee.rotation.x = Math.max(0, cp) * (legAmp * 1.5 + 0.1 * walk) + 0.04;
    }
    for (const { shoulder, elbow, s: side } of this.arms) {
      const sp = side < 0 ? -Math.sin(p) : Math.sin(p);
      shoulder.rotation.x = -sp * armAmp;
      elbow.rotation.x = -(0.15 + 0.25 * walk + 0.9 * run);
      // idle sway
      shoulder.rotation.z = side * (0.08 + 0.02 * Math.sin(t * 1.6) * (1 - walk));
    }
    const bob = Math.abs(Math.sin(p)) * (0.035 * walk + 0.05 * run);
    const breathe = Math.sin(t * 2) * 0.008 * (1 - walk);
    this.body.position.y = bob + breathe;
    this.torso.rotation.x = 0.08 * walk + 0.22 * run;
    this.torso.rotation.y = Math.sin(p) * 0.08 * walk;
    this.head.rotation.x = -0.06 * walk - 0.15 * run;

    // Jump: tuck legs, lift arms
    if (airborne > 0) {
      for (const { hip, knee } of this.legs) {
        hip.rotation.x = mix(hip.rotation.x, -0.55, airborne);
        knee.rotation.x = mix(knee.rotation.x, 0.9, airborne);
      }
      for (const { shoulder, s } of this.arms) shoulder.rotation.z = mix(shoulder.rotation.z, s * 0.9, airborne);
    }

    // Emotes blend in and out over 0.2 s and are cancelled by walking
    if (this.emote) {
      const e = this.emote;
      e.t += dt;
      if (e.t >= e.dur || s > 0.8) { this.emote = null; return; }
      const w = Math.min(1, e.t / 0.2, (e.dur - e.t) / 0.2);
      EMOTES[e.name].pose(this, e.t, e.t / e.dur, w);
    }
  }
}

const mix = (a, b, w) => a + (b - a) * w;
const R = 0; // arms[0] / legs[0] sit on the avatar's right-hand side (-X while facing +Z)

/** Procedural emotes, posed on top of the walk/idle cycle. pose(avatar, seconds, progress 0..1, weight 0..1) */
export const EMOTES = {
  wave: {
    label: 'Wave', key: '1', dur: 2.4,
    pose(a, t, u, w) {
      const { shoulder, elbow, s } = a.arms[R];
      shoulder.rotation.x = mix(shoulder.rotation.x, 0, w);
      shoulder.rotation.z = mix(shoulder.rotation.z, s * 2.6, w);
      elbow.rotation.x = mix(elbow.rotation.x, 0, w);
      elbow.rotation.z = mix(0, s * (0.5 + 0.45 * Math.sin(t * 11)), w);
      a.head.rotation.z = 0;
    },
  },
  dance: {
    label: 'Dance', key: '2', dur: 4.5,
    pose(a, t, u, w) {
      const beat = Math.abs(Math.sin(t * 6));
      a.body.position.y = mix(a.body.position.y, beat * 0.12, w);
      a.torso.rotation.z = mix(0, Math.sin(t * 3) * 0.25, w);
      a.torso.rotation.y = mix(a.torso.rotation.y, Math.sin(t * 3) * 0.35, w);
      for (const { shoulder, elbow, s } of a.arms) {
        shoulder.rotation.x = mix(shoulder.rotation.x, -1.3 + Math.sin(t * 6 + s) * 0.7, w);
        shoulder.rotation.z = mix(shoulder.rotation.z, s * 0.4, w);
        elbow.rotation.x = mix(elbow.rotation.x, -1.5, w);
      }
      for (const { hip, knee } of a.legs) {
        hip.rotation.x = mix(hip.rotation.x, -0.3 * beat, w);
        knee.rotation.x = mix(knee.rotation.x, 0.6 * beat, w);
      }
    },
  },
  salute: {
    label: 'Salute', key: '3', dur: 2.0,
    pose(a, t, u, w) {
      const { shoulder, elbow, s } = a.arms[R];
      shoulder.rotation.x = mix(shoulder.rotation.x, -0.35, w);
      shoulder.rotation.z = mix(shoulder.rotation.z, s * 1.5, w);
      elbow.rotation.x = mix(elbow.rotation.x, 0, w);
      elbow.rotation.z = mix(0, s * 2.3, w);
      a.torso.rotation.x = mix(a.torso.rotation.x, -0.05, w);
    },
  },
  clap: {
    label: 'Clap', key: '4', dur: 2.2,
    pose(a, t, u, w) {
      const c = 0.5 + 0.5 * Math.sin(t * 14);
      for (const { shoulder, elbow, s } of a.arms) {
        shoulder.rotation.x = mix(shoulder.rotation.x, -1.25, w);
        shoulder.rotation.z = mix(shoulder.rotation.z, -s * (0.12 + 0.28 * c), w);
        elbow.rotation.x = mix(elbow.rotation.x, -0.35, w);
      }
    },
  },
  spin: {
    label: 'Spin', key: '5', dur: 1.6,
    pose(a, t, u, w) {
      const e = u * u * (3 - 2 * u);
      a.body.rotation.y = e * Math.PI * 4;
      for (const { shoulder, elbow, s } of a.arms) {
        shoulder.rotation.x = mix(shoulder.rotation.x, 0, w);
        shoulder.rotation.z = mix(shoulder.rotation.z, s * 1.5, w);
        elbow.rotation.x = mix(elbow.rotation.x, 0, w);
      }
    },
  },
  backflip: {
    label: 'Backflip', key: '6', dur: 1.3,
    pose(a, t, u) {
      const lift = 4 * 1.3 * u * (1 - u);
      const turn = THREE.MathUtils.smoothstep(u, 0.12, 0.88) * Math.PI * 2;
      const tuck = Math.sin(Math.PI * u);
      // Rotate about the hips (≈1 m up) rather than the feet
      a.body.rotation.x = -turn;
      a.body.position.y = lift + (1 - Math.cos(turn));
      a.body.position.z = -Math.sin(-turn) * 1;
      for (const { hip, knee } of a.legs) { hip.rotation.x = -1.5 * tuck; knee.rotation.x = 2.0 * tuck; }
      for (const { shoulder, elbow } of a.arms) { shoulder.rotation.x = -1.6 * tuck; elbow.rotation.x = -0.8 * tuck; }
    },
  },
};

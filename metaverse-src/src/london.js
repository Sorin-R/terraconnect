import * as THREE from 'three';
import { lineMaterial, fatSegments, fatLine } from './lines.js';

// Stylised London skyline: dark silhouettes with neon outlines, scaled for readability at distance
// rather than to real proportions. Base sits below the floating platforms so it reads as a city below.
const BASE_Y = -16;

const silhouette = new THREE.MeshBasicMaterial({ color: '#040a22' });
const outline = lineMaterial({ color: '#3f6dff', width: 1.6, opacity: 0.6, fog: false });
const outlineBright = lineMaterial({ color: new THREE.Color('#5fa0ff').multiplyScalar(1.6), width: 2.2, fog: false, toneMapped: false });
const warm = new THREE.MeshBasicMaterial({ color: new THREE.Color('#ffd27a').multiplyScalar(1.6), fog: false, toneMapped: false });
const cool = new THREE.MeshBasicMaterial({ color: new THREE.Color('#8fc4ff').multiplyScalar(1.8), fog: false, toneMapped: false });
const white = new THREE.MeshBasicMaterial({ color: '#c9d4ff', fog: false });

/** Adds a silhouette mesh plus its neon outline to `group`. */
function part(group, geo, x, y, z, { ry = 0, rx = 0, rz = 0, edges = 25, mat = silhouette, line = outline } = {}) {
  const m = new THREE.Mesh(geo, mat);
  m.position.set(x, y, z);
  m.rotation.set(rx, ry, rz);
  group.add(m);
  if (line) {
    const l = fatSegments(new THREE.EdgesGeometry(geo, edges), line);
    l.position.copy(m.position);
    l.rotation.copy(m.rotation);
    group.add(l);
  }
  return m;
}

const box = (w, h, d) => new THREE.BoxGeometry(w, h, d).translate(0, h / 2, 0);
const pyramid = (r, h) => new THREE.ConeGeometry(r, h, 4).rotateY(Math.PI / 4).translate(0, h / 2, 0);

function polyline(group, pts, mat = outlineBright) {
  group.add(fatLine(pts, mat));
}

function place(group, x, z, faceTo = new THREE.Vector3(0, 0, 0)) {
  group.position.set(x, BASE_Y, z);
  group.lookAt(faceTo.x, BASE_Y, faceTo.z); // +Z faces the hub
  return group;
}

/* ---------------- Landmarks ---------------- */

function towerBridge() {
  const g = new THREE.Group();
  for (const s of [-1, 1]) {
    const x = s * 18;
    part(g, box(8, 20, 8), x, 0, 0);               // pier + lower tower
    part(g, box(6.5, 12, 6.5), x, 20, 0);          // upper tower
    part(g, pyramid(4.6, 8), x, 32, 0);            // roof
    for (const cx of [-1, 1]) for (const cz of [-1, 1]) {
      part(g, new THREE.CylinderGeometry(0.7, 0.7, 6, 8).translate(0, 3, 0), x + cx * 3.2, 28, cz * 3.2, { edges: 40 });
      part(g, new THREE.ConeGeometry(0.9, 3.2, 8).translate(0, 1.6, 0), x + cx * 3.2, 34, cz * 3.2, { edges: 40 });
    }
    // Gothic window lights
    for (const wy of [9, 15, 23]) part(g, new THREE.PlaneGeometry(1.2, 2.6), x, wy, 4.05, { mat: warm, line: null });
    // Suspension chain to the bank
    const chain = new THREE.CatmullRomCurve3([
      new THREE.Vector3(x + s * 3.3, 26, 0),
      new THREE.Vector3(x + s * 16, 14, 0),
      new THREE.Vector3(x + s * 32, 9, 0),
    ]).getPoints(24);
    polyline(g, chain);
  }
  // High-level walkways
  for (const wy of [27, 29.5]) part(g, new THREE.BoxGeometry(29.5, 1.2, 2.4), 0, wy, 0);
  for (const wy of [27.6, 30.1]) polyline(g, [new THREE.Vector3(-14.7, wy, 1.25), new THREE.Vector3(14.7, wy, 1.25)]);
  // Road deck (bascules) with a line of lights
  part(g, new THREE.BoxGeometry(100, 1.6, 6), 0, 8, 0);
  polyline(g, [new THREE.Vector3(-50, 9, 3.05), new THREE.Vector3(50, 9, 3.05)]);
  // River below
  const river = new THREE.Mesh(new THREE.PlaneGeometry(420, 26), new THREE.MeshBasicMaterial({ color: '#0a1d6b', transparent: true, opacity: 0.6, fog: false }));
  river.rotation.x = -Math.PI / 2;
  river.position.y = 2.4; // just above the lower hex grid (which sits at BASE_Y + 2)
  g.add(river);
  return g;
}

/*
 * Glass for the towers: tinted and see-through, with faint floor lines, a scatter of lit windows and a
 * brighter sheen at grazing angles (the skyline behind shows through it faintly). `height` (metres
 * above the city's base) is where the glass reaches its lightest tint.
 */
function glassMaterial(height) {
  return new THREE.ShaderMaterial({
  uniforms: { uBase: { value: BASE_Y }, uH: { value: height } },
  transparent: true,
  side: THREE.DoubleSide,
  toneMapped: false,
  vertexShader: /* glsl */ `
    varying vec3 vW; varying vec3 vN;
    void main() {
      vec4 w = modelMatrix * vec4(position, 1.0);
      vW = w.xyz;
      vN = normalize(mat3(modelMatrix) * normal);
      gl_Position = projectionMatrix * viewMatrix * w;
    }`,
  fragmentShader: /* glsl */ `
    uniform float uBase, uH;
    varying vec3 vW; varying vec3 vN;
    float hash(vec2 p) { return fract(sin(dot(p, vec2(12.9898, 78.233))) * 43758.5453); }
    void main() {
      float y = vW.y - uBase;
      float h = clamp(y / uH, 0.0, 1.0);
      // Floor lines every 1.6 m and a few lit offices
      float fy = y / 1.6;
      float floorLine = smoothstep(0.92, 1.0, fract(fy)) * 0.5;
      vec2 cell = vec2(floor(fy), floor((vW.x + vW.z) / 1.4));
      float lit = step(0.93, hash(cell)) * step(0.15, fract(fy)) * step(fract(fy), 0.85);
      vec3 view = normalize(cameraPosition - vW);
      float fres = pow(1.0 - abs(dot(normalize(vN), view)), 2.5);
      vec3 col = mix(vec3(0.03, 0.07, 0.22), vec3(0.10, 0.20, 0.50), h);
      col += vec3(0.25, 0.45, 1.0) * (floorLine * 0.35 + fres * 0.45);
      col += vec3(1.0, 0.82, 0.5) * lit * 0.7;
      float a = 0.55 + fres * 0.3 + lit * 0.4;
      gl_FragColor = vec4(col, clamp(a, 0.0, 0.95));
    }`,
  });
}
const shardGlass = glassMaterial(88);
const towerGlass = glassMaterial(69);

function shard() {
  const g = new THREE.Group();
  // Four-sided glass tower narrowing towards the top (corners on the diagonals, faces towards ±X / ±Z)
  const BASE_R = 10, BODY_H = 74, TOP_R = 1.6;
  const radiusAt = (y) => BASE_R + (TOP_R - BASE_R) * (y / BODY_H); // same slope continues into the crown
  part(g, new THREE.CylinderGeometry(TOP_R, BASE_R, BODY_H, 4, 1, true).rotateY(Math.PI / 4).translate(0, BODY_H / 2, 0), 0, 0, 0,
    { mat: shardGlass, line: outline });
  // Crown: each glass face carries on past the top to its own height and ends in a point, so the
  // tip splinters apart like the real building while staying inside the tower's own outline
  const heights = [12, 8.5, 14, 10];
  for (let k = 0; k < 4; k++) {
    const a = (k * Math.PI) / 2;                       // face direction
    const dir = new THREE.Vector3(Math.sin(a), 0, Math.cos(a));
    const side = new THREE.Vector3(dir.z, 0, -dir.x);
    const y0 = BODY_H - 2;                             // starts just below the top so there's no gap
    const r0 = radiusAt(y0), yA = BODY_H + heights[k], rA = Math.max(0.12, radiusAt(yA));
    const half = r0 / Math.SQRT2;                      // half the face's width at y0
    const ap0 = r0 / Math.SQRT2, apA = rA / Math.SQRT2; // face's distance from the axis
    const pts = [
      dir.clone().multiplyScalar(ap0).addScaledVector(side, -half).setY(y0),
      dir.clone().multiplyScalar(ap0).addScaledVector(side, half).setY(y0),
      dir.clone().multiplyScalar(apA).setY(yA),
    ];
    const geo = new THREE.BufferGeometry().setFromPoints(pts);
    geo.setIndex([0, 1, 2]);
    geo.computeVertexNormals();
    part(g, geo, 0, 0, 0, { mat: shardGlass, line: outlineBright, edges: 1 });
  }
  g.userData.beacon = new THREE.Vector3(0, BODY_H + 14.5, 0);
  return g;
}

function gherkin() {
  const g = new THREE.Group();
  const pts = [];
  for (let i = 0; i <= 14; i++) {
    const t = i / 14;
    const r = 7.2 * Math.sin(Math.PI * (0.18 + 0.82 * t)) * (1 - 0.15 * t) + 0.2;
    pts.push(new THREE.Vector2(t < 1 ? r : 0, t * 46));
  }
  part(g, new THREE.LatheGeometry(pts, 14), 0, 0, 0, { edges: 10 });
  return g;
}

function walkieTalkie() {
  const g = new THREE.Group();
  part(g, new THREE.CylinderGeometry(9.5, 6.5, 40, 4, 1).rotateY(Math.PI / 4).translate(0, 20, 0), 0, 0, 0);
  part(g, new THREE.PlaneGeometry(9, 3), 0, 37, 6.1, { mat: cool, line: null }); // Sky Garden glow
  return g;
}

function cheesegrater() {
  const g = new THREE.Group();
  const s = new THREE.Shape();
  s.moveTo(-6, 0); s.lineTo(6, 0); s.lineTo(6, 50); s.lineTo(3, 50); s.lineTo(-6, 8); s.closePath();
  const geo = new THREE.ExtrudeGeometry(s, { depth: 9, bevelEnabled: false }).translate(0, 0, -4.5);
  part(g, geo, 0, 0, 0, { ry: Math.PI / 2 });
  return g;
}

function bigBenAndParliament() {
  const g = new THREE.Group();
  // Elizabeth Tower (Big Ben)
  const bx = -30;
  part(g, box(6, 36, 6), bx, 0, 0);
  part(g, box(7.6, 8, 7.6), bx, 36, 0);
  for (const [dx, dz, ry] of [[0, 3.85, 0], [0, -3.85, Math.PI], [3.85, 0, Math.PI / 2], [-3.85, 0, -Math.PI / 2]]) {
    part(g, new THREE.CircleGeometry(2.6, 32), bx + dx, 40, dz, { ry, mat: warm, line: null });
  }
  part(g, box(6, 5, 6), bx, 44, 0);
  part(g, pyramid(4.4, 15), bx, 49, 0);
  part(g, new THREE.CylinderGeometry(0.1, 0.35, 4, 6).translate(0, 2, 0), bx, 64, 0, { line: outlineBright });
  // Palace of Westminster: long facade with pinnacles
  part(g, box(64, 13, 12), 4, 0, -2);
  for (let i = 0; i < 17; i++) {
    const px = -26 + i * 3.8;
    part(g, new THREE.ConeGeometry(0.6, 4, 6).translate(0, 2, 0), px, 13, 4, { edges: 40 });
    if (i % 2 === 0) part(g, new THREE.PlaneGeometry(1, 3), px + 1.9, 6, 4.05, { mat: warm, line: null });
  }
  part(g, box(6, 22, 6), 6, 0, -2);                     // central lantern tower base
  part(g, new THREE.ConeGeometry(3.2, 10, 8).translate(0, 5, 0), 6, 22, -2, { edges: 40 });
  // Victoria Tower
  part(g, box(11, 44, 11), 40, 0, -2);
  for (const cx of [-1, 1]) for (const cz of [-1, 1]) {
    part(g, new THREE.CylinderGeometry(0.6, 0.6, 5, 8).translate(0, 2.5, 0), 40 + cx * 4.8, 44, -2 + cz * 4.8, { edges: 40 });
  }
  return g;
}

function londonEye() {
  const g = new THREE.Group();
  const R = 24, cy = 28;
  const wheel = new THREE.Group();
  wheel.position.y = cy;
  const rimMat = new THREE.MeshBasicMaterial({ color: new THREE.Color('#5fa0ff').multiplyScalar(1.0), fog: false, toneMapped: false });
  wheel.add(new THREE.Mesh(new THREE.TorusGeometry(R, 0.35, 8, 96), rimMat));
  wheel.add(new THREE.Mesh(new THREE.TorusGeometry(R - 2, 0.15, 6, 96), rimMat));
  const spokes = [];
  for (let i = 0; i < 32; i++) {
    const a = (i / 32) * Math.PI * 2;
    spokes.push(new THREE.Vector3(0, 0, 0), new THREE.Vector3(Math.cos(a) * R, Math.sin(a) * R, 0));
    const pod = new THREE.Mesh(new THREE.CapsuleGeometry(0.6, 1.2, 4, 8).rotateZ(Math.PI / 2), cool);
    pod.position.set(Math.cos(a) * (R + 0.9), Math.sin(a) * (R + 0.9), 0);
    wheel.add(pod);
  }
  wheel.add(fatSegments(new THREE.BufferGeometry().setFromPoints(spokes), outline));
  g.add(wheel);
  // A-frame legs
  for (const s of [-1, 1]) {
    const leg = new THREE.CylinderGeometry(0.5, 0.8, 32, 6);
    part(g, leg, s * 5, cy / 2, -6, { rz: s * -0.18, rx: 0.35 });
  }
  g.userData.wheel = wheel;
  return g;
}

function stPauls() {
  const g = new THREE.Group();
  part(g, box(44, 13, 18), 0, 0, 0);
  part(g, new THREE.CylinderGeometry(8, 8, 8, 24).translate(0, 4, 0), 0, 13, 0, { edges: 50 });
  part(g, new THREE.SphereGeometry(8, 24, 12, 0, Math.PI * 2, 0, Math.PI / 2).scale(1, 1.25, 1), 0, 21, 0, { edges: 10 });
  part(g, new THREE.CylinderGeometry(1.2, 1.4, 5, 10).translate(0, 2.5, 0), 0, 31, 0, { edges: 40 });
  part(g, new THREE.ConeGeometry(1.2, 3, 10).translate(0, 1.5, 0), 0, 36, 0, { edges: 40, line: outlineBright });
  for (const s of [-1, 1]) {
    part(g, box(5, 10, 5), s * 19, 13, 4);
    part(g, new THREE.ConeGeometry(2.4, 5, 8).translate(0, 2.5, 0), s * 19, 23, 4, { edges: 40 });
  }
  // Warm glow from the colonnade
  part(g, new THREE.CylinderGeometry(8.05, 8.05, 1.2, 24, 1, true).translate(0, 0.6, 0), 0, 16, 0, { mat: warm, line: null });
  return g;
}

function btTower() {
  const g = new THREE.Group();
  part(g, new THREE.CylinderGeometry(2.4, 3, 44, 16).translate(0, 22, 0), 0, 0, 0, { edges: 50 });
  for (let i = 0; i < 4; i++) {
    part(g, new THREE.CylinderGeometry(3.6, 3.6, 2, 16).translate(0, 1, 0), 0, 44 + i * 2.6, 0, { edges: 50 });
    part(g, new THREE.CylinderGeometry(3.65, 3.65, 0.4, 16, 1, true), 0, 45.8 + i * 2.6, 0, { mat: cool, line: null });
  }
  part(g, new THREE.CylinderGeometry(0.3, 0.6, 8, 8).translate(0, 4, 0), 0, 54.5, 0, { edges: 40 });
  g.userData.beacon = new THREE.Vector3(0, 63, 0);
  return g;
}

function canaryWharf() {
  const g = new THREE.Group();
  // One Canada Square and its two neighbours, in the same tinted glass as the Shard
  part(g, box(10, 60, 10), 0, 0, 0, { mat: towerGlass });
  part(g, pyramid(7.1, 9), 0, 60, 0, { mat: towerGlass });
  for (const s of [-1, 1]) part(g, box(10, 46, 10), s * 15, 0, -4, { mat: towerGlass });
  // Lit window bands
  for (let y = 6; y < 58; y += 6) part(g, new THREE.PlaneGeometry(8, 0.5), 0, y, 5.05, { mat: cool, line: null });
  g.userData.beacon = new THREE.Vector3(0, 69.5, 0);
  return g;
}

function battersea() {
  const g = new THREE.Group();
  part(g, box(42, 22, 28), 0, 0, 0);
  for (const cx of [-1, 1]) for (const cz of [-1, 1]) {
    part(g, new THREE.CylinderGeometry(1.7, 2.3, 26, 16).translate(0, 13, 0), cx * 19, 22, cz * 12, { mat: white, edges: 50 });
  }
  return g;
}

/* ---------------- Skyline ---------------- */

export function buildLondon(scene, updaters, { reducedMotion = false } = {}) {
  const root = new THREE.Group();
  const beacons = [];
  const add = (g, x, z, scale = 1) => {
    place(g, x, z);
    g.scale.setScalar(scale);
    root.add(g);
    g.updateMatrixWorld(true);
    if (g.userData.beacon) beacons.push(g.localToWorld(g.userData.beacon.clone()));
    return g;
  };

  // Straight ahead from the hub (behind the Portfolio room): the City and Tower Bridge.
  add(towerBridge(), 0, -175, 1.6); // the hero landmark, matching the 2D site's header image
  add(shard(), 48, -198);
  add(gherkin(), -40, -205);
  add(walkieTalkie(), -18, -222);
  add(cheesegrater(), -58, -228);
  add(stPauls(), 118, -150);
  // Left (Services side): Westminster and the London Eye.
  add(bigBenAndParliament(), -175, -60);
  const eye = add(londonEye(), -195, 25);
  add(btTower(), -130, -150);
  // Right (Contact side) and behind: Canary Wharf and Battersea.
  add(canaryWharf(), 185, -10);
  add(battersea(), -130, 150);
  scene.add(root);

  // Generic city filler, pushed behind the landmarks
  {
    const count = 160;
    const geo = box(1, 1, 1);
    const mesh = new THREE.InstancedMesh(geo, silhouette, count);
    const m = new THREE.Matrix4();
    const linePos = [];
    for (let i = 0; i < count; i++) {
      const a = (i / count) * Math.PI * 2 + Math.random() * 0.02;
      const rr = 235 + Math.random() * 45;
      const w = 6 + Math.random() * 10, d = 6 + Math.random() * 10, h = 6 + Math.pow(Math.random(), 2.2) * 28;
      const x = Math.sin(a) * rr, z = Math.cos(a) * rr;
      const q = new THREE.Quaternion().setFromAxisAngle(new THREE.Vector3(0, 1, 0), a);
      m.compose(new THREE.Vector3(x, BASE_Y, z), q, new THREE.Vector3(w, h, d));
      mesh.setMatrixAt(i, m);
      const c = [[-0.5, -0.5], [0.5, -0.5], [0.5, 0.5], [-0.5, 0.5]].map(([cx, cz]) => new THREE.Vector3(cx * w, 0, cz * d).applyQuaternion(q).add(new THREE.Vector3(x, 0, z)));
      for (let k = 0; k < 4; k++) linePos.push(c[k].x, BASE_Y + h, c[k].z, c[(k + 1) % 4].x, BASE_Y + h, c[(k + 1) % 4].z);
    }
    mesh.userData.minQuality = 'medium';
    scene.add(mesh);
    const lg = new THREE.BufferGeometry();
    lg.setAttribute('position', new THREE.Float32BufferAttribute(linePos, 3));
    const lines = fatSegments(lg, lineMaterial({ color: '#2a4bd8', width: 1.3, opacity: 0.3, fog: false }));
    lines.userData.minQuality = 'medium';
    scene.add(lines);
  }

  // Red aviation beacons that blink on the tallest towers
  const beaconMat = new THREE.MeshBasicMaterial({ color: new THREE.Color('#ff3040').multiplyScalar(3), fog: false, toneMapped: false });
  const beaconMeshes = beacons.map((p) => {
    const b = new THREE.Mesh(new THREE.SphereGeometry(0.7, 8, 6), beaconMat);
    b.position.copy(p);
    scene.add(b);
    return b;
  });

  if (!reducedMotion) {
    updaters.push((t) => {
      eye.userData.wheel.rotation.z = -t * 0.02;
      const on = Math.sin(t * 2.2) > 0.2;
      for (const b of beaconMeshes) b.visible = on;
    });
  }
}

import * as THREE from 'three';
import { textPlane } from './textures.js';
import { hologramMaterial } from './avatar.js';
import { HumanAvatar } from './humanAvatar.js';
import { lineMaterial, fatSegments } from './lines.js';
import { solutionIcon } from './solutionIcons.js';
import { serviceIcon } from './serviceIcons.js';
import {
  SERVICES, SOLUTIONS, PROCESS, LEGAL, PROJECTS, TEAM, VALUES,
  ABOUT, CONTACT_PAGE, QUOTE_PAGE,
} from './content.js';

const CYAN = new THREE.Color('#06b6d4');

/*
 * Room builders. Each receives a context from world.js:
 *   ctx.scene, ctx.updaters, ctx.reducedMotion, ctx.manager
 *   ctx.glowMat(color, strength, opacity)
 *   ctx.label(text, pos, height)        – billboard label
 *   ctx.block(x, z, r)                   – solid obstacle for the walker
 *   ctx.item({...})                      – register something the visitor can open
 * and a room descriptor { key, x, z, r, dir } where dir points from the hub into the room.
 */

/* ---------------- Shared geometry & materials ---------------- */
const metal = new THREE.MeshStandardMaterial({ color: '#0d1850', metalness: 0.7, roughness: 0.3, emissive: '#0a1550' });
const iconSolid = hologramMaterial('#0a1a66', '#5b8cff', 1.8, 2.2);
const hitMat = new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false });

/** Positions spread around the far side of a room (facing the entrance). */
function arc(room, n, radius, span) {
  const inward = Math.atan2(-room.dir.x, -room.dir.z); // angle pointing back to the hub
  const out = [];
  for (let i = 0; i < n; i++) {
    const a = inward + Math.PI - span / 2 + (n === 1 ? span / 2 : (span * i) / (n - 1));
    out.push({ x: room.x + Math.sin(a) * radius, z: room.z + Math.cos(a) * radius, a });
  }
  return out;
}

/** Point `dist` metres from (x, z) towards the room centre: where the visitor stands to read it. */
function standPoint(room, x, z, dist) {
  const v = new THREE.Vector3(room.x - x, 0, room.z - z).normalize().multiplyScalar(dist);
  return new THREE.Vector3(x + v.x, 0, z + v.z);
}


function pedestal(ctx, x, z, h = 1, r = 0.9) {
  const ped = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.94, r * 1.1, h, 32), metal);
  ped.position.set(x, h / 2, z);
  ctx.scene.add(ped);
  const ring = new THREE.Mesh(new THREE.TorusGeometry(r * 0.95, 0.035, 8, 48), ctx.glowMat(CYAN, 2.4));
  ring.rotation.x = Math.PI / 2;
  ring.position.set(x, h, z);
  ctx.scene.add(ring);
  ctx.block(x, z, r * 1.15);
  return ped;
}

/** A terminal with a glowing screen. Returns meshes to raycast. */
function kiosk(ctx, room, x, z, title, faceTo = room) {
  const g = new THREE.Group();
  g.position.set(x, 0, z);
  g.lookAt(faceTo.x, 0, faceTo.z);
  const post = new THREE.Mesh(new THREE.BoxGeometry(0.5, 1.1, 0.35), metal);
  post.position.y = 0.55;
  g.add(post);
  const screen = new THREE.Mesh(
    new THREE.PlaneGeometry(2.2, 1.3),
    new THREE.MeshBasicMaterial({ color: '#2346d6', transparent: true, opacity: 0.35, toneMapped: false, side: THREE.DoubleSide })
  );
  screen.position.y = 2;
  screen.rotation.x = -0.15;
  g.add(screen);
  const frame = fatSegments(
    new THREE.EdgesGeometry(new THREE.PlaneGeometry(2.2, 1.3)),
    lineMaterial({ color: new THREE.Color(CYAN).multiplyScalar(2.5), width: 2.5, toneMapped: false })
  );
  frame.position.copy(screen.position);
  frame.rotation.copy(screen.rotation);
  g.add(frame);
  const txt = textPlane(title.toUpperCase(), { height: title.length > 12 ? 0.28 : 0.36, spacing: 0.08 });
  txt.position.set(0, 2.05, 0.02);
  txt.rotation.x = -0.15;
  g.add(txt);
  ctx.scene.add(g);
  ctx.block(x, z, 0.5);
  return [screen, txt];
}

/* ---------------- Services: 10 pedestals ---------------- */
export function buildServices(ctx, room) {
  arc(room, SERVICES.length, 10.5, Math.PI * 1.55).forEach((p, i) => {
    const svc = SERVICES[i];
    const ped = pedestal(ctx, p.x, p.z);
    // Icon that shows the field, floating over the pedestal and facing the middle of the room
    const holder = new THREE.Group();
    holder.position.set(p.x, 2.2, p.z);
    holder.lookAt(room.x, 2.2, room.z);
    const icon = serviceIcon(svc.icon, iconSolid);
    icon.group.scale.setScalar(0.85);
    holder.add(icon.group);
    ctx.scene.add(holder);
    if (!ctx.reducedMotion) {
      ctx.updaters.push((t) => {
        icon.group.rotation.y = Math.sin(t * 0.6 + i * 0.7) * 0.35; // gentle sway, never edge-on
        icon.group.position.y = Math.sin(t * 1.4 + i * 0.7) * 0.1;
        icon.update(t);
      });
    }
    ctx.label(svc.label, new THREE.Vector3(p.x, i % 2 ? 3.95 : 3.3, p.z));
    ctx.item({ kind: 'page', data: svc, area: room.key, pos: standPoint(room, p.x, p.z, 1.9), radius: 2.9, prompt: `View ${svc.label}`, hit: [icon.hit, ped], eyebrow: 'Service' });
  });
}

/* ---------------- Solutions: 6 holo screens ---------------- */
export function buildSolutions(ctx, room) {
  const panelGeo = new THREE.PlaneGeometry(2.6, 3.4);
  const edgeGeo = new THREE.EdgesGeometry(panelGeo);
  arc(room, SOLUTIONS.length, 8.6, Math.PI * 1.3).forEach((p, i) => {
    const sol = SOLUTIONS[i];
    const g = new THREE.Group();
    g.position.set(p.x, 0, p.z);
    g.lookAt(room.x, 0, room.z);
    const panel = new THREE.Mesh(panelGeo, new THREE.MeshBasicMaterial({ color: '#1b3bd1', transparent: true, opacity: 0.18, side: THREE.DoubleSide, depthWrite: false, toneMapped: false }));
    panel.position.y = 2.6;
    g.add(panel);
    const edge = fatSegments(edgeGeo, lineMaterial({ color: new THREE.Color('#5fa0ff').multiplyScalar(2.2), width: 2.5, toneMapped: false }));
    edge.position.y = 2.6;
    g.add(edge);
    // Long names ("Workflow Automation") go on two lines instead of shrinking to fit one
    const long = sol.label.length > 12;
    const text = long ? sol.label.toUpperCase().replace(' ', '\n') : sol.label.toUpperCase();
    const title = textPlane(text, { height: 0.46, spacing: 0.05, fit: 2.4 });
    if (long) title.textAlign = 'center';
    title.position.set(0, 1.75, 0.02);
    g.add(title);
    // Scan line sweeping down the screen
    const scan = new THREE.Mesh(new THREE.PlaneGeometry(2.5, 0.04), ctx.glowMat('#8fc4ff', 2, 0.8));
    scan.position.set(0, 2.6, 0.01);
    g.add(scan);
    // Icon that shows the field (browser, server rack, phone, neural net, gears, megaphone), floating in
    // front of the screen and facing the room
    const icon = solutionIcon(sol.icon, iconSolid);
    icon.group.position.set(0, 2.95, 0.55);
    g.add(icon.group);
    ctx.scene.add(g);
    const phase = i * 0.37;
    if (!ctx.reducedMotion) {
      ctx.updaters.push((t) => {
        scan.position.y = 2.6 + 1.6 * Math.cos((t * 0.5 + phase) * Math.PI);
        icon.group.rotation.y = Math.sin(t * 0.6 + i) * 0.35; // gentle sway, never edge-on
        icon.group.position.y = 2.95 + Math.sin(t * 1.4 + i) * 0.08;
        icon.update(t);
      });
    }
    ctx.block(p.x, p.z, 1.1);
    ctx.item({ kind: 'page', data: sol, area: room.key, pos: standPoint(room, p.x, p.z, 2.2), radius: 2.7, prompt: `View ${sol.label}`, hit: [panel, icon.hit, title], eyebrow: 'Solution' });
  });
}

/* ---------------- Process: 8 numbered steps along a glowing path ---------------- */
export function buildProcess(ctx, room) {
  const pts = arc(room, PROCESS.length, 8.8, Math.PI * 1.62);
  const path = [];
  pts.forEach((p, i) => {
    const step = PROCESS[i];
    // The step's floor marker is the standard light-circle stand (world.js); this invisible disc
    // just makes the spot tappable
    const pad = new THREE.Mesh(new THREE.CylinderGeometry(1.15, 1.15, 0.1, 32), hitMat);
    pad.position.set(p.x, 0.05, p.z);
    ctx.scene.add(pad);
    // Billboard so numbers read correctly from anywhere (fixed planes looked mirrored from behind)
    const num = ctx.label(String(step.step).padStart(2, '0'), new THREE.Vector3(p.x, 2.2, p.z), 1.3);
    // Softer than pure white so the big numbers don't bloom into a glare
    num.color = new THREE.Color('#7f97cf');
    num.outlineOpacity = 0.3;
    ctx.label(step.label, new THREE.Vector3(p.x, 3.35, p.z), 0.38);
    path.push(new THREE.Vector3(p.x, 0.06, p.z));
    const phase = i * 0.5;
    if (!ctx.reducedMotion) ctx.updaters.push((t) => { num.position.y = 2.2 + Math.sin(t * 1.3 + phase) * 0.1; });
    ctx.item({ kind: 'page', data: step, area: room.key, pos: new THREE.Vector3(p.x, 0, p.z), radius: 1.9, prompt: `Step ${step.step}: ${step.label}`, hit: [num, pad], eyebrow: `Our process · step ${step.step} of ${PROCESS.length}` });
  });
  // Glowing path joining the steps, with a pulse that travels along it
  const curve = new THREE.CatmullRomCurve3(path);
  ctx.scene.add(new THREE.Mesh(new THREE.TubeGeometry(curve, 160, 0.05, 6), ctx.glowMat('#3f6dff', 2.2)));
  const pulse = new THREE.Mesh(new THREE.SphereGeometry(0.22, 12, 8), ctx.glowMat('#bfe0ff', 3));
  ctx.scene.add(pulse);
  if (!ctx.reducedMotion) ctx.updaters.push((t) => pulse.position.copy(curve.getPointAt((t * 0.06) % 1)).setY(0.2));
  else pulse.visible = false;
}

/* ---------------- About: team holograms + story/values terminals ---------------- */
export function buildAbout(ctx, room) {
  const colours = ['#2f6bff', '#06b6d4', '#8b5cf6', '#ec4899'];
  arc(room, TEAM.length, 8.4, Math.PI * 0.75).forEach((p, i) => {
    const m = TEAM[i];
    pedestal(ctx, p.x, p.z, 0.6, 1.0);
    const statue = new HumanAvatar(colours[i % colours.length], ctx.manager);
    statue.root.position.set(p.x, 0.6, p.z);
    statue.root.lookAt(room.x, 0.6, room.z);
    statue.root.scale.setScalar(1.05);
    ctx.scene.add(statue.root);
    ctx.label(m.name, new THREE.Vector3(p.x, 3.25, p.z), 0.4);
    ctx.label(m.role, new THREE.Vector3(p.x, 2.85, p.z), 0.26);
    const phase = i * 1.3;
    ctx.updaters.push((t, dt) => statue.update(dt, 0, t + phase));
    // Raycast proxy around the statue
    const proxy = new THREE.Mesh(new THREE.CylinderGeometry(0.6, 0.6, 2.4, 8), hitMat);
    proxy.position.set(p.x, 1.8, p.z);
    ctx.scene.add(proxy);
    ctx.item({ kind: 'team', data: m, area: room.key, pos: standPoint(room, p.x, p.z, 2.0), radius: 2.4, prompt: `Meet ${m.name}`, hit: [proxy] });
  });
  // Terminals either side of the entrance
  const side = new THREE.Vector3(-room.dir.z, 0, room.dir.x);
  const at = (s, back) => new THREE.Vector3(room.x, 0, room.z).addScaledVector(side, s).addScaledVector(room.dir, back);
  // Out to the sides of the team line-up, nearer the entrance, so they don't stand in front of anyone
  const story = at(-9.5, -2.5);
  ctx.item({ kind: 'page', data: ABOUT, area: room.key, pos: standPoint(room, story.x, story.z, 1.4), radius: 2.4, prompt: 'Our story', hit: kiosk(ctx, room, story.x, story.z, 'Our Story'), eyebrow: 'About us' });
  const values = at(9.5, -2.5);
  ctx.item({ kind: 'values', data: VALUES, area: room.key, pos: standPoint(room, values.x, values.z, 1.4), radius: 2.4, prompt: 'Our values', hit: kiosk(ctx, room, values.x, values.z, 'Our Values') });
}

/* ---------------- Legal: archive of monoliths ---------------- */
export function buildLegal(ctx, room) {
  const slabGeo = new THREE.BoxGeometry(1.5, 3.4, 0.32);
  slabGeo.translate(0, 1.7, 0);
  const slabEdges = new THREE.EdgesGeometry(slabGeo);
  const edgeMat = lineMaterial({ color: new THREE.Color('#5fa0ff').multiplyScalar(1.8), width: 2.2, toneMapped: false });
  arc(room, LEGAL.length, 9.2, Math.PI * 1.7).forEach((p, i) => {
    const doc = LEGAL[i];
    const g = new THREE.Group();
    g.position.set(p.x, 0, p.z);
    g.lookAt(room.x, 0, room.z);
    const slab = new THREE.Mesh(slabGeo, metal);
    g.add(slab);
    g.add(fatSegments(slabEdges, edgeMat));
    // Glowing "text lines" on the face
    for (let k = 0; k < 6; k++) {
      const line = new THREE.Mesh(new THREE.PlaneGeometry(k === 0 ? 0.9 : 1.0 - (k % 3) * 0.15, 0.05), ctx.glowMat('#8fc4ff', 1.4, 0.8));
      line.position.set(k === 0 ? 0 : -0.05, 2.7 - k * 0.32, 0.17);
      g.add(line);
    }
    ctx.scene.add(g);
    ctx.label(doc.label, new THREE.Vector3(p.x, i % 2 ? 4.45 : 3.95, p.z), 0.34);
    ctx.block(p.x, p.z, 0.8);
    ctx.item({ kind: 'page', data: doc, area: room.key, pos: standPoint(room, p.x, p.z, 1.6), radius: 2.0, prompt: `Read ${doc.label}`, hit: [slab], eyebrow: 'Legal', full: true });
  });
}

/* ---------------- Portfolio: gallery of holographic browser screens ---------------- */
// Screen size (metres) matches the websites' aspect (1024 × 580 textures)
const LENS = new THREE.Color('#5b8cff');
const SCREEN_W = 3.5, SCREEN_H = SCREEN_W * (580 / 1024), SCREEN_Y = 3.15, SCREEN_TILT = -0.08;
const sheenMaterial = () => new THREE.ShaderMaterial({
  uniforms: { uT: { value: -1 } },
  transparent: true, depthWrite: false, toneMapped: false, blending: THREE.AdditiveBlending,
  vertexShader: 'varying vec2 vUv; void main(){ vUv = uv; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
  // A soft diagonal band of light that sweeps across the glass
  fragmentShader: `uniform float uT; varying vec2 vUv;
    void main(){ float d = (vUv.x + vUv.y * 0.6) - uT; float a = exp(-d * d * 90.0) * 0.22;
      gl_FragColor = vec4(vec3(0.75, 0.88, 1.0) * a, a); }`,
});
// Light cone from the floor projector up to the bottom of the screen, fading with height
const beamMaterial = () => new THREE.ShaderMaterial({
  uniforms: { uColor: { value: new THREE.Color('#3f7bff') } },
  transparent: true, depthWrite: false, toneMapped: false, side: THREE.DoubleSide, blending: THREE.AdditiveBlending,
  vertexShader: 'varying float vH; void main(){ vH = uv.y; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
  fragmentShader: 'uniform vec3 uColor; varying float vH; void main(){ float a = 0.16 * (1.0 - vH) * (1.0 - vH) + 0.02; gl_FragColor = vec4(uColor * a * 2.0, a); }',
});

function beamGeometry(bottomW, topW, height, depth) {
  // Four open sides of a frustum, uv.y = 0 at the projector, 1 at the screen
  const b = [[-bottomW / 2, -depth / 2], [bottomW / 2, -depth / 2], [bottomW / 2, depth / 2], [-bottomW / 2, depth / 2]];
  const t = [[-topW / 2, -0.04], [topW / 2, -0.04], [topW / 2, 0.04], [-topW / 2, 0.04]];
  const pos = [], uv = [];
  for (let i = 0; i < 4; i++) {
    const j = (i + 1) % 4;
    const quad = [[b[i], 0], [b[j], 0], [t[j], 1], [b[i], 0], [t[j], 1], [t[i], 1]];
    for (const [[x, z], v] of quad) { pos.push(x, v * height, z); uv.push(0, v); }
  }
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
  geo.setAttribute('uv', new THREE.Float32BufferAttribute(uv, 2));
  return geo;
}

export function buildPortfolio(ctx, room) {
  const loader = new THREE.TextureLoader(ctx.manager);
  const bezelMat = lineMaterial({ color: new THREE.Color('#5fa0ff').multiplyScalar(2.2), width: 2.5, toneMapped: false });
  const cornerMat = lineMaterial({ color: new THREE.Color(CYAN).multiplyScalar(2.8), width: 4, toneMapped: false });
  const frameGeo = new THREE.EdgesGeometry(new THREE.PlaneGeometry(SCREEN_W + 0.1, SCREEN_H + 0.34));
  // Corner brackets: short L shapes at each corner of the frame
  const hw = (SCREEN_W + 0.1) / 2 + 0.08, hh = (SCREEN_H + 0.34) / 2 + 0.08, L = 0.38;
  const corners = [];
  for (const sx of [-1, 1]) for (const sy of [-1, 1]) {
    corners.push(sx * hw, sy * hh, 0, sx * (hw - L), sy * hh, 0, sx * hw, sy * hh, 0, sx * hw, sy * (hh - L), 0);
  }
  const cornerGeo = new THREE.BufferGeometry();
  cornerGeo.setAttribute('position', new THREE.Float32BufferAttribute(corners, 3));
  const beamGeo = beamGeometry(0.7, SCREEN_W * 0.92, SCREEN_Y - SCREEN_H / 2 - 0.3 - 0.12, 0.5);

  arc(room, PROJECTS.length, 10, Math.PI * 0.98).forEach((p, i) => {
    const proj = PROJECTS[i];
    const g = new THREE.Group();
    g.position.set(p.x, 0, p.z);
    g.lookAt(room.x, 0, room.z);

    // Screen: browser window floating above the projector, tilted back slightly
    const screen = new THREE.Group();
    screen.position.y = SCREEN_Y;
    screen.rotation.x = SCREEN_TILT;
    g.add(screen);
    const back = new THREE.Mesh(new THREE.PlaneGeometry(SCREEN_W + 0.1, SCREEN_H + 0.34), new THREE.MeshBasicMaterial({ color: '#070d33', side: THREE.DoubleSide }));
    back.position.set(0, 0.12, -0.01);
    screen.add(back);
    // Site screenshot, dimmed a little so white pages don't blow out into glow
    const siteMat = new THREE.MeshBasicMaterial({ color: '#16224f' });
    const site = new THREE.Mesh(new THREE.PlaneGeometry(SCREEN_W, SCREEN_H), siteMat);
    screen.add(site);
    loader.load(proj.tex ?? proj.img, (tex) => {
      tex.colorSpace = THREE.SRGBColorSpace;
      tex.anisotropy = 8;
      siteMat.map = tex;
      siteMat.color.setScalar(0.8);
      siteMat.needsUpdate = true;
    });
    // Browser bar: three dots + "PROJECT 0n"
    const bar = new THREE.Mesh(new THREE.PlaneGeometry(SCREEN_W, 0.24), ctx.glowMat('#1b2f9a', 1.1));
    bar.position.set(0, SCREEN_H / 2 + 0.12, 0.002);
    screen.add(bar);
    ['#ef4444', '#facc15', '#22c55e'].forEach((c, k) => {
      const dot = new THREE.Mesh(new THREE.CircleGeometry(0.045, 16), ctx.glowMat(c, 1.8));
      dot.position.set(-SCREEN_W / 2 + 0.16 + k * 0.14, SCREEN_H / 2 + 0.12, 0.005);
      screen.add(dot);
    });
    const tag = textPlane(`PROJECT ${String(i + 1).padStart(2, '0')}`, { height: 0.2, weight: 700, spacing: 0.18, color: '#cfe0ff' });
    tag.position.set(0, SCREEN_H / 2 + 0.12, 0.01);
    screen.add(tag);
    const frame = fatSegments(frameGeo, bezelMat);
    frame.position.set(0, 0.12, 0.004);
    screen.add(frame);
    const brackets = fatSegments(cornerGeo, cornerMat);
    brackets.position.set(0, 0.12, 0.006);
    screen.add(brackets);
    const sheen = new THREE.Mesh(new THREE.PlaneGeometry(SCREEN_W, SCREEN_H), sheenMaterial());
    sheen.position.z = 0.008;
    screen.add(sheen);

    // Title and tags on a glass plate below the screen
    const plateY = SCREEN_Y - SCREEN_H / 2 - 0.62;
    const plate = new THREE.Mesh(new THREE.PlaneGeometry(SCREEN_W * 0.92, 0.62), new THREE.MeshBasicMaterial({ color: '#0c1a66', transparent: true, opacity: 0.55, depthWrite: false, side: THREE.DoubleSide }));
    plate.position.set(0, plateY, 0.05);
    g.add(plate);
    const plateEdge = new THREE.Mesh(new THREE.PlaneGeometry(SCREEN_W * 0.92, 0.025), ctx.glowMat(CYAN, 2.4));
    plateEdge.position.set(0, plateY + 0.31, 0.055);
    g.add(plateEdge);
    const title = textPlane(proj.title, { height: 0.3, weight: 800, spacing: 0.02, fit: SCREEN_W * 0.86 });
    title.position.set(0, plateY + 0.1, 0.07);
    g.add(title);
    const tags = textPlane(proj.tags.join('  ·  '), { height: 0.17, weight: 700, spacing: 0.04, color: '#9fc3ff', glow: '#1f3cc4', fit: SCREEN_W * 0.86 });
    tags.position.set(0, plateY - 0.15, 0.07);
    g.add(tags);

    // Floor projector with a light cone up to the screen
    const puck = new THREE.Mesh(new THREE.CylinderGeometry(0.55, 0.65, 0.14, 6), metal);
    puck.position.y = 0.07;
    g.add(puck);
    const lens = new THREE.Mesh(new THREE.CircleGeometry(0.32, 6), ctx.glowMat('#5b8cff', 2.2));
    lens.rotation.x = -Math.PI / 2;
    lens.position.y = 0.145;
    g.add(lens);
    const ring = new THREE.Mesh(new THREE.TorusGeometry(0.6, 0.025, 6, 6), ctx.glowMat(CYAN, 2.4));
    ring.rotation.x = Math.PI / 2;
    ring.position.y = 0.145;
    g.add(ring);
    const beam = new THREE.Mesh(beamGeo, beamMaterial());
    beam.position.y = 0.15;
    g.add(beam);

    ctx.scene.add(g);
    // Solid across the screen's whole width (3.5 m), not just at the projector, so the avatar can't
    // walk into the sides of the screen
    g.updateMatrixWorld(true);
    for (const along of [-1.2, 0, 1.2]) {
      const b = new THREE.Vector3(along, 0, 0).applyMatrix4(g.matrixWorld);
      ctx.block(b.x, b.z, 0.8);
    }
    const phase = i * 0.9;
    if (!ctx.reducedMotion) {
      ctx.updaters.push((t) => {
        // Sheen sweeps across every ~6 s; the screen hovers very slightly
        sheen.material.uniforms.uT.value = ((t * 0.28 + phase) % 1.7) * 1.6 - 0.6;
        screen.position.y = SCREEN_Y + Math.sin(t * 0.9 + phase) * 0.05;
        lens.material.color.copy(LENS).multiplyScalar(1.8 + 0.5 * Math.sin(t * 2.2 + phase));
      });
    }
    g.updateMatrixWorld(true);
    const standPos = new THREE.Vector3(0, 0, 0.6).applyMatrix4(g.matrixWorld);
    ctx.item({ kind: 'project', data: { ...proj, path: proj.external ? '/portfolio/' : proj.href }, area: room.key, pos: standPos, radius: 3, prompt: `View ${proj.title}`, hit: [site, bar, plate, title] });
  });
}

/* ---------------- Contact: globe + live forms ---------------- */
export function buildContact(ctx, room) {
  const globe = new THREE.Group();
  const sphere = new THREE.Mesh(new THREE.IcosahedronGeometry(1.6, 3), ctx.glowMat('#4f8cff', 1.4, 0.35));
  sphere.material.wireframe = true;
  const inner = new THREE.Mesh(new THREE.SphereGeometry(1.45, 32, 24), hologramMaterial('#04103d', '#3f6dff', 2.5, 2));
  globe.add(inner, sphere);
  const orbit = new THREE.Mesh(new THREE.TorusGeometry(2.3, 0.03, 8, 120), ctx.glowMat(CYAN, 2.5));
  orbit.rotation.x = 1.2;
  globe.add(orbit);
  globe.position.set(room.x, 3.4, room.z);
  ctx.scene.add(globe);
  pedestal(ctx, room.x, room.z, 0.5, 1.2);
  if (!ctx.reducedMotion) ctx.updaters.push((t) => { globe.rotation.y = t * 0.25; orbit.rotation.z = t * 0.5; });

  const side = new THREE.Vector3(-room.dir.z, 0, room.dir.x);
  const kiosks = [
    // Out to the sides, leaving the globe in the middle on its own
    { kind: 'quote', title: 'Get a Quote', off: -7.2, data: QUOTE_PAGE },
    { kind: 'contact', title: 'Contact Us', off: 7.2, data: CONTACT_PAGE },
  ];
  for (const k of kiosks) {
    const p = new THREE.Vector3(room.x, 0, room.z).addScaledVector(side, k.off).addScaledVector(room.dir, 0.5);
    const hit = kiosk(ctx, room, p.x, p.z, k.title);
    ctx.item({ kind: k.kind, data: k.data, area: room.key, pos: standPoint(room, p.x, p.z, 1.3), radius: 2.6, prompt: k.title, hit });
  }
}

export const BUILDERS = {
  services: buildServices,
  solutions: buildSolutions,
  process: buildProcess,
  about: buildAbout,
  legal: buildLegal,
  portfolio: buildPortfolio,
  contact: buildContact,
};

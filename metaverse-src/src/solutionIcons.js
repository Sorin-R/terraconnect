import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { textPlane } from './textures.js';
import { lineMaterial, fatSegments } from './lines.js';

/*
 * Holographic icons for the Solutions room: each one shows its field at a glance
 * (a browser for front-end, a server rack for back-end, a phone, a neural network, gears, a megaphone).
 * Every builder returns { group, update(t) }. Icons are about 1.5 m across, centred on the group's
 * origin and facing +Z (the room), drawn with the shared hologram material plus glowing accents.
 */

export const glow = (color, strength = 2.2, opacity = 1) =>
  new THREE.MeshBasicMaterial({ color: new THREE.Color(color).multiplyScalar(strength), toneMapped: false, transparent: opacity < 1, opacity, depthWrite: opacity >= 1 });

export const BLUE = '#5b8cff', CYAN = '#22d3ee', GREEN = '#22c55e', AMBER = '#facc15', RED = '#ef4444', PINK = '#ec4899';

/* ---------- Front-End: browser window with a page layout and a </> tag ---------- */
function frontEnd(solid) {
  const g = new THREE.Group();
  const win = new THREE.Mesh(new RoundedBoxGeometry(1.6, 1.12, 0.06, 3, 0.05), solid);
  g.add(win);
  const bar = new THREE.Mesh(new THREE.BoxGeometry(1.56, 0.17, 0.02), glow(BLUE, 1.4));
  bar.position.set(0, 0.45, 0.04);
  g.add(bar);
  [RED, AMBER, GREEN].forEach((c, i) => {
    const dot = new THREE.Mesh(new THREE.CircleGeometry(0.035, 16), glow(c, 2));
    dot.position.set(-0.68 + i * 0.1, 0.45, 0.056);
    g.add(dot);
  });
  // Page layout: hero banner, then two columns of content
  const block = (w, h, x, y, c, s) => {
    const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), glow(c, s, 0.85));
    m.position.set(x, y, 0.04);
    g.add(m);
    return m;
  };
  const hero = block(1.4, 0.3, 0, 0.17, CYAN, 1.3);
  block(0.62, 0.08, -0.39, -0.08, BLUE, 1.6);
  block(0.62, 0.08, -0.39, -0.2, BLUE, 1.1);
  block(0.62, 0.08, -0.39, -0.32, BLUE, 1.1);
  block(0.66, 0.34, 0.37, -0.2, BLUE, 0.9);
  const tag = textPlane('</>', { height: 0.5, color: '#ffffff', glow: CYAN, weight: 800, spacing: 0 });
  tag.position.set(0.62, -0.5, 0.22);
  g.add(tag);
  return {
    group: g,
    update(t) { hero.material.opacity = 0.65 + 0.25 * Math.sin(t * 2); },
  };
}

/* ---------- Back-End: server rack with blinking status lights ---------- */
function backEnd(solid) {
  const g = new THREE.Group();
  const leds = [];
  for (let i = 0; i < 3; i++) {
    const y = 0.38 - i * 0.38;
    const unit = new THREE.Mesh(new RoundedBoxGeometry(1.35, 0.3, 0.7, 2, 0.04), solid);
    unit.position.y = y;
    g.add(unit);
    // Drive-bay slots across the front
    for (let k = 0; k < 4; k++) {
      const slot = new THREE.Mesh(new THREE.PlaneGeometry(0.16, 0.035), glow(BLUE, 1.6));
      slot.position.set(-0.05 + k * 0.2, y, 0.355);
      g.add(slot);
    }
    for (let k = 0; k < 2; k++) {
      const led = new THREE.Mesh(new THREE.CircleGeometry(0.035, 14), glow(k ? CYAN : GREEN, 2.6));
      led.position.set(-0.5 + k * 0.12, y, 0.356);
      g.add(led);
      leds.push({ m: led, phase: i * 1.7 + k * 0.9, speed: 3 + ((i + k) % 3) * 1.6 });
    }
  }
  return {
    group: g,
    update(t) { for (const l of leds) l.m.visible = Math.sin(t * l.speed + l.phase) > -0.35; },
  };
}

/* ---------- Mobile Apps: phone with a grid of app icons ---------- */
function mobileApps(solid) {
  const g = new THREE.Group();
  const body = new THREE.Mesh(new RoundedBoxGeometry(0.72, 1.35, 0.08, 4, 0.09), solid);
  g.add(body);
  const screen = new THREE.Mesh(new THREE.PlaneGeometry(0.62, 1.16), glow('#13238a', 1.2, 0.9));
  screen.position.z = 0.045;
  g.add(screen);
  const notch = new THREE.Mesh(new THREE.PlaneGeometry(0.18, 0.035), glow('#000000', 1));
  notch.position.set(0, 0.53, 0.05);
  g.add(notch);
  const colors = [CYAN, PINK, AMBER, GREEN, BLUE, RED, '#a855f7', CYAN, GREEN, AMBER, BLUE, PINK];
  const apps = [];
  colors.forEach((c, i) => {
    const app = new THREE.Mesh(new THREE.PlaneGeometry(0.12, 0.12), glow(c, 1.8));
    app.position.set(-0.19 + (i % 3) * 0.19, 0.36 - Math.floor(i / 3) * 0.2, 0.05);
    g.add(app);
    apps.push(app);
  });
  const home = new THREE.Mesh(new THREE.PlaneGeometry(0.22, 0.025), glow('#ffffff', 1.4));
  home.position.set(0, -0.52, 0.05);
  g.add(home);
  return {
    group: g,
    // Apps "open" one after another: each briefly pops a little bigger
    update(t) {
      const active = Math.floor(t * 1.5) % apps.length;
      apps.forEach((a, i) => a.scale.setScalar(i === active ? 1.3 : 1));
    },
  };
}

/* ---------- AI Agency: neural network with signals flowing through it ---------- */
function aiAgency() {
  const g = new THREE.Group();
  const layers = [3, 4, 4, 2];
  const nodes = layers.map((n, li) => Array.from({ length: n }, (_, k) => new THREE.Vector3(-0.66 + li * 0.44, (k - (n - 1) / 2) * 0.34, 0)));
  const pts = [];
  for (let li = 0; li < nodes.length - 1; li++) {
    for (const a of nodes[li]) for (const b of nodes[li + 1]) pts.push(a.x, a.y, a.z, b.x, b.y, b.z);
  }
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.Float32BufferAttribute(pts, 3));
  g.add(fatSegments(geo, lineMaterial({ color: new THREE.Color(BLUE).multiplyScalar(2), width: 1.8, opacity: 0.85, toneMapped: false })));
  const sphere = new THREE.SphereGeometry(0.075, 18, 12);
  const balls = [];
  nodes.forEach((layer, li) => layer.forEach((p) => {
    const m = new THREE.Mesh(sphere, glow(li === 0 || li === nodes.length - 1 ? CYAN : '#8fb4ff', 2.2));
    m.position.copy(p);
    g.add(m);
    balls.push({ m, li });
  }));
  return {
    group: g,
    // A wave of activity sweeps from the input layer to the output layer
    update(t) {
      const front = (t * 1.6) % (layers.length + 1);
      for (const b of balls) b.m.scale.setScalar(1 + 0.6 * Math.max(0, 1 - Math.abs(front - b.li)));
    },
  };
}

/* ---------- Workflow Automation: three interlocking gears ---------- */
export function gearGeometry(r, teeth, depth = 0.12) {
  const shape = new THREE.Shape();
  const root = r - 0.075;
  for (let i = 0; i < teeth; i++) {
    const a0 = (i / teeth) * Math.PI * 2;
    const step = (Math.PI * 2) / teeth;
    const pts = [[root, a0], [r, a0 + step * 0.18], [r, a0 + step * 0.48], [root, a0 + step * 0.66]];
    pts.forEach(([rr, a], k) => {
      const x = Math.cos(a) * rr, y = Math.sin(a) * rr;
      if (i === 0 && k === 0) shape.moveTo(x, y); else shape.lineTo(x, y);
    });
  }
  shape.closePath();
  const hole = new THREE.Path();
  hole.absarc(0, 0, r * 0.3, 0, Math.PI * 2, true);
  shape.holes.push(hole);
  const geo = new THREE.ExtrudeGeometry(shape, { depth, bevelEnabled: false, curveSegments: 4 });
  geo.translate(0, 0, -depth / 2);
  return geo;
}
function workflow(solid) {
  const g = new THREE.Group();
  const specs = [
    { r: 0.48, teeth: 12, x: -0.3, y: 0.12, dir: 1 },
    { r: 0.32, teeth: 8, x: 0.46, y: 0.3, dir: -1 },
    { r: 0.3, teeth: 8, x: 0.34, y: -0.42, dir: -1 },
  ];
  const outline = lineMaterial({ color: new THREE.Color(CYAN).multiplyScalar(2.2), width: 2, toneMapped: false });
  const face = glow(BLUE, 0.9, 0.55);
  const gears = specs.map((s) => {
    const geo = gearGeometry(s.r, s.teeth);
    const m = new THREE.Mesh(geo, solid);
    m.position.set(s.x, s.y, 0);
    // Glowing tooth outline and a translucent face, so the gear shape reads from the front
    m.add(fatSegments(new THREE.EdgesGeometry(geo, 30), outline));
    const front = new THREE.Mesh(geo, face);
    front.scale.z = 0.05;
    front.position.z = 0.062;
    m.add(front);
    const hub = new THREE.Mesh(new THREE.RingGeometry(s.r * 0.3, s.r * 0.38, 24), glow(CYAN, 2.2));
    hub.position.z = 0.066;
    m.add(hub);
    g.add(m);
    return { m, s };
  });
  return {
    group: g,
    // Meshing gears: angular speed inversely proportional to the number of teeth
    update(t) { for (const { m, s } of gears) m.rotation.z = s.dir * t * (6 / s.teeth); },
  };
}

/* ---------- Marketing: megaphone sending out waves ---------- */
function marketing(solid) {
  const g = new THREE.Group();
  const horn = solid.clone();
  horn.side = THREE.DoubleSide;
  const cone = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.12, 0.85, 32, 1, true), horn);
  cone.rotation.z = -Math.PI / 2; // narrow end left, wide mouth facing right
  cone.position.x = -0.2;
  g.add(cone);
  const back = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 0.22, 24), solid);
  back.rotation.z = Math.PI / 2;
  back.position.x = -0.72;
  g.add(back);
  const handle = new THREE.Mesh(new RoundedBoxGeometry(0.12, 0.34, 0.12, 2, 0.04), solid);
  handle.position.set(-0.42, -0.25, 0);
  handle.rotation.z = 0.25;
  g.add(handle);
  const rim = new THREE.Mesh(new THREE.TorusGeometry(0.42, 0.025, 8, 40), glow(CYAN, 2.2));
  rim.rotation.y = Math.PI / 2;
  rim.position.x = 0.225;
  g.add(rim);
  const waves = [0, 1, 2].map((i) => {
    const span = Math.PI * 0.55;
    const geo = new THREE.TorusGeometry(0.5 + i * 0.17, 0.028, 8, 32, span);
    geo.rotateZ(-span / 2); // arc centred on +X, in front of the mouth
    const m = new THREE.Mesh(geo, glow(PINK, 2.2, 1));
    m.material.transparent = true;
    m.position.x = 0.05;
    g.add(m);
    return m;
  });
  return {
    group: g,
    // Waves ripple outwards from the mouth, one after another
    update(t) {
      waves.forEach((w, i) => {
        const k = (t * 0.9 + i / 3) % 1;
        w.scale.setScalar(0.85 + k * 0.4);
        w.material.opacity = Math.sin(k * Math.PI);
      });
    },
  };
}

const BUILDERS = { frontEnd, backEnd, mobileApps, aiAgency, workflow, marketing };

/** Build the icon for one solution; `kind` is the key in BUILDERS. */
export function solutionIcon(kind, solid) {
  const icon = BUILDERS[kind](solid);
  // Invisible box covering the icon so it can be tapped/clicked
  const hit = new THREE.Mesh(new THREE.BoxGeometry(1.7, 1.5, 0.4), new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false }));
  icon.group.add(hit);
  icon.hit = hit;
  return icon;
}

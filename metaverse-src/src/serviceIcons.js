import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { textPlane } from './textures.js';
import { lineMaterial, fatSegments } from './lines.js';
import { glow, gearGeometry, BLUE, CYAN, GREEN, AMBER, RED, PINK } from './solutionIcons.js';

/*
 * Holographic icons for the Services room, one per service, each showing its field:
 * a light bulb (AI consulting), a robot head (AI automation), a lead funnel (marketing automation),
 * a globe (web apps), a shopping cart (e-commerce), code braces with a gear (custom software),
 * an iOS phone, an Android phone with its robot, an atom (React Native) and three synced devices
 * (cross-platform). Each builder returns { group, update(t) }; icons are ~1.5 m across, centred on
 * the origin and facing +Z.
 */

const lines = (pts, color, width = 2, strength = 2) => {
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.Float32BufferAttribute(pts, 3));
  return fatSegments(geo, lineMaterial({ color: new THREE.Color(color).multiplyScalar(strength), width, toneMapped: false }));
};
/** Closed loop of points [[x, y], ...] in the z = 0 plane as segment pairs. */
const loop = (pts, z = 0) => pts.flatMap((p, i) => { const q = pts[(i + 1) % pts.length]; return [p[0], p[1], z, q[0], q[1], z]; });

/* ---------- AI Consulting: light bulb with "AI" inside ---------- */
function aiConsulting(solid) {
  const g = new THREE.Group();
  const glass = new THREE.Mesh(new THREE.SphereGeometry(0.42, 32, 20), glow(AMBER, 0.5, 0.22));
  glass.position.y = 0.18;
  g.add(glass);
  const rimGlass = new THREE.Mesh(new THREE.SphereGeometry(0.43, 32, 20), solid);
  rimGlass.position.y = 0.18;
  g.add(rimGlass);
  const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.17, 0.22, 24), solid);
  neck.position.y = -0.27;
  g.add(neck);
  const base = new THREE.Mesh(new THREE.CylinderGeometry(0.17, 0.17, 0.24, 24), solid);
  base.position.y = -0.48;
  g.add(base);
  for (let i = 0; i < 3; i++) {
    const ring = new THREE.Mesh(new THREE.TorusGeometry(0.175, 0.018, 6, 24), glow(CYAN, 2));
    ring.rotation.x = Math.PI / 2;
    ring.position.y = -0.4 - i * 0.08;
    g.add(ring);
  }
  const ai = textPlane('AI', { height: 0.42, color: '#fff7d6', glow: AMBER, weight: 800, spacing: 0.02 });
  ai.position.set(0, 0.18, 0.44);
  g.add(ai);
  // Rays of light around the bulb
  const rays = [];
  for (let i = 0; i < 7; i++) {
    const a = Math.PI * (0.1 + (0.8 * i) / 6);
    const c = Math.cos(a), s = Math.sin(a);
    const ray = lines([c * 0.55, 0.18 + s * 0.55, 0, c * 0.72, 0.18 + s * 0.72, 0], AMBER, 2.5, 2.2);
    g.add(ray);
    rays.push(ray);
  }
  return {
    group: g,
    update(t) {
      const k = 0.5 + 0.5 * Math.sin(t * 2.2);
      glass.material.opacity = 0.15 + 0.2 * k;
      rays.forEach((r) => { r.scale.setScalar(0.92 + 0.12 * k); });
    },
  };
}

/* ---------- AI Automation: friendly robot head ---------- */
function aiAutomation(solid) {
  const g = new THREE.Group();
  const head = new THREE.Mesh(new RoundedBoxGeometry(0.95, 0.72, 0.6, 4, 0.14), solid);
  g.add(head);
  const visor = new THREE.Mesh(new THREE.PlaneGeometry(0.74, 0.3), glow('#0b1660', 1, 0.95));
  visor.position.set(0, 0.06, 0.305);
  g.add(visor);
  const eyes = [-0.18, 0.18].map((x) => {
    const e = new THREE.Mesh(new THREE.CircleGeometry(0.075, 20), glow(CYAN, 2.8));
    e.position.set(x, 0.06, 0.31);
    g.add(e);
    return e;
  });
  for (let i = 0; i < 4; i++) {
    const tooth = new THREE.Mesh(new THREE.PlaneGeometry(0.07, 0.05), glow(BLUE, 2));
    tooth.position.set(-0.15 + i * 0.1, -0.2, 0.305);
    g.add(tooth);
  }
  for (const x of [-0.5, 0.5]) {
    const ear = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.08, 20), solid);
    ear.rotation.z = Math.PI / 2;
    ear.position.x = x;
    g.add(ear);
  }
  const stalk = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 0.22, 8), solid);
  stalk.position.y = 0.47;
  g.add(stalk);
  const bulb = new THREE.Mesh(new THREE.SphereGeometry(0.07, 16, 10), glow(RED, 2.6));
  bulb.position.y = 0.6;
  g.add(bulb);
  return {
    group: g,
    update(t) {
      const blink = (t % 3.2) < 0.14 ? 0.1 : 1; // blink every few seconds
      eyes.forEach((e) => { e.scale.y = blink; });
      bulb.visible = Math.sin(t * 4) > -0.3;
    },
  };
}

/* ---------- Marketing Automation: funnel turning many leads into customers ---------- */
function marketingAutomation(solid) {
  const g = new THREE.Group();
  const horn = solid.clone();
  horn.side = THREE.DoubleSide;
  const cone = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.12, 0.72, 32, 1, true), horn);
  cone.position.y = 0.18;
  g.add(cone);
  const spout = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.3, 20, 1, true), horn);
  spout.position.y = -0.33;
  g.add(spout);
  const rim = new THREE.Mesh(new THREE.TorusGeometry(0.62, 0.025, 8, 48), glow(CYAN, 2.2));
  rim.rotation.x = Math.PI / 2;
  rim.position.y = 0.54;
  g.add(rim);
  const colors = [PINK, AMBER, CYAN, BLUE, PINK, AMBER, CYAN, BLUE, '#a855f7', GREEN];
  const dots = colors.map((c, i) => {
    const m = new THREE.Mesh(new THREE.SphereGeometry(0.045, 12, 8), glow(c, 2.4));
    g.add(m);
    return { m, a: (i / colors.length) * Math.PI * 2, off: i / colors.length };
  });
  return {
    group: g,
    // Leads drop in at the top, spiral down through the funnel and leave the spout as customers (green)
    update(t) {
      for (const d of dots) {
        const u = (t * 0.35 + d.off) % 1;
        const y = 0.85 - u * 1.55;
        const r = THREE.MathUtils.clamp((y + 0.18) * 0.68, 0, 0.5) * (y > 0.54 ? 0.9 : 1);
        const a = d.a + u * 4;
        d.m.position.set(Math.cos(a) * r, y, Math.sin(a) * r * 0.5 + 0.1);
        if (y < -0.3) d.m.material.color.set(GREEN).multiplyScalar(2.6);
        else if (u < 0.05) d.m.material.color.set(colors[dots.indexOf(d)]).multiplyScalar(2.4);
      }
    },
  };
}

/* ---------- Web Apps: wireframe globe with an orbit ---------- */
function webApps(solid) {
  const g = new THREE.Group();
  const globe = new THREE.Group();
  const R = 0.55;
  const core = new THREE.Mesh(new THREE.SphereGeometry(R * 0.97, 32, 20), solid);
  globe.add(core);
  const pts = [];
  const seg = 48;
  for (const lat of [-0.9, -0.45, 0, 0.45, 0.9]) {
    const y = Math.sin(lat) * R, r = Math.cos(lat) * R;
    for (let i = 0; i < seg; i++) {
      const a0 = (i / seg) * Math.PI * 2, a1 = ((i + 1) / seg) * Math.PI * 2;
      pts.push(Math.cos(a0) * r, y, Math.sin(a0) * r, Math.cos(a1) * r, y, Math.sin(a1) * r);
    }
  }
  for (let m = 0; m < 6; m++) {
    const lon = (m / 6) * Math.PI;
    for (let i = 0; i < seg; i++) {
      const b0 = (i / seg) * Math.PI * 2, b1 = ((i + 1) / seg) * Math.PI * 2;
      const p = (b) => [Math.cos(b) * R * Math.cos(lon), Math.sin(b) * R, Math.cos(b) * R * Math.sin(lon)];
      pts.push(...p(b0), ...p(b1));
    }
  }
  globe.add(lines(pts, CYAN, 1.6, 1.8));
  g.add(globe);
  const orbit = new THREE.Group();
  orbit.rotation.set(1.2, 0, 0.35);
  const ring = new THREE.Mesh(new THREE.TorusGeometry(0.78, 0.014, 6, 80), glow(PINK, 2));
  orbit.add(ring);
  const sat = new THREE.Mesh(new THREE.SphereGeometry(0.06, 14, 10), glow(PINK, 3));
  orbit.add(sat);
  g.add(orbit);
  const www = textPlane('www', { height: 0.26, color: '#ffffff', glow: CYAN, weight: 800, spacing: 0.04 });
  www.position.set(0, -0.78, 0.2);
  g.add(www);
  return {
    group: g,
    update(t) {
      globe.rotation.y = t * 0.5;
      sat.position.set(Math.cos(t * 1.4) * 0.78, Math.sin(t * 1.4) * 0.78, 0);
    },
  };
}

/* ---------- E-commerce: shopping cart with a parcel ---------- */
function ecommerce(solid) {
  const g = new THREE.Group();
  // Basket outline (trapezoid), its grid, handle and chassis
  const basket = [[-0.5, 0.25], [0.6, 0.25], [0.48, -0.22], [-0.4, -0.22]];
  const pts = loop(basket);
  for (let i = 1; i < 4; i++) {
    const k = i / 4;
    pts.push(-0.5 + 1.1 * k, 0.25, 0, -0.4 + 0.88 * k, -0.22, 0); // vertical bars
  }
  pts.push(-0.45, 0.02, 0, 0.54, 0.02, 0);                     // middle rail
  pts.push(-0.5, 0.25, 0, -0.62, 0.48, 0, -0.62, 0.48, 0, -0.8, 0.48, 0); // handle
  pts.push(-0.4, -0.22, 0, -0.36, -0.36, 0, -0.36, -0.36, 0, 0.5, -0.36, 0); // chassis
  g.add(lines(pts, CYAN, 2.5, 2.2));
  const fill = new THREE.Mesh(new THREE.ShapeGeometry(new THREE.Shape(basket.map(([x, y]) => new THREE.Vector2(x, y)))), glow(BLUE, 0.9, 0.35));
  fill.position.z = -0.01;
  g.add(fill);
  const wheels = [-0.28, 0.4].map((x) => {
    const w = new THREE.Mesh(new THREE.TorusGeometry(0.08, 0.03, 8, 20), glow(CYAN, 2.2));
    w.position.set(x, -0.46, 0);
    g.add(w);
    return w;
  });
  // Parcel dropping into the basket
  const box = new THREE.Mesh(new RoundedBoxGeometry(0.36, 0.3, 0.3, 2, 0.03), solid);
  g.add(box);
  const tape = new THREE.Mesh(new THREE.PlaneGeometry(0.06, 0.3), glow(AMBER, 2));
  tape.position.z = 0.152;
  box.add(tape);
  return {
    group: g,
    update(t) {
      const u = (t * 0.5) % 1;
      const drop = u < 0.35 ? THREE.MathUtils.smoothstep(u, 0, 0.35) : 1;
      box.position.set(0.08, 0.75 - drop * 0.6, 0.05);
      box.rotation.z = (1 - drop) * 0.5;
      wheels.forEach((w) => { w.rotation.z = -t * 2; });
    },
  };
}

/* ---------- Custom Software: { ⚙ } code braces around a turning gear ---------- */
function customSoftware() {
  const g = new THREE.Group();
  const open = textPlane('{', { height: 1.6, color: '#ffffff', glow: BLUE, weight: 800, spacing: 0 });
  open.position.set(-0.55, 0.02, 0);
  const close = textPlane('}', { height: 1.6, color: '#ffffff', glow: BLUE, weight: 800, spacing: 0 });
  close.position.set(0.55, 0.02, 0);
  g.add(open, close);
  const geo = gearGeometry(0.34, 10, 0.1);
  const gear = new THREE.Mesh(geo, glow(BLUE, 0.9, 0.6));
  gear.add(fatSegments(new THREE.EdgesGeometry(geo, 30), lineMaterial({ color: new THREE.Color(CYAN).multiplyScalar(2.4), width: 2, toneMapped: false })));
  const hub = new THREE.Mesh(new THREE.RingGeometry(0.09, 0.13, 24), glow(CYAN, 2.4));
  hub.position.z = 0.06;
  gear.add(hub);
  g.add(gear);
  return { group: g, update(t) { gear.rotation.z = -t * 0.8; } };
}

/* ---------- Phones (iOS and Android) ---------- */
function phoneBody(solid, w, h, radius) {
  const g = new THREE.Group();
  g.add(new THREE.Mesh(new RoundedBoxGeometry(w, h, 0.08, 4, radius), solid));
  const screen = new THREE.Mesh(new THREE.PlaneGeometry(w - 0.09, h - 0.12), glow('#101e78', 1.2, 0.92));
  screen.position.z = 0.045;
  g.add(screen);
  return g;
}

function iosApps(solid) {
  const g = phoneBody(solid, 0.72, 1.4, 0.12);
  const island = new THREE.Mesh(new RoundedBoxGeometry(0.2, 0.055, 0.01, 2, 0.026), glow('#000000', 1));
  island.position.set(0, 0.6, 0.05);
  g.add(island);
  const label = textPlane('iOS', { height: 0.36, color: '#ffffff', glow: BLUE, weight: 800, spacing: 0.02 });
  label.position.set(0, 0.2, 0.06);
  g.add(label);
  const colors = [BLUE, CYAN, PINK, GREEN];
  const dock = new THREE.Mesh(new RoundedBoxGeometry(0.56, 0.16, 0.01, 2, 0.05), glow('#2a3fb8', 1, 0.8));
  dock.position.set(0, -0.5, 0.05);
  g.add(dock);
  const apps = colors.map((c, i) => {
    const a = new THREE.Mesh(new RoundedBoxGeometry(0.1, 0.1, 0.01, 2, 0.025), glow(c, 2));
    a.position.set(-0.19 + i * 0.127, -0.5, 0.058);
    g.add(a);
    return a;
  });
  for (let i = 0; i < 6; i++) {
    const a = new THREE.Mesh(new RoundedBoxGeometry(0.1, 0.1, 0.01, 2, 0.025), glow([AMBER, CYAN, PINK, GREEN, BLUE, RED][i], 1.6));
    a.position.set(-0.19 + (i % 4) * 0.127, -0.08 - Math.floor(i / 4) * 0.16, 0.055);
    if (i >= 4) a.position.x += 0;
    g.add(a);
  }
  return {
    group: g,
    update(t) {
      const k = Math.floor(t * 1.2) % apps.length;
      apps.forEach((a, i) => a.scale.setScalar(i === k ? 1.25 : 1));
    },
  };
}

function androidApps(solid) {
  const g = phoneBody(solid, 0.72, 1.4, 0.05);
  const cam = new THREE.Mesh(new THREE.CircleGeometry(0.03, 14), glow('#000000', 1));
  cam.position.set(0, 0.6, 0.05);
  g.add(cam);
  // Android-style robot: dome head with antennae and eyes, body and arms
  const bot = new THREE.Group();
  const green = glow('#3ddc84', 1.8);
  const head = new THREE.Mesh(new THREE.SphereGeometry(0.2, 28, 14, 0, Math.PI * 2, 0, Math.PI / 2), green);
  head.position.y = 0.1;
  bot.add(head);
  for (const s of [-1, 1]) {
    const eye = new THREE.Mesh(new THREE.CircleGeometry(0.026, 12), glow('#ffffff', 1.6));
    eye.position.set(s * 0.08, 0.19, 0.17);
    bot.add(eye);
    const ant = new THREE.Mesh(new THREE.CylinderGeometry(0.012, 0.012, 0.12, 6), green);
    ant.position.set(s * 0.1, 0.34, 0);
    ant.rotation.z = -s * 0.5;
    bot.add(ant);
    const arm = new THREE.Mesh(new RoundedBoxGeometry(0.07, 0.24, 0.07, 2, 0.03), green);
    arm.position.set(s * 0.27, -0.06, 0);
    bot.add(arm);
    const leg = new THREE.Mesh(new RoundedBoxGeometry(0.08, 0.14, 0.08, 2, 0.035), green);
    leg.position.set(s * 0.09, -0.27, 0);
    bot.add(leg);
  }
  const body = new THREE.Mesh(new RoundedBoxGeometry(0.4, 0.3, 0.2, 2, 0.05), green);
  body.position.y = -0.07;
  bot.add(body);
  bot.position.set(0, 0.05, 0.12);
  g.add(bot);
  const nav = new THREE.Mesh(new THREE.PlaneGeometry(0.22, 0.025), glow('#ffffff', 1.3));
  nav.position.set(0, -0.6, 0.05);
  g.add(nav);
  return {
    group: g,
    update(t) { bot.position.y = 0.05 + Math.abs(Math.sin(t * 2.4)) * 0.06; head.rotation.z = Math.sin(t * 1.2) * 0.12; },
  };
}

/* ---------- React Native: atom ---------- */
function reactNative() {
  const g = new THREE.Group();
  const nucleus = new THREE.Mesh(new THREE.SphereGeometry(0.12, 20, 14), glow(CYAN, 2.6));
  g.add(nucleus);
  const RX = 0.7, RY = 0.26;
  const orbits = [0, Math.PI / 3, (2 * Math.PI) / 3].map((rot, i) => {
    const pts = [];
    const n = 72;
    for (let k = 0; k < n; k++) {
      const a0 = (k / n) * Math.PI * 2, a1 = ((k + 1) / n) * Math.PI * 2;
      pts.push(Math.cos(a0) * RX, Math.sin(a0) * RY, 0, Math.cos(a1) * RX, Math.sin(a1) * RY, 0);
    }
    const o = new THREE.Group();
    o.rotation.z = rot;
    o.add(lines(pts, CYAN, 2.5, 2.2));
    const e = new THREE.Mesh(new THREE.SphereGeometry(0.05, 12, 8), glow('#ffffff', 2.4));
    o.add(e);
    g.add(o);
    return { e, phase: i * 2.1 };
  });
  return {
    group: g,
    update(t) {
      for (const o of orbits) {
        const a = t * 1.8 + o.phase;
        o.e.position.set(Math.cos(a) * RX, Math.sin(a) * RY, 0);
      }
      nucleus.scale.setScalar(1 + 0.12 * Math.sin(t * 3));
    },
  };
}

/* ---------- Cross-Platform: laptop, tablet and phone running the same app ---------- */
function crossPlatform(solid) {
  const g = new THREE.Group();
  const screens = [];
  const device = (w, h, x, y, z, r) => {
    const d = new THREE.Group();
    d.add(new THREE.Mesh(new RoundedBoxGeometry(w, h, 0.05, 3, r), solid));
    const s = new THREE.Mesh(new THREE.PlaneGeometry(w - 0.07, h - 0.07), glow('#101e78', 1.2, 0.92));
    s.position.z = 0.03;
    d.add(s);
    // Same mini app on every screen: header bar + content card
    const bar = new THREE.Mesh(new THREE.PlaneGeometry(w - 0.12, (h - 0.07) * 0.14), glow(BLUE, 1.8));
    bar.position.set(0, (h - 0.07) * 0.36, 0.035);
    d.add(bar);
    const card = new THREE.Mesh(new THREE.PlaneGeometry((w - 0.12) * 0.8, (h - 0.07) * 0.42), glow(CYAN, 1.4, 0.9));
    card.position.set(0, -(h - 0.07) * 0.08, 0.035);
    d.add(card);
    screens.push(card);
    d.position.set(x, y, z);
    g.add(d);
    return d;
  };
  device(0.9, 0.58, -0.32, 0.14, 0, 0.03);                 // laptop screen
  const deck = new THREE.Mesh(new RoundedBoxGeometry(1.0, 0.04, 0.34, 2, 0.015), solid);
  deck.position.set(-0.32, -0.17, 0.14);
  g.add(deck);
  device(0.46, 0.62, 0.42, -0.02, 0.14, 0.04);             // tablet
  device(0.24, 0.44, 0.74, -0.12, 0.3, 0.035);             // phone
  // Sync arc linking the devices
  const arcPts = [];
  for (let k = 0; k < 24; k++) {
    const a0 = Math.PI * (0.15 + (0.7 * k) / 24), a1 = Math.PI * (0.15 + (0.7 * (k + 1)) / 24);
    arcPts.push(Math.cos(a0) * 0.62 + 0.2, Math.sin(a0) * 0.3 + 0.38, 0.2, Math.cos(a1) * 0.62 + 0.2, Math.sin(a1) * 0.3 + 0.38, 0.2);
  }
  g.add(lines(arcPts, PINK, 2, 2.2));
  return {
    group: g,
    // The update ripples across the devices one after another
    update(t) {
      const active = Math.floor(t * 1.5) % screens.length;
      screens.forEach((s, i) => { s.material.opacity = i === active ? 1 : 0.55; });
    },
  };
}

const BUILDERS = {
  aiConsulting, aiAutomation, marketingAutomation, webApps, ecommerce,
  customSoftware, iosApps, androidApps, reactNative, crossPlatform,
};

/** Build the icon for one service; `kind` is the key in BUILDERS. */
export function serviceIcon(kind, solid) {
  const icon = BUILDERS[kind](solid);
  const hit = new THREE.Mesh(new THREE.BoxGeometry(1.7, 1.6, 0.5), new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false }));
  icon.group.add(hit);
  icon.hit = hit;
  return icon;
}

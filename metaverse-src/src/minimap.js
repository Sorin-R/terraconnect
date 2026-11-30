import { AREAS } from './content.js';

/**
 * Navigator (not to scale): the hub at the bottom and the seven rooms as evenly spaced points on an
 * arc, in the same left-to-right order as the portals. Labels sit outside the arc so nothing overlaps.
 * Your marker sits in the hub, slides along a spoke while you walk to a room, and rests on its point
 * inside the room. Click/tap a point (or the hub) to travel there.
 */
export class Minimap {
  constructor(canvas, world, onTravel) {
    this.canvas = canvas;
    this.world = world;
    this.ctx = canvas.getContext('2d');
    this.onTravel = onTravel;
    this.acc = 1;
    this.hover = null;
    // Room order and direction from the portals' real angles around the hub
    this.rooms = world.portals
      .map((p) => ({ key: p.area, deg: (Math.atan2(p.pos.x, -p.pos.z) * 180) / Math.PI }))
      .sort((a, b) => a.deg - b.deg);
    this.resize();
    addEventListener('resize', () => this.resize());
    canvas.addEventListener('click', (e) => {
      const hit = this.hitTest(e);
      if (hit) onTravel(hit);
    });
    canvas.addEventListener('pointermove', (e) => { this.hover = this.hitTest(e); canvas.style.cursor = this.hover ? 'pointer' : 'default'; this.acc = 1; });
    canvas.addEventListener('pointerleave', () => { this.hover = null; this.acc = 1; });
  }

  resize() {
    const w = this.canvas.clientWidth || 260;
    const h = this.canvas.clientHeight || 150;
    const dpr = Math.min(devicePixelRatio, 2);
    this.canvas.width = Math.round(w * dpr);
    this.canvas.height = Math.round(h * dpr);
    this.w = w;
    this.h = h;
    this.big = w > 200;
    this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    // Fan geometry: hub near the bottom centre; arc radius leaves room for labels around it
    this.hub = { x: w / 2, y: h - (this.big ? 22 : 16) };
    this.hubR = this.big ? 13 : 10;
    // Leave room either side for the longest side label ("SOLUTIONS") so it never clips
    this.ctx.font = `800 ${this.big ? 11 : 9}px Inter, "Segoe UI", sans-serif`;
    const labelW = Math.max(...this.rooms.map((r) => this.ctx.measureText((r.key === 'process' ? 'Process' : r.key === 'about' ? 'About' : AREAS[r.key].label).toUpperCase()).width));
    this.R = Math.min(w / 2 - labelW - (this.big ? 22 : 16), this.hub.y - (this.big ? 26 : 20));
    for (const r of this.rooms) {
      const a = ((r.deg - 90) * Math.PI) / 180; // 0° = straight up
      r.ux = Math.cos(a);
      r.uy = Math.sin(a);
      r.x = this.hub.x + r.ux * this.R;
      r.y = this.hub.y + r.uy * this.R;
    }
    this.acc = 1;
  }

  hitTest(e) {
    const b = this.canvas.getBoundingClientRect();
    const x = e.clientX - b.left, y = e.clientY - b.top;
    if (Math.hypot(x - this.hub.x, y - this.hub.y) < this.hubR + 6) return 'hub';
    let best = null, bestD = this.big ? 20 : 16;
    for (const r of this.rooms) {
      const d = Math.hypot(x - r.x, y - r.y);
      if (d < bestD) { bestD = d; best = r.key; }
    }
    return best;
  }

  /** How far along the way to room `k` the visitor is: 0 at the portal, 1 inside the room. */
  progress(k, state) {
    const a = this.world.areas[k];
    if (Math.hypot(state.pos.x - a.x, state.pos.z - a.z) <= a.r) return 1;
    const [, portal, entry] = a.path;
    const vx = entry.x - portal.x, vz = entry.z - portal.z;
    const t = ((state.pos.x - portal.x) * vx + (state.pos.z - portal.z) * vz) / (vx * vx + vz * vz);
    return Math.min(1, Math.max(0, t));
  }

  /** Redraw at ~15 fps. */
  update(dt, state) {
    this.acc += dt;
    if (this.acc < 1 / 15) return;
    this.acc = 0;
    const { ctx, w, h, hub, hubR, R, big, world } = this;
    const zone = world.zone;
    ctx.clearRect(0, 0, w, h);

    // Faint guide arc
    ctx.beginPath();
    const a0 = ((this.rooms[0].deg - 90) * Math.PI) / 180, a1 = ((this.rooms[this.rooms.length - 1].deg - 90) * Math.PI) / 180;
    ctx.arc(hub.x, hub.y, R, a0 - 0.12, a1 + 0.12);
    ctx.strokeStyle = 'rgba(103, 232, 249, 0.15)';
    ctx.lineWidth = 1;
    ctx.setLineDash([2, 4]);
    ctx.stroke();
    ctx.setLineDash([]);

    // Spokes
    ctx.lineCap = 'round';
    for (const r of this.rooms) {
      const on = zone === r.key;
      ctx.beginPath();
      ctx.moveTo(hub.x + r.ux * hubR, hub.y + r.uy * hubR);
      ctx.lineTo(r.x, r.y);
      ctx.strokeStyle = on ? 'rgba(103, 232, 249, 0.95)' : r.key === this.hover ? 'rgba(165, 180, 252, 0.8)' : 'rgba(70, 87, 237, 0.55)';
      ctx.lineWidth = on ? 3 : 2;
      ctx.stroke();
    }

    // Room points + labels
    const font = big ? 11 : 9;
    ctx.font = `800 ${font}px Inter, "Segoe UI", sans-serif`;
    ctx.textBaseline = 'middle';
    ctx.lineJoin = 'round';
    const SHORT = { process: 'Process', about: 'About' };
    for (const r of this.rooms) {
      const on = zone === r.key;
      const hov = this.hover === r.key;
      const pr = big ? 7 : 5.5;
      ctx.beginPath();
      ctx.arc(r.x, r.y, on || hov ? pr + 1.5 : pr, 0, Math.PI * 2);
      ctx.fillStyle = on ? '#67e8f9' : hov ? '#a5b4fc' : '#1e2a78';
      ctx.fill();
      ctx.strokeStyle = on ? '#ffffff' : '#06b6d4';
      ctx.lineWidth = 1.5;
      ctx.stroke();
      // Label outside the arc, aligned away from the centre
      const lx = r.x + r.ux * (pr + 6), ly = r.y + r.uy * (pr + 7);
      ctx.textAlign = r.ux < -0.25 ? 'right' : r.ux > 0.25 ? 'left' : 'center';
      const text = (SHORT[r.key] ?? AREAS[r.key].label).toUpperCase();
      ctx.lineWidth = 3;
      ctx.strokeStyle = 'rgba(2, 6, 23, 0.95)';
      ctx.strokeText(text, lx, ly);
      ctx.fillStyle = on ? '#a5f3fc' : '#ffffff';
      ctx.fillText(text, lx, ly);
    }

    // Hub
    ctx.beginPath();
    ctx.arc(hub.x, hub.y, hubR, 0, Math.PI * 2);
    ctx.fillStyle = zone === 'hub' ? '#4657ed' : this.hover === 'hub' ? '#3b4bc8' : '#1e2a78';
    ctx.fill();
    ctx.strokeStyle = zone === 'hub' ? '#ffffff' : '#06b6d4';
    ctx.lineWidth = 1.5;
    ctx.stroke();

    // You
    let mx = hub.x, my = hub.y;
    if (zone !== 'hub') {
      const r = this.rooms.find((x) => x.key === zone);
      if (r) {
        const t = this.progress(zone, state);
        const d = hubR + (R - hubR) * t;
        mx = hub.x + r.ux * d;
        my = hub.y + r.uy * d;
      }
    }
    const col = state.color || '#67e8f9';
    ctx.save();
    ctx.translate(mx, my);
    if (zone === 'hub') {
      // In the hub, show which way you're facing
      ctx.rotate(-state.heading + Math.PI);
      const k = big ? 1.1 : 0.9;
      ctx.beginPath();
      ctx.moveTo(0, -7 * k); ctx.lineTo(5 * k, 5 * k); ctx.lineTo(0, 2.5 * k); ctx.lineTo(-5 * k, 5 * k); ctx.closePath();
    } else {
      ctx.beginPath();
      ctx.arc(0, 0, big ? 5 : 4, 0, Math.PI * 2);
    }
    ctx.fillStyle = col;
    ctx.shadowColor = col;
    ctx.shadowBlur = 10;
    ctx.fill();
    ctx.shadowBlur = 0;
    ctx.strokeStyle = '#ffffff';
    ctx.lineWidth = 1.2;
    ctx.stroke();
    ctx.restore();
  }
}

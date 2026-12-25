import * as THREE from 'three';
import { Text } from 'troika-three-text';
import inter700 from '@fontsource/inter/files/inter-latin-700-normal.woff?url';
import { HumanAvatar } from './humanAvatar.js';
import { textPlane, disposeLabel } from './textures.js';

/*
 * Multiplayer presence: other visitors walking around the hub, with name tags, emotes and chat.
 *
 * Talks to metaverse-server/server.js over a WebSocket. Movement is sent 10×/s (only when it
 * changes) and other players are drawn ~150 ms in the past, interpolating between the snapshots
 * either side of that moment, so they move smoothly despite network jitter.
 *
 * Only players in the same zone as you are drawn, and at most MAX_DRAWN of the nearest, so a busy
 * world stays smooth on phones. If the server can't be reached the hub simply stays single-player.
 */

const SEND_MS = 100;
const INTERP_DELAY = 150;   // ms behind real time that remote players are shown
const MAX_DRAWN = 16;       // nearest remote avatars drawn at once
const BUBBLE_MS = 7000;     // how long a chat bubble stays up
const NAME_Y = 2.2;         // name tag height in the avatar's own (unscaled) frame

/** Where the multiplayer server is. Build-time VITE_MP_URL wins; on a local/LAN host use port 8787. */
export function serverUrl() {
  const env = import.meta.env.VITE_MP_URL;
  if (env) return env;
  const h = location.hostname;
  const local = h === 'localhost' || h === '127.0.0.1' || /^(10|192\.168|172\.(1[6-9]|2\d|3[01]))\./.test(h) || h.endsWith('.local');
  return local ? `ws://${h}:8787` : null;
}

/** Chat bubble above an avatar: wraps to a few lines, fades out after BUBBLE_MS. */
export class Bubble {
  constructor(parent) {
    this.text = new Text();
    const t = this.text;
    t.font = inter700;
    t.fontSize = 0.17;
    t.maxWidth = 2.6;
    t.textAlign = 'center';
    t.anchorX = 'center';
    t.anchorY = 'bottom';
    t.lineHeight = 1.25;
    t.color = new THREE.Color('#ffffff');
    t.outlineWidth = '10%';
    t.outlineBlur = '40%';
    t.outlineColor = new THREE.Color('#0a1240');
    t.outlineOpacity = 0.9;
    t.userData.baseMaterial = new THREE.MeshBasicMaterial({ transparent: true, depthWrite: false, depthTest: false, toneMapped: false, side: THREE.DoubleSide });
    t.material = t.userData.baseMaterial;
    t.renderOrder = 11;
    t.position.y = NAME_Y + 0.22;
    t.visible = false;
    parent.add(t);
    this.until = 0;
  }

  say(text) {
    this.text.text = text;
    this.text.sync();
    this.until = performance.now() + BUBBLE_MS;
    this.text.visible = true;
  }

  /** Fade out near the end; face the camera (q = billboard rotation in the parent's frame). */
  update(now, q) {
    if (!this.text.visible) return;
    const left = this.until - now;
    if (left <= 0) { this.text.visible = false; return; }
    const a = Math.min(1, left / 600);
    this.text.fillOpacity = a;
    this.text.outlineOpacity = 0.9 * a;
    this.text.quaternion.copy(q);
  }

  dispose() { disposeLabel(this.text); }
}

class RemotePlayer {
  constructor(scene, info, scale) {
    this.id = info.id;
    this.avatar = new HumanAvatar(info.color, undefined, info.figure, info.skin);
    this.avatar.root.scale.setScalar(scale);
    this.avatar.root.visible = false;
    scene.add(this.avatar.root);
    this.snaps = [];       // [{t, x, z, y, h, s}]
    this.zone = 'hub';
    this.bubble = new Bubble(this.avatar.root);
    this.setProfile(info);
    if (info.st) this.push(info.st, performance.now());
  }

  setProfile({ name, color, figure, skin }) {
    this.name = name || 'Visitor';
    if (color && color !== this.avatar.color) this.avatar.setColor(color);
    if (figure) this.avatar.setFigure(figure);
    if (Number.isInteger(skin)) this.avatar.setSkin(skin);
    if (this.tag) disposeLabel(this.tag);
    this.tag = textPlane(this.name, { height: 0.26, weight: 700, spacing: 0.03, glow: color || '#4657ed', depthTest: false });
    this.tag.position.y = NAME_Y;
    this.tag.renderOrder = 10; // drawn last and on top of everything: walls and portals never cut it
    this.avatar.root.add(this.tag);
  }

  /** st = [id, x, z, y, heading, speed, zone] */
  push(st, now) {
    const [, x, z, y, h, s, zone] = st;
    const last = this.snaps[this.snaps.length - 1];
    // Teleported (portal travel / new room): don't slide across the world
    if (last && (zone !== this.zone || Math.hypot(x - last.x, z - last.z) > 12)) this.snaps.length = 0;
    this.zone = zone;
    this.snaps.push({ t: now, x, z, y, h, s });
    if (this.snaps.length > 30) this.snaps.shift();
  }

  /** Interpolated state at render time `rt`. */
  sample(rt) {
    const S = this.snaps;
    if (!S.length) return null;
    if (rt <= S[0].t) return S[0];
    for (let i = S.length - 1; i >= 0; i--) {
      if (S[i].t <= rt) {
        const a = S[i], b = S[i + 1];
        if (!b) return a; // no newer data yet: hold the last known pose
        const k = (rt - a.t) / (b.t - a.t || 1);
        let dh = b.h - a.h;
        dh = Math.atan2(Math.sin(dh), Math.cos(dh));
        return { x: a.x + (b.x - a.x) * k, z: a.z + (b.z - a.z) * k, y: a.y + (b.y - a.y) * k, h: a.h + dh * k, s: a.s + (b.s - a.s) * k };
      }
    }
    return S[0];
  }

  dispose() {
    disposeLabel(this.tag);
    this.bubble.dispose();
    this.avatar.dispose();
  }
}

export class Multiplayer {
  /**
   * @param {object} o
   * @param {THREE.Scene} o.scene
   * @param {number} o.scale        avatar scale (same as the local player)
   * @param {() => object} o.getProfile   { name, color }
   * @param {() => object} o.getState     { x, z, y, h, s, zone }
   * @param {(n:number, connected:boolean) => void} o.onCount
   * @param {(name:string, text:string, mine:boolean) => void} o.onChat
   */
  constructor({ scene, scale, getProfile, getState, onCount, onChat }) {
    Object.assign(this, { scene, scale, getProfile, getState, onCount, onChat });
    this.url = serverUrl();
    this.players = new Map();
    this.ws = null;
    this.connected = false;
    this.retry = 1000;
    this.lastSent = '';
    this.sendT = 0;
    this._q = new THREE.Quaternion();
  }

  get enabled() { return Boolean(this.url); }

  start() {
    if (!this.url || this.onVisibility) return;
    this.onVisibility = () => {
      // Hidden tab: leave so others don't see a frozen avatar; come back when visible again
      if (document.hidden) this.disconnect();
      else if (!this.ws) this.connect();
    };
    document.addEventListener('visibilitychange', this.onVisibility);
    this.onVisibility();
  }

  stop() {
    document.removeEventListener('visibilitychange', this.onVisibility);
    this.onVisibility = null;
    this.disconnect();
  }

  connect() {
    if (this.ws || document.hidden) return;
    clearTimeout(this.reconnectTimer);
    let ws;
    try { ws = new WebSocket(this.url); } catch { return; }
    this.ws = ws;
    ws.onopen = () => {
      if (this.ws !== ws) return;
      ws.send(JSON.stringify({ t: 'hello', ...this.getProfile(), ...this.getState() }));
    };
    ws.onmessage = (e) => {
      if (this.ws !== ws) return;
      try { this.handle(JSON.parse(e.data)); } catch { /* ignore bad message */ }
    };
    ws.onclose = () => {
      // A hidden tab may have already reconnected while the old socket was closing.
      if (this.ws !== ws) return;
      this.ws = null;
      this.connected = false;
      this.clearPlayers();
      this.onCount?.(0, false);
      if (document.hidden) return;
      // Back off and retry (server restart, network change)
      this.reconnectTimer = setTimeout(() => this.connect(), this.retry);
      this.retry = Math.min(this.retry * 2, 30000);
    };
    ws.onerror = () => {};
  }

  disconnect() {
    clearTimeout(this.reconnectTimer);
    const ws = this.ws;
    this.ws = null;
    ws?.close();
    this.connected = false;
    this.clearPlayers();
    this.onCount?.(0, false);
  }

  clearPlayers() {
    for (const r of this.players.values()) r.dispose();
    this.players.clear();
  }

  handle(m) {
    const now = performance.now();
    switch (m.t) {
      case 'welcome':
        if (this.connected || !Number.isInteger(m.id) || !Array.isArray(m.players)) return;
        this.retry = 1000;
        this.lastSent = '';
        this.connected = true;
        this.myId = m.id;
        for (const info of m.players) this.add(info);
        break;
      case 'join': this.add(m); break;
      case 'leave': {
        const r = this.players.get(m.id);
        if (r) { r.dispose(); this.players.delete(m.id); }
        break;
      }
      case 'st':
        for (const st of m.a) this.players.get(st[0])?.push(st, now);
        return; // count unchanged
      case 'profile': this.players.get(m.id)?.setProfile(m); return;
      case 'emote': this.players.get(m.id)?.avatar.playEmote(m.e); return;
      case 'chat': {
        if (m.id === this.myId) return; // our own was shown when sent
        const r = this.players.get(m.id);
        if (!r) return;
        r.bubble.say(m.text);
        this.onChat?.(r.name, m.text, false);
        return;
      }
      default: return;
    }
    this.onCount?.(this.players.size + 1, true);
  }

  add(info) {
    if (info.id === this.myId || this.players.has(info.id)) return;
    this.players.set(info.id, new RemotePlayer(this.scene, info, this.scale));
  }

  send(obj) { if (this.connected && this.ws?.readyState === 1) this.ws.send(JSON.stringify(obj)); }
  emote(e) { this.send({ t: 'emote', e }); }
  chat(text) { this.send({ t: 'chat', text }); }
  profile() { this.send({ t: 'profile', ...this.getProfile() }); }

  /**
   * Per frame: send our state (throttled), move/animate remote avatars, show only the nearest ones
   * in our zone.
   */
  update(dt, zone, camera, me) {
    const now = performance.now();
    if (this.connected && now - this.sendT >= SEND_MS) {
      this.sendT = now;
      const s = this.getState();
      const key = `${s.x.toFixed(2)},${s.z.toFixed(2)},${s.y.toFixed(2)},${s.h.toFixed(2)},${s.s.toFixed(1)},${s.zone}`;
      if (key !== this.lastSent) { this.lastSent = key; this.send({ t: 's', ...s }); }
    }
    if (!this.players.size) return;

    // Choose who to draw: same zone, nearest first
    const rt = now - INTERP_DELAY;
    const list = [];
    for (const r of this.players.values()) {
      r.cur = r.sample(rt);
      if (!r.cur || r.zone !== zone) { r.avatar.root.visible = false; continue; }
      r.dist = Math.hypot(r.cur.x - me.x, r.cur.z - me.z);
      list.push(r);
    }
    list.sort((a, b) => a.dist - b.dist);
    for (let i = 0; i < list.length; i++) {
      const r = list[i];
      const show = i < MAX_DRAWN;
      r.avatar.root.visible = show;
      if (!show) continue;
      const root = r.avatar.root;
      root.position.set(r.cur.x, r.cur.y, r.cur.z);
      root.rotation.y = r.cur.h;
      r.avatar.update(dt, r.cur.y > 0.05 ? 0 : r.cur.s, 0, Math.min(1, r.cur.y / 0.25));
      // Billboard the name tag and bubble towards the camera
      this._q.copy(root.quaternion).invert().multiply(camera.quaternion);
      r.tag.quaternion.copy(this._q);
      r.bubble.update(now, this._q);
    }
  }
}

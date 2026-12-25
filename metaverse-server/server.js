/*
 * Terra Connect 3D: multiplayer presence server.
 *
 * Small WebSocket relay: visitors send their position ~10×/s; the server batches everyone's latest
 * state and sends it out 10×/s to the others in the same world instance. Also relays emotes, short
 * chat messages and name/colour changes. Nothing is stored: when the process restarts, it's empty.
 *
 * Instances: each copy of the world holds at most MAX_PER_INSTANCE visitors; when one is full a new
 * one opens, so traffic per instance stays small however many people visit.
 *
 * Run:   npm install && npm start            (PORT defaults to 8787)
 * Env:   PORT, ALLOWED_ORIGINS (comma-separated; defaults to the site and local development),
 *        MAX_PER_INSTANCE (default 40)
 * Behind a TLS proxy (Caddy / nginx / a host's HTTPS) the site connects with wss://.
 */
import { WebSocketServer } from 'ws';
import http from 'node:http';
import { fileURLToPath } from 'node:url';

const PORT = Number(process.env.PORT) || 8787;
const capacity = Number(process.env.MAX_PER_INSTANCE);
const MAX_PER_INSTANCE = Number.isSafeInteger(capacity) && capacity > 0 ? capacity : 40;
const ALLOWED = (process.env.ALLOWED_ORIGINS || '').split(',').map((s) => s.trim()).filter(Boolean);
const TICK_MS = 100;            // state broadcast rate (10/s)
const MAX_MSG = 1024;           // enough for 140 Unicode chat characters plus the JSON envelope
const MAX_BUFFERED = 256 * 1024;
const CHAT_MAX = 140;           // characters per chat message
const CHAT_GAP_MS = 1200;       // min time between chat messages from one visitor
const MAX_MSGS_PER_SEC = 30;    // anything above this is dropped (and repeated abuse disconnects)
const ZONES = new Set(['hub', 'services', 'solutions', 'portfolio', 'process', 'about', 'contact', 'legal']);
const COLORS = new Set(['#2f6bff', '#06b6d4', '#22c55e', '#facc15', '#f97316', '#ef4444', '#ec4899', '#a855f7', '#ffffff']);
const EMOTES = new Set(['wave', 'dance', 'salute', 'clap', 'spin', 'backflip']);
const FIGURES = new Set(['m', 'f']); // man, woman
const cleanSkin = (v, prev = 0) => (Number.isInteger(v) && v >= 0 && v <= 5 ? v : prev); // skin tone index

const cleanName = (s) => typeof s === 'string'
  ? [...s.replace(/[^\p{L}\p{N} .'_-]/gu, '').replace(/\s+/g, ' ').trim()].slice(0, 20).join('') : '';
// Chat: printable text only, no control characters; rendered as plain text by the client
const cleanChat = (s) => typeof s === 'string'
  ? [...s.replace(/\s+/g, ' ').replace(/\p{C}/gu, '').trim()].slice(0, CHAT_MAX).join('') : '';
const num = (v, lim) => (Number.isFinite(v) ? Math.max(-lim, Math.min(lim, v)) : 0);
const round = (v, d = 100) => Math.round(v * d) / d;

const instances = new Map();
let nextInstance = 1;
let nextId = 1;

function pickInstance() {
  for (const inst of instances.values()) if (inst.players.size < MAX_PER_INSTANCE) return inst;
  const inst = { id: nextInstance++, players: new Map() };
  instances.set(inst.id, inst);
  return inst;
}

function send(ws, msg) {
  if (ws.readyState !== ws.OPEN) return;
  if (ws.bufferedAmount > MAX_BUFFERED) return ws.terminate();
  ws.send(typeof msg === 'string' ? msg : JSON.stringify(msg));
}
function broadcast(inst, msg, exceptId = null) {
  const data = JSON.stringify(msg);
  for (const p of inst.players.values()) if (p.id !== exceptId) send(p.ws, data);
}
const profile = (p) => ({ id: p.id, name: p.name, color: p.color, figure: p.figure, skin: p.skin });
const stateOf = (p) => [p.id, p.x, p.z, p.y, p.h, p.s, p.zone];

export const server = http.createServer((req, res) => {
  // Plain health check for hosting platforms
  const online = [...instances.values()].reduce((n, i) => n + i.players.size, 0);
  res.writeHead(200, { 'content-type': 'application/json' });
  res.end(JSON.stringify({ ok: true, online, instances: instances.size }));
});

export function allowedOrigin(origin) {
  if (!origin || origin === 'null') return false;
  if (ALLOWED.length) return ALLOWED.includes(origin);
  if (origin === 'https://terraconnect.co.uk' || origin === 'https://www.terraconnect.co.uk') return true;
  if (process.env.NODE_ENV === 'production') return false;
  return /^https?:\/\/(?:localhost|127\.0\.0\.1|\[::1\]|(?:10\.\d+|192\.168|172\.(?:1[6-9]|2\d|3[01]))\.\d+\.\d+|[\w.-]+\.local)(?::\d+)?$/.test(origin);
}

const wss = new WebSocketServer({
  server,
  maxPayload: MAX_MSG,
  verifyClient: ({ origin }) => allowedOrigin(origin),
});

wss.on('connection', (ws) => {
  // Claim a slot only when the player joins. Other handshakes may finish first.
  let inst;
  const helloTimer = setTimeout(() => ws.terminate(), 10000);
  const p = {
    id: nextId++, ws, joined: false,
    name: '', color: '#2f6bff', figure: 'm', skin: 0,
    x: 0, z: 24, y: 0, h: Math.PI, s: 0, zone: 'hub',
    lastChat: 0, rate: 0, rateStart: performance.now(), strikes: 0, alive: true,
  };

  ws.player = p;
  ws.on('pong', () => { p.alive = true; });

  ws.on('message', (raw, binary) => {
    if (ws.readyState !== ws.OPEN) return;
    if (binary) return ws.close(1003, 'text messages only');
    const now = performance.now();
    if (now - p.rateStart >= 1000) {
      p.rateStart = now;
      p.rate = 0;
      p.strikes = Math.max(0, p.strikes - 1);
    }
    if (++p.rate > MAX_MSGS_PER_SEC) {
      if (++p.strikes > 50) ws.close(1008, 'too many messages');
      return;
    }
    let m;
    try { m = JSON.parse(raw); } catch { return; }
    if (!m || typeof m !== 'object' || Array.isArray(m)) return;

    switch (m.t) {
      case 'hello': {
        if (p.joined) return;
        clearTimeout(helloTimer);
        inst = pickInstance();
        p.joined = true;
        p.name = cleanName(m.name);
        if (COLORS.has(m.color)) p.color = m.color;
        if (FIGURES.has(m.figure)) p.figure = m.figure;
        p.skin = cleanSkin(m.skin, p.skin);
        applyState(p, m);
        inst.players.set(p.id, p);
        send(ws, {
          t: 'welcome', id: p.id, instance: inst.id,
          players: [...inst.players.values()].filter((o) => o.id !== p.id).map((o) => ({ ...profile(o), st: stateOf(o) })),
        });
        broadcast(inst, { t: 'join', ...profile(p), st: stateOf(p) }, p.id);
        break;
      }
      case 's': // movement state
        if (p.joined) applyState(p, m);
        break;
      case 'emote':
        if (p.joined && EMOTES.has(m.e)) broadcast(inst, { t: 'emote', id: p.id, e: m.e }, p.id);
        break;
      case 'chat': {
        if (!p.joined) return;
        const now = Date.now();
        if (now - p.lastChat < CHAT_GAP_MS) return;
        const text = cleanChat(m.text);
        if (!text) return;
        p.lastChat = now;
        broadcast(inst, { t: 'chat', id: p.id, text });
        break;
      }
      case 'profile': {
        if (!p.joined) return;
        if (typeof m.name === 'string') p.name = cleanName(m.name);
        if (COLORS.has(m.color)) p.color = m.color;
        if (FIGURES.has(m.figure)) p.figure = m.figure;
        p.skin = cleanSkin(m.skin, p.skin);
        broadcast(inst, { t: 'profile', ...profile(p) }, p.id);
        break;
      }
      default:
    }
  });

  ws.on('close', () => {
    clearTimeout(helloTimer);
    if (!inst?.players.delete(p.id)) return;
    broadcast(inst, { t: 'leave', id: p.id });
    if (!inst.players.size) instances.delete(inst.id);
  });
  ws.on('error', () => {});
});

function applyState(p, m) {
  p.x = round(num(m.x, 500));
  p.z = round(num(m.z, 500));
  p.y = round(num(m.y, 10));
  p.h = round(num(m.h, 100), 1000);
  p.s = round(num(m.s, 20), 10);
  if (ZONES.has(m.zone)) p.zone = m.zone;
  p.dirty = true;
}

// Batched state broadcast: one message per visitor per tick, only players who moved
const tick = setInterval(() => {
  for (const inst of instances.values()) {
    const moved = [];
    for (const p of inst.players.values()) {
      if (p.dirty) { moved.push(stateOf(p)); p.dirty = false; }
    }
    if (moved.length) broadcast(inst, { t: 'st', a: moved });
  }
}, TICK_MS).unref();

// Drop connections that stopped answering (closed laptop, lost signal)
const heartbeat = setInterval(() => {
  for (const ws of wss.clients) {
    const p = ws.player;
    if (!p.alive) { ws.terminate(); continue; }
    p.alive = false;
    ws.ping();
  }
}, 20000).unref();

server.once('close', () => {
  clearInterval(tick);
  clearInterval(heartbeat);
  wss.close();
});

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  server.listen(PORT, () => {
    console.log('Terra Connect multiplayer server on :' + PORT + ' (max ' + MAX_PER_INSTANCE + ' per instance)');
  });
}

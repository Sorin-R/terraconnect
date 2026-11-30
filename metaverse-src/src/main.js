import * as THREE from 'three';
import { EffectComposer } from 'three/addons/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/addons/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/addons/postprocessing/UnrealBloomPass.js';
import { OutputPass } from 'three/addons/postprocessing/OutputPass.js';
import { SMAAPass } from 'three/addons/postprocessing/SMAAPass.js';
import { buildWorld } from './world.js';
import { EMOTES } from './avatar.js';
import { HumanAvatar, SKIN_TONES } from './humanAvatar.js';
import { Input } from './input.js';
import { UI } from './ui.js';
import { AREAS } from './content.js';
import { textPlane } from './textures.js';
import { loadSettings, saveSettings, COLORS } from './settings.js';
import { Sound } from './audio.js';
import { Minimap } from './minimap.js';
import { setLineResolution } from './lines.js';
import { FloorReflection, REFLECT_LAYER } from './reflection.js';
import { Multiplayer, Bubble } from './multiplayer.js';

const $ = (id) => document.getElementById(id);
// Size of the 3D view, taken from the full-screen #app box rather than the window: opened from an
// iPhone home screen the window reports a shorter height, which left a black strip at the bottom
const appEl = document.getElementById('app');
const viewW = () => appEl.clientWidth || window.innerWidth;
const viewH = () => appEl.clientHeight || window.innerHeight;
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
const isTouch = matchMedia('(pointer: coarse)').matches;
const settings = loadSettings();
let entered = false; // true once the visitor has pressed Enter

/* ---------- Renderer (with graceful fallback) ---------- */
let renderer;
try {
  renderer = new THREE.WebGLRenderer({ antialias: !isTouch, powerPreference: 'high-performance' });
} catch {
  $('loader').hidden = true;
  $('nogl').hidden = false;
  throw new Error('WebGL unavailable');
}
renderer.setSize(viewW(), viewH(), false);
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 0.92;
$('app').appendChild(renderer.domElement);

const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(60, viewW() / viewH(), 0.1, 600);
// Portrait phones: widen the vertical FOV so the side portals stay in view.
const fitFov = () => { camera.fov = camera.aspect < 1 ? 84 : 60; camera.updateProjectionMatrix(); };
fitFov();

// The glow pipeline renders into its own buffer, which skips the canvas's anti-aliasing:
// give that buffer multisampling so edges and thin lines stay smooth instead of breaking up.
const composerTarget = new THREE.WebGLRenderTarget(viewW(), viewH(), {
  type: THREE.HalfFloatType,
  samples: 4, // adjusted per quality level in applyQuality()
});
const composer = new EffectComposer(renderer, composerTarget);
composer.addPass(new RenderPass(scene, camera));
// Glow kept soft: strength 0.45 and only the brightest parts (threshold 0.95) bloom
const BLOOM = 0.45;
const bloom = new UnrealBloomPass(new THREE.Vector2(viewW(), viewH()), BLOOM, 0.4, 0.95);
composer.addPass(bloom);
composer.addPass(new OutputPass());
// Final smoothing pass over the finished image: cleans up what multisampling can't reach
// (edges of text, painted lines in the wall pattern, the glow). Off on Low quality.
const smaa = new SMAAPass();
composer.addPass(smaa);

/* ---------- Loading ---------- */
const manager = new THREE.LoadingManager();
const bar = $('progress-bar');
const plabel = $('progress-label');
const enterBtn = $('enter-btn');
let loaded = false;
const ready = () => {
  if (loaded) return;
  loaded = true;
  bar.style.strokeDashoffset = '0';
  plabel.textContent = 'Ready — step inside';
  enterBtn.parentElement.classList.add('ready');
  enterBtn.disabled = false;
  enterBtn.focus();
};
manager.onProgress = (_url, done, total) => {
  const pct = Math.round((done / total) * 100);
  bar.style.strokeDashoffset = String(100 - pct);
  plabel.textContent = `Loading world… ${pct}%`;
};
manager.onLoad = ready;
setTimeout(ready, 12000); // never block entry on a slow image

/* ---------- World + avatar ---------- */
const world = buildWorld(scene, manager, { reducedMotion });
// Glass floor: one mirrored render shared by every floor (they all lie on y = 0)
const reflection = new FloorReflection(renderer, scene, camera, { hide: [world.floorMaterial], uniforms: world.reflectUniforms });
// The avatar needs the scene's lights in its reflection; nothing else is drawn there
scene.traverse((o) => { if (o.isLight) o.layers.enable(REFLECT_LAYER); });
// Rigged human from the supplied bundle (Idle/Walk/Run); the loader waits for it before 'Enter' is enabled
const avatar = new HumanAvatar(settings.color, manager, settings.figure, settings.skin);
// Player is scaled up to about half a portal's height (portals are ~6.1 m; avatar ~1.83 m × 1.7 ≈ 3.1 m)
const AVATAR_SCALE = 1.7;
avatar.root.scale.setScalar(AVATAR_SCALE);
scene.add(avatar.root);

const ui = new UI();
const input = new Input(renderer.domElement, $('joystick'), $('joystick-knob'));
const sound = new Sound();
sound.enabled = settings.sound;

const state = {
  pos: new THREE.Vector3(),
  vel: new THREE.Vector3(),
  y: 0,
  vy: 0,
  heading: Math.PI,
  camYaw: 0,
  camPitch: 0.32,
  // Far enough back on arrival that all seven portals fit in view (further on narrow portrait screens)
  camDist: 11, // replaced on arrival in the hub by arrivalCamDist()
  area: null,
  padLatched: null, // the stand the avatar is on whose window has already opened
  color: settings.color,
  speed: 0,
};

/* ---------- Quality ---------- */
// Auto starts high on desktop / medium on touch and steps down if the frame rate is too low.
// pr = render resolution in device pixels per CSS pixel. Phones have 2–3; drawing them at 1 looked blurry.
const PRESETS = {
  high: { pr: Math.min(devicePixelRatio, 2), bloom: true, samples: 4, smaa: true },
  medium: { pr: Math.min(devicePixelRatio, 1.5), bloom: true, samples: 2, smaa: true },
  balanced: { pr: Math.min(devicePixelRatio, 1.15), bloom: true, samples: 2, smaa: true }, // Auto's last step: keeps the glow
  low: { pr: Math.min(devicePixelRatio, 1), bloom: false, samples: 0, smaa: false },
};
// Auto starts sharp on every device and steps down only if the frame rate can't keep up
const AUTO_LADDER = ['high', 'medium', 'balanced'];
let quality = settings.quality === 'auto' ? 'high' : settings.quality;
const autoProbe = { frames: 0, time: 0, settle: 1.5 };

function applyQuality(level) {
  quality = level;
  const p = PRESETS[level];
  renderer.setPixelRatio(p.pr);
  composer.setPixelRatio(p.pr);
  composer.setSize(viewW(), viewH());
  bloom.enabled = p.bloom;
  smaa.enabled = p.smaa;
  // Edge smoothing (multisampling) costs the most on weak GPUs: 4× on High, 2× on Medium, off on Low
  const samples = p.samples;
  for (const rt of [composer.renderTarget1, composer.renderTarget2]) {
    if (rt.samples !== samples) { rt.samples = samples; rt.dispose(); }
  }
  world.setQuality(level);
  // Reflection resolution / strength per level (off on Low)
  const glass = { high: [0.5, 0.42], medium: [0.4, 0.38], balanced: [0.3, 0.34], low: [0, 0] }[level];
  reflection.setQuality(glass[0], glass[1], viewW(), viewH(), p.pr);
  const label = { high: 'High', medium: 'Medium', balanced: 'Medium (lighter)', low: 'Low' }[level];
  $('quality-note').textContent = settings.quality === 'auto' ? `Currently: ${label}` : '';
}
applyQuality(quality);

/** Called every frame while in Auto mode; steps quality down if we're under ~38 fps. */
function probeQuality(dt) {
  if (settings.quality !== 'auto' || document.hidden || !entered) return;
  if (autoProbe.settle > 0) { autoProbe.settle -= dt; return; }
  autoProbe.frames++;
  autoProbe.time += dt;
  if (autoProbe.time < 4) return;
  const fps = autoProbe.frames / autoProbe.time;
  autoProbe.frames = 0;
  autoProbe.time = 0;
  autoProbe.settle = 1.5;
  // Under ~10 fps the browser is almost certainly throttling a background tab, not struggling: ignore.
  // Auto never goes below Medium, because Low turns the glow off; visitors can still pick Low by hand.
  if (fps < 10) return;
  const step = AUTO_LADDER.indexOf(quality);
  if (fps < 40 && step >= 0 && step < AUTO_LADDER.length - 1) applyQuality(AUTO_LADDER[step + 1]);
}

/* ---------- Name tag ---------- */
let nameTag = null;
function setNameTag(name) {
  if (nameTag) { avatar.root.remove(nameTag); nameTag.dispose(); nameTag = null; }
  if (!name) return;
  nameTag = textPlane(name, { height: 0.26, weight: 700, spacing: 0.03 });
  nameTag.position.y = 2.2;
  nameTag.renderOrder = 10; // drawn last and on top of everything: walls and portals never cut it
  nameTag.material.depthTest = false;
  avatar.root.add(nameTag);
}
setNameTag(settings.name);
// Our own chat messages pop up above our avatar too
const myBubble = new Bubble(avatar.root);

/* ---------- Placement & areas ---------- */
const CAM_OFFSET = new THREE.Vector3(0, 1.55 * AVATAR_SCALE, 0); // camera aims at chest height
const camTarget = new THREE.Vector3();

function placeAt(areaKey, spot = null) {
  const key = areaKey in world.areas ? areaKey : 'hub';
  const a = world.areas[key];
  const p = spot?.pos ?? new THREE.Vector3(a.spawn.x, 0, a.spawn.z);
  state.pos.set(p.x, 0, p.z);
  state.vel.set(0, 0, 0);
  state.y = state.vy = 0;
  // Arriving by link or travel onto an item's stand shouldn't pop its window: treat it as already shown
  state.padLatched = spot?.item ?? null;
  state.heading = spot?.yaw ?? a.spawn.yaw;
  state.camYaw = state.heading + Math.PI;
  avatar.root.position.copy(state.pos);
  avatar.root.rotation.y = state.heading;
  camTarget.copy(state.pos).add(CAM_OFFSET);
  world.syncZone(state.pos);
  enterArea(key, { keepHash: Boolean(spot) });
}

function enterArea(key, opts) {
  if (key === state.area) return;
  if (state.area && entered) sound.portal();
  state.area = key;
  ui.setArea(key, opts);
}

/**
 * Hash formats:
 *   #portfolio                       → room entrance
 *   #/services/ios-app-development/  → stand in front of that page's item (used by "Explore in 3D" on the 2D site)
 */
function resolveHash(hash) {
  const h = decodeURIComponent(hash.replace(/^#/, ''));
  if (!h) return { area: 'hub' };
  if (h in AREAS) return { area: h };
  if (h.startsWith('/')) return world.locate(h) ?? { area: 'hub' };
  return { area: 'hub' };
}
/**
 * Camera distance on arrival in the hub: just far enough back that the whole row of portals fits
 * the screen width (with a margin), never closer than 11 m. Narrow portrait phones hit the 26 m cap
 * and show most of the row.
 */
function arrivalCamDist() {
  const hub = world.areas.hub.spawn;
  const half = Math.atan(camera.aspect * Math.tan(THREE.MathUtils.degToRad(camera.fov) / 2)) * 0.85;
  let needZ = -Infinity;
  for (const p of world.portals) needZ = Math.max(needZ, p.pos.z + (Math.abs(p.pos.x) + 4.2) / Math.tan(half));
  return THREE.MathUtils.clamp((needZ - hub.z) / Math.cos(state.camPitch), 11, 26);
}
{
  const start = resolveHash(location.hash);
  placeAt(start.area, start.pos ? start : null);
  if (start.area === 'hub' && !start.pos) state.camDist = arrivalCamDist();
  // Portrait phones: start close behind the avatar, looking down a little more, so the floor fills
  // the whole screen (fitting every portal in made the bottom third empty space below the hub)
  if (camera.aspect < 1) { state.camDist = 11; state.camPitch = 0.42; }
}

/* ---------- Interaction ---------- */
let nearest = null;

function openItem(item) {
  input.enabled = false;
  input.keys.clear();
  closeSettings();
  sound.open();
  ui.open(item);
}
ui.onClose = () => { input.enabled = true; sound.close(); };
input.onInteract = () => { if (nearest && !ui.isOpen) openItem(nearest); };
$('prompt').addEventListener('click', () => nearest && openItem(nearest));
// "Get a quote" buttons inside any overlay open the quote form directly.
$('overlay').addEventListener('click', (e) => {
  if (!e.target.closest('[data-quote]')) return;
  e.preventDefault();
  const quote = world.interactables.find((i) => i.kind === 'quote');
  if (quote) ui.open(quote);
});

const raycaster = new THREE.Raycaster();
const ndc = new THREE.Vector2();
input.onTap = (x, y) => {
  ndc.set((x / viewW()) * 2 - 1, -(y / viewH()) * 2 + 1);
  raycaster.setFromCamera(ndc, camera);
  // Only what's visible in the current zone can be clicked (hidden rooms still exist in the scene).
  const zone = world.zone;
  const targets = [];
  for (const it of world.interactables) {
    if (it.area !== zone) continue;
    for (const h of it.hit) targets.push([h, () => openItem(it)]);
  }
  for (const p of world.portals) {
    if (zone !== 'hub' && p.area !== zone) continue;
    // From the hub a portal leads into its room; from inside, the same portal leads back to the hub.
    for (const h of p.hit) targets.push([h, () => travel(zone === 'hub' ? p.area : 'hub')]);
  }
  const hits = raycaster.intersectObjects(targets.map((t) => t[0]), false);
  if (hits.length) targets.find((t) => t[0] === hits[0].object)[1]();
};

function travel(area, spot = null) {
  if (ui.isOpen) ui.close();
  state.area = null; // force the area banner even when re-entering the same room
  placeAt(area, spot);
  sound.portal();
  if (!reducedMotion) bloom.strength = 1.6; // brief flash when travelling through a portal
}
// Deep links while already inside (e.g. a link in an overlay, or the browser's back button).
addEventListener('hashchange', () => {
  const target = resolveHash(location.hash);
  if (target.pos || target.area !== state.area) travel(target.area, target.pos ? target : null);
});
document.querySelectorAll('[data-goto]').forEach((b) => b.addEventListener('click', () => { travel(b.dataset.goto); b.blur(); }));

/* ---------- Jump & emotes ---------- */
function jump() {
  if (state.y > 0.001 || ui.isOpen) return;
  state.vy = 5.4;
  avatar.emote = null;
  sound.jump();
}
input.onJump = jump;
$('jump-btn').addEventListener('click', jump);

const EMOTE_KEYS = Object.keys(EMOTES);
function emote(name) {
  if (ui.isOpen || state.y > 0.001) return;
  avatar.playEmote(name);
  mp.emote(name);
  sound.emote();
}
input.onEmote = (n) => emote(EMOTE_KEYS[n - 1]);

/* ---------- Full screen ---------- */
// Hides the browser's address and tab bars. Android and iPad support this directly; iPhone Safari
// does not let pages go full screen, so there the button explains "Add to Home Screen"
// (opened from the home screen, the hub runs without any browser bars: see manifest.webmanifest).
const fsBtn = $('fs-btn');
const docEl = document.documentElement;
const canFullscreen = !!(docEl.requestFullscreen || docEl.webkitRequestFullscreen);
const isStandalone = matchMedia('(display-mode: fullscreen), (display-mode: standalone)').matches || navigator.standalone === true;
const fsElement = () => document.fullscreenElement || document.webkitFullscreenElement;
const isIOS = /iP(hone|od|ad)/.test(navigator.platform) || (navigator.userAgent.includes('Mac') && navigator.maxTouchPoints > 1);
fsBtn.hidden = isStandalone || !(canFullscreen || isIOS);
const syncFs = () => {
  const on = !!fsElement();
  fsBtn.setAttribute('aria-pressed', String(on));
  fsBtn.setAttribute('aria-label', on ? 'Exit full screen' : 'Full screen');
  fsBtn.title = on ? 'Exit full screen' : 'Full screen';
};
document.addEventListener('fullscreenchange', syncFs);
document.addEventListener('webkitfullscreenchange', syncFs);
fsBtn.addEventListener('click', async () => {
  if (fsElement()) {
    (document.exitFullscreen || document.webkitExitFullscreen).call(document);
    return;
  }
  if (canFullscreen) {
    try {
      await (docEl.requestFullscreen ? docEl.requestFullscreen({ navigationUI: 'hide' }) : docEl.webkitRequestFullscreen());
      screen.orientation?.lock?.('landscape').catch(() => {}); // phones: stay sideways while in full screen
      return;
    } catch { /* not allowed here: show the hint instead */ }
  }
  ui.toast(
    '<strong>Full screen on iPhone</strong><br>Tap <b>Share</b> then <b>Add to Home Screen</b>. ' +
      'Open <b>TC 3D</b> from your home screen and the hub fills the whole screen, with no address or tab bar.',
    10000
  );
});

/* ---------- Sound toggle ---------- */
function setSound(on) {
  settings.sound = on;
  saveSettings(settings);
  sound.setEnabled(on);
  const b = $('sound-btn');
  b.setAttribute('aria-pressed', String(on));
  b.setAttribute('aria-label', on ? 'Sound on' : 'Sound off');
}
$('sound-btn').addEventListener('click', () => { sound.start(); setSound(!settings.sound); });
input.onMute = () => { sound.start(); setSound(!settings.sound); };
setSound(settings.sound);

/* ---------- Settings panel ---------- */
const panel = $('settings');
const settingsBtn = $('settings-btn');
function openSettings() { panel.hidden = false; settingsBtn.setAttribute('aria-expanded', 'true'); $('set-name').focus(); }
function closeSettings() { panel.hidden = true; settingsBtn.setAttribute('aria-expanded', 'false'); }
settingsBtn.addEventListener('click', () => (panel.hidden ? openSettings() : closeSettings()));
$('settings-close').addEventListener('click', () => { closeSettings(); settingsBtn.focus(); });
addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) closeSettings(); });

let profileT = 0;
const nameInput = $('set-name');
nameInput.value = settings.name;
nameInput.addEventListener('input', () => {
  settings.name = nameInput.value.replace(/[^\p{L}\p{N} .'_-]/gu, '').slice(0, 20);
  saveSettings(settings);
  setNameTag(settings.name.trim());
  clearTimeout(profileT);
  profileT = setTimeout(() => mp.profile(), 600); // tell others once typing pauses
});
nameInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') { nameInput.blur(); closeSettings(); } });

// Man / woman figure
const figurePick = $('set-figure');
const markFigure = () => figurePick.querySelectorAll('button').forEach((x) => x.setAttribute('aria-checked', String(x.dataset.figure === settings.figure)));
figurePick.querySelectorAll('button').forEach((b) => b.addEventListener('click', () => {
  settings.figure = b.dataset.figure;
  saveSettings(settings);
  avatar.setFigure(settings.figure);
  markFigure();
  mp.profile();
  sound.near();
}));
markFigure();

// Skin tone swatches
const skinBox = $('set-skin');
SKIN_TONES.forEach((tone, i) => {
  const b = document.createElement('button');
  b.type = 'button';
  b.setAttribute('role', 'radio');
  b.setAttribute('aria-label', `Skin tone ${i + 1} of ${SKIN_TONES.length}`);
  // Swatch shows the tone as it looks on the fair base skin
  b.style.setProperty('--c', new THREE.Color('#f3d9c6').multiply(new THREE.Color(tone)).getStyle());
  b.addEventListener('click', () => {
    settings.skin = i;
    saveSettings(settings);
    avatar.setSkin(i);
    skinBox.querySelectorAll('button').forEach((x, j) => x.setAttribute('aria-checked', String(j === i)));
    mp.profile();
    sound.near();
  });
  b.setAttribute('aria-checked', String(i === settings.skin));
  skinBox.appendChild(b);
});

const swatches = $('set-colors');
for (const c of COLORS) {
  const b = document.createElement('button');
  b.type = 'button';
  b.setAttribute('role', 'radio');
  b.setAttribute('aria-label', `Colour ${c}`);
  b.style.setProperty('--c', c);
  b.addEventListener('click', () => {
    settings.color = state.color = c;
    saveSettings(settings);
    avatar.setColor(c);
    mp.profile();
    swatches.querySelectorAll('button').forEach((x) => x.setAttribute('aria-checked', String(x === b)));
    sound.near();
  });
  b.setAttribute('aria-checked', String(c === settings.color));
  swatches.appendChild(b);
}

const emoteBox = $('set-emotes');
for (const [name, def] of Object.entries(EMOTES)) {
  const b = document.createElement('button');
  b.type = 'button';
  b.innerHTML = `${def.label} <kbd>${def.key}</kbd>`;
  b.addEventListener('click', () => { emote(name); if (isTouch) closeSettings(); });
  emoteBox.appendChild(b);
}

const qualitySel = $('set-quality');
qualitySel.value = settings.quality;
qualitySel.addEventListener('change', () => {
  settings.quality = qualitySel.value;
  saveSettings(settings);
  autoProbe.frames = autoProbe.time = 0;
  autoProbe.settle = 1.5;
  applyQuality(settings.quality === 'auto' ? 'high' : settings.quality);
});

/* ---------- Minimap ---------- */
const minimap = new Minimap($('minimap'), world, (area) => {
  travel(area);
  if (isTouch) setMapOpen(false); // on phones the map is a pop-up: close it after choosing a room
});
// Phones: the map/room navigator is hidden until the map button opens it, so it doesn't cover the view
function setMapOpen(open) {
  document.body.classList.toggle('map-open', open);
  $('map-btn').setAttribute('aria-expanded', String(open));
  if (open) { minimap.resize(); closeSettings(); }
}
$('map-btn').addEventListener('click', () => setMapOpen(!document.body.classList.contains('map-open')));
// Tap the welcome message to dismiss it
$('toast').addEventListener('click', () => $('toast').classList.remove('show'));
$('minimap').hidden = true;

/* ---------- Multiplayer: other visitors, chat ---------- */
const mp = new Multiplayer({
  scene,
  scale: AVATAR_SCALE,
  getProfile: () => ({ name: settings.name.trim(), color: settings.color, figure: settings.figure, skin: settings.skin }),
  getState: () => ({ x: state.pos.x, z: state.pos.z, y: state.y, h: state.heading, s: state.speed, zone: world.zone }),
  onCount: (n, connected) => {
    const el = $('online');
    el.hidden = !connected;
    $('chat-btn').hidden = !connected;
    if (!connected) closeChat();
    // Number + label; phones hide the label to keep the top bar on one line
    const num = document.createElement('b');
    num.textContent = String(n);
    const label = document.createElement('span');
    label.className = 'online-label';
    label.textContent = ' online';
    el.replaceChildren(num, label);
    el.setAttribute('aria-label', n === 1 ? 'You are the only visitor here' : `${n} visitors online`);
  },
  onChat: (name, text, mine) => logChat(name, text, mine),
});

const chatForm = $('chat-form');
const chatInput = $('chat-input');
const chatLog = $('chat-log');
function logChat(name, text, mine) {
  const li = document.createElement('li');
  if (mine) li.className = 'mine';
  const b = document.createElement('b');
  b.textContent = `${name}: `;
  li.append(b, document.createTextNode(text)); // plain text only, never HTML
  chatLog.appendChild(li);
  while (chatLog.children.length > 6) chatLog.firstChild.remove();
  setTimeout(() => li.classList.add('old'), 20000);
}
function openChat() {
  if (!mp.connected || ui.isOpen) return;
  chatForm.hidden = false;
  input.keys.clear(); // stop walking while typing
  chatInput.focus();
}
function closeChat() {
  chatForm.hidden = true;
  chatInput.value = '';
  if (document.activeElement === chatInput) chatInput.blur();
}
chatForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const text = chatInput.value.replace(/\s+/g, ' ').trim().slice(0, 140);
  if (text) {
    mp.chat(text);
    myBubble.say(text);
    logChat(settings.name.trim() || 'You', text, true);
  }
  closeChat();
});
chatInput.addEventListener('keydown', (e) => { if (e.key === 'Escape') { e.stopPropagation(); closeChat(); } });
$('chat-btn').addEventListener('click', () => (chatForm.hidden ? openChat() : closeChat()));
// Enter (or T) opens the chat box when nothing else has focus
addEventListener('keydown', (e) => {
  if (!entered || e.repeat || !chatForm.hidden) return;
  if (e.target instanceof HTMLInputElement || e.target instanceof HTMLTextAreaElement || e.target instanceof HTMLSelectElement) return;
  if (e.key === 'Enter' && e.target instanceof HTMLButtonElement) return; // Enter on a button presses it
  if (e.key === 'Enter' || e.key === 't' || e.key === 'T') { e.preventDefault(); openChat(); }
});

/* ---------- Enter ---------- */
enterBtn.addEventListener('click', () => {
  entered = true;
  introReturn = 1.6;
  sound.start();
  $('loader').classList.add('hide');
  setTimeout(() => { $('loader').hidden = true; }, 700);
  $('hud').hidden = false;
  $('minimap').hidden = false;
  if (isTouch) $('jump-btn').hidden = false;
  minimap.resize();
  mp.start();
  ui.setArea(state.area, { keepHash: location.hash.startsWith('#/') });
  ui.toast(
    isTouch
      ? '<strong>Welcome!</strong> Joystick to walk, pinch to zoom, tap anything glowing. Tap to close.'
      : '<strong>Welcome to Terra Connect.</strong><br>Walk through a portal with <b>WASD</b>. Press <b>E</b> near anything glowing. <b>Space</b> jumps, <b>1–6</b> emote, ⚙ to set your name &amp; colour.',
    isTouch ? 5000 : 9000
  );
});

/* ---------- Loop ---------- */
let last = performance.now();
let elapsed = 0;
let lastStepIndex = 0;
let introYaw = null;
let introReturn = 0;
let lastNearest = null;
const fwd = new THREE.Vector3();
const right = new THREE.Vector3();
const want = new THREE.Vector3();
let camHNow = state.camDist * Math.cos(state.camPitch);
let camDistNow = state.camDist;
let wallNow = Infinity; // wall limit: drops at once, eases back out
let camLift = 0; // extra height only while a room wall holds the camera in // eased towards state.camDist so zooming glides both ways
// Must match roomwall.js: the wall stands just inside the platform edge, 0.4 m thick, over 290°
// The camera may come closer to the wall (0.25 m) than the avatar can stand (0.35 m, world.js), so
// the avatar is always inside the camera's safe area
const WALL_INNER = 0.42, WALL_HALF_SPAN = THREE.MathUtils.degToRad(290 / 2), CAM_MARGIN = 0.25;
/**
 * Furthest the camera may sit (horizontally) behind the avatar, along the current view direction,
 * before crossing the room's wall. Infinity in the hub, on walkways, or where that line leaves
 * through the open entrance side.
 */
function wallClearDist() {
  const a = world.areas[world.zone];
  if (!a || world.zone === 'hub' || !a.dir) return Infinity;
  const R = a.r - WALL_INNER - CAM_MARGIN;
  const px = camTarget.x - a.x, pz = camTarget.z - a.z;
  const dx = Math.sin(state.camYaw), dz = Math.cos(state.camYaw);
  const B = 2 * (px * dx + pz * dz), C = px * px + pz * pz - R * R;
  const far = Math.atan2(a.dir.x, a.dir.z);
  const inWallSector = (x, z) => {
    let g = Math.atan2(x, z) - far;
    g = Math.atan2(Math.sin(g), Math.cos(g));
    return Math.abs(g) <= WALL_HALF_SPAN;
  };
  if (C >= 0) {
    // Avatar is already at/over the line: on the walkway that's fine; against the wall, stay close
    return inWallSector(px, pz) ? 0.05 : Infinity;
  }
  const s = (-B + Math.sqrt(B * B - 4 * C)) / 2;
  // Where would it cross? Only the walled part counts (not the open entrance)
  let ang = Math.atan2(px + dx * s, pz + dz * s) - far;
  ang = Math.atan2(Math.sin(ang), Math.cos(ang));
  return Math.abs(ang) <= WALL_HALF_SPAN ? Math.max(0.05, s) : Infinity;
}
const billboardQ = new THREE.Quaternion();
// Matched to the rigged model's Walk / Run (jog) clips so the feet don't slide too much
const WALK = 4.5, RUN = 14.0, GRAVITY = 15; // walk back at the original default; Shift sprints

function step() {
  const now = performance.now();
  const dt = Math.min((now - last) / 1000, 0.05);
  last = now;
  elapsed += dt;
  const t = elapsed;

  // Camera look / zoom from input
  const look = input.consumeLook();
  state.camYaw -= look.dx * 0.005;
  // Behind the intro screen the camera sways slowly around the hub, then stops where it is on Enter
  if (!entered && !reducedMotion) {
    introYaw ??= state.camYaw;
    state.camYaw = introYaw + 0.45 * Math.sin(elapsed * 0.16);
  } else if (introReturn > 0 && introYaw !== null) {
    // After Enter, glide back to the opening view (all portals in sight)
    introReturn -= dt;
    state.camYaw += (introYaw - state.camYaw) * (1 - Math.exp(-3.5 * dt));
  }
  state.camPitch = THREE.MathUtils.clamp(state.camPitch + look.dy * 0.004, -0.05, 1.2);
  // Phones can pull back further (up to 45 m) to see the whole hub on a narrow screen
  state.camDist = THREE.MathUtils.clamp(state.camDist + input.consumeZoom() * 0.8, 3.5, isTouch ? 45 : 26);

  // Movement relative to camera
  const mv = input.move;
  fwd.set(-Math.sin(state.camYaw), 0, -Math.cos(state.camYaw));
  right.set(Math.cos(state.camYaw), 0, -Math.sin(state.camYaw));
  want.copy(fwd).multiplyScalar(mv.y).addScaledVector(right, mv.x).multiplyScalar(mv.run ? RUN : WALK);
  state.vel.lerp(want, 1 - Math.exp(-(state.y > 0 ? 4 : 12) * dt)); // less air control

  const nx = state.pos.x + state.vel.x * dt;
  const nz = state.pos.z + state.vel.z * dt;
  if (world.isWalkable(nx, nz)) { state.pos.x = nx; state.pos.z = nz; }
  else if (world.isWalkable(nx, state.pos.z)) { state.pos.x = nx; state.vel.z *= 0.5; }
  else if (world.isWalkable(state.pos.x, nz)) { state.pos.z = nz; state.vel.x *= 0.5; }
  else state.vel.multiplyScalar(0.2);

  // Vertical: jump arc
  if (state.y > 0 || state.vy > 0) {
    state.vy -= GRAVITY * dt;
    state.y += state.vy * dt;
    if (state.y <= 0) { state.y = 0; state.vy = 0; sound.land(); }
  }

  const speed = Math.hypot(state.vel.x, state.vel.z);
  state.speed = speed;
  if (speed > 0.3) {
    const target = Math.atan2(state.vel.x, state.vel.z);
    let d = target - state.heading;
    d = Math.atan2(Math.sin(d), Math.cos(d));
    state.heading += d * (1 - Math.exp(-12 * dt));
    // Ease the camera back behind the avatar while walking forward (unless the user is steering it)
    if (mv.y > 0.3 && Math.abs(mv.x) < 0.5 && performance.now() - input.lastLookAt > 1500) {
      let c = state.heading + Math.PI - state.camYaw;
      c = Math.atan2(Math.sin(c), Math.cos(c));
      state.camYaw += c * (1 - Math.exp(-1.6 * dt));
    }
  }
  avatar.root.position.set(state.pos.x, state.y, state.pos.z);
  avatar.root.rotation.y = state.heading;
  avatar.update(dt, state.y > 0 ? 0 : speed, t, Math.min(1, state.y / 0.25));
  if (nameTag) nameTag.quaternion.copy(avatar.root.quaternion).invert().multiply(camera.quaternion);
  myBubble.update(now, billboardQ.copy(avatar.root.quaternion).invert().multiply(camera.quaternion));

  // Footsteps on each foot-fall of the walk cycle
  const stepIndex = Math.floor(avatar.phase / Math.PI);
  if (stepIndex !== lastStepIndex) {
    lastStepIndex = stepIndex;
    if (speed > 1 && state.y === 0) sound.step(speed > 10);
  }

  // Follow camera
  camTarget.lerp(state.pos.clone().add(CAM_OFFSET).setY(CAM_OFFSET.y + state.y * 0.5), 1 - Math.exp(-10 * dt));
  const cp = Math.cos(state.camPitch);
  // In a room, keep the camera inside the curved wall: otherwise, standing near the wall, the camera
  // ends up outside it and the solid wall hides the avatar and cuts through the name tag. When it has
  // to come in, it also rises, looking down over the avatar's shoulder (there may be no room behind).
  camDistNow += (state.camDist - camDistNow) * (1 - Math.exp(-8 * dt));
  const hWant = camDistNow * cp;                       // horizontal distance behind the avatar
  const wall = wallClearDist();
  // Pull in at once when the wall comes closer; once it frees up, glide back out to the zoom distance
  if (wall < wallNow || wallNow >= hWant) wallNow = wall;
  else wallNow += (Math.min(wall, hWant + 1) - wallNow) * (1 - Math.exp(-6 * dt));
  const hClear = Math.min(hWant, wallNow);
  camHNow = hClear; // the zoom is already eased, so the camera follows it exactly (no change of angle)
  // Rise only for the part the wall takes away (not while a zoom is still catching up)
  const liftWant = Math.min(6, Math.max(0, hWant - hClear) * 0.6);
  camLift += (liftWant - camLift) * (1 - Math.exp(-8 * dt));
  camera.position.set(
    camTarget.x + Math.sin(state.camYaw) * camHNow,
    Math.max(0.4, camTarget.y + Math.sin(state.camPitch) * camDistNow + camLift),
    camTarget.z + Math.cos(state.camYaw) * camHNow
  );
  camera.lookAt(camTarget);

  // Area tracking
  const area = world.areaAt(state.pos.x, state.pos.z);
  if (area) enterArea(area);

  // Nearest interactable
  nearest = null;
  let best = Infinity;
  for (const it of world.interactables) {
    if (it.area !== world.zone) continue;
    const d = Math.hypot(it.pos.x - state.pos.x, it.pos.z - state.pos.z);
    if (d < it.radius && d < best) { best = d; nearest = it; }
  }
  if (nearest && nearest !== lastNearest && entered) sound.near();

  // Stands: stepping onto an item's floor pad opens its info window — once per visit to the pad,
  // so closing it while still standing there doesn't make it pop straight back up.
  let onPad = null;
  for (const it of world.interactables) {
    if (it.area !== world.zone || !it.padRadius) continue;
    if (Math.hypot(it.pos.x - state.pos.x, it.pos.z - state.pos.z) < it.padRadius * 0.85) { onPad = it; break; }
  }
  if (onPad && onPad !== state.padLatched && !ui.isOpen && entered && state.y === 0) {
    state.padLatched = onPad;
    openItem(onPad);
  }
  if (!onPad) state.padLatched = null;
  lastNearest = nearest;
  if (!ui.isOpen) ui.showPrompt(nearest);

  bloom.strength = THREE.MathUtils.lerp(bloom.strength, BLOOM, 1 - Math.exp(-4 * dt));
  world.update(t, dt, camera, state.pos);
  mp.update(dt, world.zone, camera, state.pos);
  reflection.update();
  if (entered) minimap.update(dt, state, nearest);
  probeQuality(dt);
  composer.render();
}
renderer.setAnimationLoop(step);

// Fit the 3D view to its box. iPhone fires 'resize' while turning, before the new size is laid
// out, which left the picture stretched; so it is also re-fitted whenever the box itself changes
// size, and a few times after a turn.
let fitW = 0, fitH = 0;
function fitView() {
  const w = viewW(), h = viewH();
  if (w === fitW && h === fitH) return;
  fitW = w; fitH = h;
  camera.aspect = w / h;
  fitFov();
  renderer.setSize(w, h, false);
  composer.setSize(w, h);
  setLineResolution(w, h);
  reflection.setSize(w, h, renderer.getPixelRatio());
}
addEventListener('resize', fitView);
if ('ResizeObserver' in window) new ResizeObserver(fitView).observe(appEl);
addEventListener('orientationchange', () => {
  // Home-screen app on iPhone: nudging the scroll position makes iOS finish the new layout
  for (const ms of [100, 300, 700]) setTimeout(() => { scrollTo(0, 0); fitView(); }, ms);
});

// Pause rendering (and sound) when the tab is hidden to save battery.
document.addEventListener('visibilitychange', () => {
  last = performance.now();
  renderer.setAnimationLoop(document.hidden ? null : step);
  if (sound.ctx) (document.hidden ? sound.ctx.suspend() : settings.sound && sound.ctx.resume());
});

// Debug handle for the console during development.
window.__tc = { mp, state, world, camera, travel, renderer, composer, reflection, avatar, sound, applyQuality, get quality() { return quality; } };

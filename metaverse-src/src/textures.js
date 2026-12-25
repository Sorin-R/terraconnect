import * as THREE from 'three';
import { Text, configureTextBuilder } from 'troika-three-text';
import inter800 from '@fontsource/inter/files/inter-latin-800-normal.woff?url';
import inter700 from '@fontsource/inter/files/inter-latin-700-normal.woff?url';

const FONT = 'Inter, "Segoe UI", system-ui, sans-serif';

// Sharp text: glyphs are signed-distance-field shapes, so labels stay crisp at any distance/angle.
// Built on the main thread (no web worker: the site's security policy doesn't allow blob workers)
// with the self-hosted Inter font, so nothing is fetched from other sites.
configureTextBuilder({ useWorker: false, defaultFontURL: inter800 });

// Troika disposes only the glyph geometry. Release the per-label base material
// too, which also releases the derived fill and outline materials.
export function disposeLabel(label) {
  label.removeFromParent();
  label.dispose();
  label.userData.baseMaterial.dispose();
}

/**
 * Glowing 3D text, centred on its position and `height` world units tall (line box), like the old
 * canvas planes it replaces. Options:
 *   fit   – scale down so the text is never wider than this (metres)
 *   side  – which face renders (default both)
 */
export function textPlane(text, {
  height = 1, color = '#ffffff', glow = '#4657ed', weight = 800, spacing = 0.12, fit = 0, side = THREE.DoubleSide, depthTest = true,
} = {}) {
  const t = new Text();
  t.text = text;
  t.font = weight >= 750 ? inter800 : inter700;
  t.fontSize = height * 0.62;
  t.letterSpacing = spacing;
  t.anchorX = 'center';
  t.anchorY = 'middle';
  t.color = new THREE.Color(color);
  // Soft glow around the letters (replaces the old canvas shadow)
  t.outlineWidth = '6%';
  t.outlineBlur = '30%';
  t.outlineColor = new THREE.Color(glow);
  t.outlineOpacity = 0.75;
  t.userData.baseMaterial = new THREE.MeshBasicMaterial({ transparent: true, depthWrite: false, toneMapped: false, side, depthTest });
  t.material = t.userData.baseMaterial;
  t.sync(() => {
    if (!fit || !t.textRenderInfo) return;
    const [x0, , x1] = t.textRenderInfo.blockBounds;
    const w = x1 - x0;
    if (w > fit) t.scale.setScalar(fit / w);
  });
  return t;
}

/** Fade a textPlane in or out (0..1). */
export function setTextOpacity(t, a) {
  t.fillOpacity = a;
  t.outlineOpacity = 0.75 * a;
  t.visible = a > 0.01;
}

/**
 * Round floor decal of the "TC" emblem only (the circle in the middle of the site's logo SVG),
 * without the "Terra" / "Connect" words. Falls back to drawn "TC" lettering if the SVG fails.
 */
// The emblem's box inside logo.svg's 1350 × 337.5 viewBox (measured from the artwork), plus a little padding.
const EMBLEM = { x: 405 - 12, y: 3 - 12, w: 330 + 24, h: 327 + 24, vbW: 1350, vbH: 337.5 };

/** Small TC emblem texture for the avatar's chest (shared by every avatar, loaded once). */
let emblemTex = null;
export function emblemTexture() {
  if (emblemTex) return emblemTex;
  const c = document.createElement('canvas');
  c.width = c.height = 256;
  emblemTex = new THREE.CanvasTexture(c);
  emblemTex.colorSpace = THREE.SRGBColorSpace;
  const img = new Image();
  img.onload = () => {
    const ctx = c.getContext('2d');
    const kx = img.width / EMBLEM.vbW, ky = img.height / EMBLEM.vbH;
    ctx.drawImage(img, EMBLEM.x * kx, EMBLEM.y * ky, EMBLEM.w * kx, EMBLEM.h * ky, 8, 8, 240, 240);
    emblemTex.needsUpdate = true;
  };
  img.src = '/images/img-svg/logo.svg';
  return emblemTex;
}

export function logoDecal(manager, size) {
  const c = document.createElement('canvas');
  // 2048 px canvas (drawn in 1024-unit coordinates) so the big hub emblem stays sharp
  c.width = c.height = 2048;
  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  tex.anisotropy = 8;
  const mat = new THREE.MeshBasicMaterial({ map: tex, transparent: true, depthWrite: false, toneMapped: false, opacity: 0.95 });
  const mesh = new THREE.Mesh(new THREE.PlaneGeometry(size, size), mat);
  mesh.rotation.x = -Math.PI / 2;

  const ctx = c.getContext('2d');
  ctx.scale(2, 2);
  const glow = () => { ctx.shadowColor = '#4657ed'; ctx.shadowBlur = 48; };
  const drawFallback = () => {
    ctx.clearRect(0, 0, c.width, c.height);
    glow();
    ctx.strokeStyle = '#ffffff';
    ctx.lineWidth = 60;
    ctx.beginPath();
    ctx.arc(512, 512, 420, 0, Math.PI * 2);
    ctx.stroke();
    ctx.font = `800 420px ${FONT}`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillStyle = '#ffffff';
    ctx.fillText('TC', 512, 530);
    tex.needsUpdate = true;
  };

  manager.itemStart('logo');
  const img = new Image();
  img.onload = () => {
    // Scale from viewBox units to the image's pixel size, then copy just the emblem square
    const kx = img.width / EMBLEM.vbW, ky = img.height / EMBLEM.vbH;
    ctx.clearRect(0, 0, c.width, c.height);
    glow();
    const pad = 40;
    ctx.drawImage(img, EMBLEM.x * kx, EMBLEM.y * ky, EMBLEM.w * kx, EMBLEM.h * ky, pad, pad, 1024 - pad * 2, 1024 - pad * 2);
    tex.needsUpdate = true;
    manager.itemEnd('logo');
  };
  img.onerror = () => { drawFallback(); manager.itemEnd('logo'); };
  img.src = '/images/img-svg/logo.svg';
  return mesh;
}

/**
 * Night sky with the Milky Way, painted once into an equirectangular canvas.
 * The galaxy is a great circle tilted across the sky (latitude = atan(tan(tilt)·sin(λ−λ0))),
 * built from thousands of soft glows, dense star clouds and a dark dust rift.
 */
export function skyTexture({ size = 4096 } = {}) {
  const W = size, H = size / 2;
  const c = document.createElement('canvas');
  c.width = W;
  c.height = H;
  const ctx = c.getContext('2d');
  const rand = mulberry32(20261129); // fixed seed: the same sky every visit

  // Base gradient: deep navy zenith → blue → faint warm glow at the horizon (like the reference photo)
  const g = ctx.createLinearGradient(0, 0, 0, H);
  g.addColorStop(0.0, '#01020a');
  g.addColorStop(0.25, '#030a26');
  g.addColorStop(0.42, '#08195a');
  g.addColorStop(0.485, '#1a3a9a');
  g.addColorStop(0.5, '#4a3a6e');
  g.addColorStop(0.505, '#0a1030');
  g.addColorStop(1.0, '#01020a');
  ctx.fillStyle = g;
  ctx.fillRect(0, 0, W, H);
  // Warm horizon haze in one direction (sunset afterglow)
  const warm = ctx.createRadialGradient(W * 0.62, H * 0.5, 0, W * 0.62, H * 0.5, W * 0.22);
  warm.addColorStop(0, 'rgba(255, 140, 80, 0.30)');
  warm.addColorStop(0.5, 'rgba(200, 90, 90, 0.10)');
  warm.addColorStop(1, 'rgba(120, 60, 120, 0)');
  ctx.fillStyle = warm;
  ctx.save();
  ctx.translate(0, H * 0.5);
  ctx.scale(1, 0.25);
  ctx.fillRect(0, -H, W, H * 2);
  ctx.restore();

  const tilt = THREE_DEG(62);
  // Node (where the band meets the horizon) straight ahead of the spawn point, so the band rises diagonally in view.
  const lambda0 = Math.PI * 0.55;
  const latAt = (x) => Math.atan(Math.tan(tilt) * Math.sin((x / W) * Math.PI * 2 - lambda0));
  const yOf = (lat) => (0.5 - lat / Math.PI) * H;
  // Band width varies smoothly along its length so it looks organic
  const widthAt = (x) => {
    const u = (x / W) * Math.PI * 2;
    return H * (0.045 + 0.018 * Math.sin(u * 3 + 1) + 0.012 * Math.sin(u * 7 + 2));
  };
  // Horizontal stretch: equirect pixels get squashed towards the poles
  const stretch = (y) => Math.min(2.5, 1 / Math.max(0.2, Math.cos(((0.5 - y / H) * Math.PI))));
  // Keep samples evenly spaced along the band's length (not per pixel column), otherwise the glow piles up near its peak.
  const keep = (x) => {
    const lat = latAt(x), lat2 = latAt(x + W / 2000);
    const dLat = (lat2 - lat) / ((Math.PI * 2) / 2000);
    return rand() < Math.sqrt(Math.cos(lat) ** 2 + dLat * dLat) / Math.sqrt(1 + Math.tan(tilt) ** 2);
  };

  // 1) Diffuse galactic glow + 3) dark dust rift, computed per pixel in floating point and dithered.
  // (Thousands of faint canvas layers get rounded to whole 8-bit steps, which showed as blocky patches.)
  const n = [Math.sin(tilt) * Math.sin(lambda0), -Math.sin(tilt) * Math.cos(lambda0), Math.cos(tilt)]; // galactic pole
  const noiseA = valueNoise(48, 24, rand), noiseB = valueNoise(128, 64, rand), noiseC = valueNoise(320, 160, rand);
  const fbm = (x, y) => noiseA(x, y) * 0.55 + noiseB(x, y) * 0.3 + noiseC(x, y) * 0.15;
  const rift = (x, y, b, wA) => {
    const t = (b + 0.12 * wA) / (0.2 * wA);
    const clump = Math.min(1, Math.max(0, (fbm(x + 0.31, y) - 0.32) * 2.6));
    return 1 - 0.62 * Math.exp(-0.5 * t * t) * clump;
  };
  const galLat = (x, y) => {
    const u = (x / W) * Math.PI * 2, phi = (0.5 - y / H) * Math.PI;
    return Math.asin(Math.cos(phi) * (n[0] * Math.cos(u) + n[1] * Math.sin(u)) + n[2] * Math.sin(phi));
  };
  const img = ctx.getImageData(0, 0, W, H);
  const px = img.data;
  const yMax = Math.round(H * 0.53);
  for (let y = 0; y < H; y++) {
    const fadeH = y < yMax ? Math.min(1, (yMax - y) / (H * 0.03)) : 0; // fade into the horizon
    for (let x = 0; x < W; x++) {
      const i = (y * W + x) * 4;
      let r = px[i], g2 = px[i + 1], bl = px[i + 2];
      if (fadeH > 0) {
        const wA = (widthAt(x) / H) * Math.PI;  // band half-width as an angle
        const b = galLat(x, y);
        const s = b / (0.8 * wA);
        if (s * s < 16) {
          const f = fbm(x / W, y / H);
          const glow = fadeH * Math.exp(-0.5 * s * s) * (0.45 + 0.9 * f) * 26;
          const warmth = Math.max(0, noiseB(x / W + 0.5, y / H) - 0.6) * 2; // a few warmer patches
          r += glow * (0.6 + 0.4 * warmth); g2 += glow * 0.74; bl += glow;
          const k = rift(x / W, y / H, b, wA);
          r *= k; g2 *= k; bl *= k;
        }
      }
      const d = rand() - 0.5; // dither: hides the 8-bit steps
      px[i] = r + d; px[i + 1] = g2 + d; px[i + 2] = bl + d;
    }
  }
  ctx.putImageData(img, 0, 0);
  ctx.globalCompositeOperation = 'lighter';

  // 2) Dense star clouds in the band (dimmed where the dust lane is)
  for (let i = 0; i < Math.round(W * 16); i++) {
    const x = rand() * W;
    if (!keep(x)) continue;
    const yc = yOf(latAt(x));
    const y = yc + gauss(rand) * widthAt(x) * 0.55;
    if (y > H * 0.52 || y < 0) continue;
    const b = rand();
    const k = rift(x / W, y / H, galLat(x, y), (widthAt(x) / H) * Math.PI);
    ctx.fillStyle = `rgba(${b > 0.9 ? '255,240,220' : '215,228,255'}, ${(0.08 + b * 0.32) * k})`;
    const s = b > 0.985 ? 2 : 1;
    ctx.fillRect(x, y, s * Math.min(3, stretch(y)), s);
  }

  // 4) Field stars over the whole sky above the horizon
  ctx.globalCompositeOperation = 'lighter';
  for (let i = 0; i < Math.round(W * 2.2); i++) {
    const y = rand() * H * 0.5;
    const x = rand() * W;
    const b = rand();
    ctx.fillStyle = `rgba(230, 236, 255, ${0.2 + b * 0.7})`;
    ctx.fillRect(x, y, b > 0.97 ? 2 : 1, b > 0.97 ? 2 : 1);
  }
  // 5) A handful of bright stars with a soft halo (one warm, like Jupiter in the photo)
  for (let i = 0; i < 40; i++) {
    const x = rand() * W;
    const y = H * (0.05 + rand() * 0.42);
    const r = 3 + rand() * 5;
    const col = i === 0 ? '255, 230, 190' : '220, 230, 255';
    const gr = ctx.createRadialGradient(x, y, 0, x, y, r * 3);
    gr.addColorStop(0, `rgba(${col}, 0.95)`);
    gr.addColorStop(0.25, `rgba(${col}, 0.35)`);
    gr.addColorStop(1, `rgba(${col}, 0)`);
    ctx.fillStyle = gr;
    ctx.beginPath();
    ctx.arc(x, y, r * 3, 0, Math.PI * 2);
    ctx.fill();
  }
  ctx.globalCompositeOperation = 'source-over';

  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  tex.mapping = THREE.EquirectangularReflectionMapping;
  tex.anisotropy = 4;
  return tex;
}

const THREE_DEG = (d) => (d * Math.PI) / 180;

/** Smooth value noise on a gw×gh grid (wraps left–right), sampled with x, y in 0..1. */
function valueNoise(gw, gh, rand) {
  const g = new Float32Array(gw * gh);
  for (let i = 0; i < g.length; i++) g[i] = rand();
  const sm = (t) => t * t * (3 - 2 * t);
  return (x, y) => {
    const fx = (((x % 1) + 1) % 1) * gw, fy = Math.min(gh - 1.001, Math.max(0, y * (gh - 1)));
    const x0 = Math.floor(fx), y0 = Math.floor(fy), tx = sm(fx - x0), ty = sm(fy - y0);
    const x1 = (x0 + 1) % gw, r0 = y0 * gw, r1 = (y0 + 1) * gw;
    const a = g[r0 + x0] + (g[r0 + x1] - g[r0 + x0]) * tx;
    const c = g[r1 + x0] + (g[r1 + x1] - g[r1 + x0]) * tx;
    return a + (c - a) * ty;
  };
}

/** Standard normal sample (Box–Muller). */
function gauss(rand) {
  return Math.sqrt(-2 * Math.log(rand() || 1e-9)) * Math.cos(2 * Math.PI * rand());
}

/** Small seeded PRNG so the sky is identical on every load. */
function mulberry32(a) {
  return () => {
    a |= 0; a = (a + 0x6d2b79f5) | 0;
    let t = Math.imul(a ^ (a >>> 15), 1 | a);
    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

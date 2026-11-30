/*
 * Shrinks the avatar models for the web: every texture inside the GLB is resized to at most
 * MAX px and re-encoded as WebP (EXT_texture_webp), everything else (meshes, skeleton,
 * animations) is copied byte for byte. Uses sharp, which the content script already depends on.
 *
 *   node scripts/optimize-avatars.mjs        (models-source/*.glb → public/models/*.glb)
 */
import { readFileSync, writeFileSync, readdirSync, mkdirSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';

const here = dirname(fileURLToPath(import.meta.url));
const SRC = join(here, '..', 'models-source');
const OUT = join(here, '..', 'public', 'models');
const MAX = 1024;
const pad4 = (n) => (n + 3) & ~3;

async function optimize(file) {
  const buf = readFileSync(join(SRC, file));
  if (buf.readUInt32LE(0) !== 0x46546c67) throw new Error(`${file}: not a GLB`);
  const jsonLen = buf.readUInt32LE(12);
  const json = JSON.parse(buf.subarray(20, 20 + jsonLen).toString('utf8'));
  const binStart = 20 + jsonLen + 8;
  const bin = buf.subarray(binStart, binStart + buf.readUInt32LE(20 + jsonLen));

  // New data for each buffer view: images re-encoded, everything else unchanged
  const viewData = json.bufferViews.map((v) => bin.subarray(v.byteOffset ?? 0, (v.byteOffset ?? 0) + v.byteLength));
  const webpImages = new Set();
  for (const [i, img] of (json.images ?? []).entries()) {
    if (img.bufferView === undefined) continue;
    const isNormal = /normal/i.test(img.name ?? '');
    viewData[img.bufferView] = await sharp(viewData[img.bufferView])
      .resize(MAX, MAX, { fit: 'inside', withoutEnlargement: true })
      .webp({ quality: isNormal ? 90 : 82, effort: 5 })
      .toBuffer();
    img.mimeType = 'image/webp';
    webpImages.add(i);
  }
  // Textures point at their WebP image through the extension (supported by three's GLTFLoader)
  for (const tex of json.textures ?? []) {
    if (!webpImages.has(tex.source)) continue;
    tex.extensions = { ...(tex.extensions ?? {}), EXT_texture_webp: { source: tex.source } };
    delete tex.source;
  }
  for (const key of ['extensionsUsed', 'extensionsRequired']) {
    json[key] = [...new Set([...(json[key] ?? []), 'EXT_texture_webp'])];
  }

  // Repack the binary chunk (4-byte aligned views)
  let offset = 0;
  const parts = [];
  json.bufferViews.forEach((v, i) => {
    const data = viewData[i];
    v.byteOffset = offset;
    v.byteLength = data.length;
    parts.push(data);
    const padded = pad4(data.length);
    if (padded > data.length) parts.push(Buffer.alloc(padded - data.length));
    offset += padded;
  });
  const newBin = Buffer.concat(parts);
  json.buffers[0].byteLength = newBin.length;

  let jsonBuf = Buffer.from(JSON.stringify(json), 'utf8');
  jsonBuf = Buffer.concat([jsonBuf, Buffer.alloc(pad4(jsonBuf.length) - jsonBuf.length, 0x20)]);
  const header = Buffer.alloc(12);
  header.writeUInt32LE(0x46546c67, 0);
  header.writeUInt32LE(2, 4);
  header.writeUInt32LE(12 + 8 + jsonBuf.length + 8 + newBin.length, 8);
  const chunk = (len, type) => { const b = Buffer.alloc(8); b.writeUInt32LE(len, 0); b.writeUInt32LE(type, 4); return b; };
  const out = Buffer.concat([header, chunk(jsonBuf.length, 0x4e4f534a), jsonBuf, chunk(newBin.length, 0x004e4942), newBin]);
  mkdirSync(OUT, { recursive: true });
  writeFileSync(join(OUT, file), out);
  console.log(`${file}: ${(buf.length / 1048576).toFixed(1)} MB → ${(out.length / 1048576).toFixed(1)} MB (${webpImages.size} textures)`);
}

for (const f of readdirSync(SRC).filter((f) => f.endsWith('.glb'))) await optimize(f);

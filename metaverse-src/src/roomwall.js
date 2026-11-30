import * as THREE from 'three';

/*
 * Curved wall around the far side of each room: a solid slab (0.4 m thick, with a top and end edges)
 * finished like dark glass, with the floor's grid etched in, a sheen at grazing angles and soft
 * light bands, plus the room's title curving along its top.
 */

const FONT = 'Inter, "Segoe UI", system-ui, sans-serif';
const WALL_SPAN = THREE.MathUtils.degToRad(290); // wraps most of the way round, open towards the entrance
const WALL_BOTTOM = 0;                             // stands on top of the platform
const WALL_TOP = 5.6;
const WALL_THICK = 0.4;

/** Opaque black glass, matching the floor exactly: same base colour, grid and haze. */
function glassMaterial(center) {
  return new THREE.ShaderMaterial({
    uniforms: {
      uCenter: { value: new THREE.Vector2(center.x, center.z) },
      uFar: { value: Math.atan2(center.dir.x, center.dir.z) }, // middle of the wall (angle 0 for the grid)
      uBottom: { value: WALL_BOTTOM },
      uHeight: { value: WALL_TOP - WALL_BOTTOM },
      uScale: { value: 1.2 },
      // Exactly the floor's colours and haze (world.js: base #01040f, lines #4657ed at 0.7, fog #030a24 / 0.011)
      uBase: { value: new THREE.Color('#01040f') },
      uLine: { value: new THREE.Color('#4657ed') },
      uFogColor: { value: new THREE.Color('#030a24') },
      uFogDensity: { value: 0.011 },
    },
    side: THREE.DoubleSide,
    vertexShader: /* glsl */ `
      varying vec3 vW; varying vec3 vN; varying float vDepth;
      void main() {
        vec4 w = modelMatrix * vec4(position, 1.0);
        vW = w.xyz;
        vN = normalize(mat3(modelMatrix) * normal);
        vec4 mv = viewMatrix * w;
        vDepth = -mv.z;
        gl_Position = projectionMatrix * mv;
      }`,
    fragmentShader: /* glsl */ `
      uniform vec2 uCenter; uniform float uBottom, uHeight, uScale, uFar, uFogDensity;
      uniform vec3 uBase, uLine, uFogColor;
      varying vec3 vW; varying vec3 vN; varying float vDepth;
      float gridLine(vec2 p, float width) {
        vec2 g = abs(fract(p - 0.5) - 0.5) / max(fwidth(p), vec2(1e-4));
        return 1.0 - min(min(g.x, g.y) / width, 1.0);
      }
      void main() {
        vec2 d = vW.xz - uCenter;
        // Metres around the curve, measured from the middle of the wall so the ±180° wrap falls in
        // the open gap at the entrance (no seam in the grid)
        float ang = atan(d.x, d.y) - uFar;
        ang = atan(sin(ang), cos(ang));
        float along = ang * length(d);
        // Black glass, exactly like the floor: its base colour, its minor and major grid lines, its haze
        vec2 p = vec2(along, vW.y + 0.6) / uScale;
        float grid = gridLine(p, 0.9) * 0.22 + gridLine(p / 4.0, 1.4) * 0.55 * 0.55;
        vec3 col = uBase + uLine * grid * 0.7;
        float fog = 1.0 - exp(-uFogDensity * uFogDensity * vDepth * vDepth);
        gl_FragColor = vec4(mix(col, uFogColor, fog), 1.0);
      }`,
  });
}

/**
 * @param ctx   { glowMat, item }
 * @param room  { key, x, z, r, dir }   dir points from the hub into the room
 * @param info  { label, page, items: string[] }
 */
export function buildRoomWall(ctx, parent, room, info) {
  const RO = room.r - 0.02;             // outer face, just inside the platform's edge
  const R = RO - WALL_THICK;            // inner face
  const far = Math.atan2(room.dir.x, room.dir.z); // cylinder θ: x = sin θ, z = cos θ
  const height = WALL_TOP - WALL_BOTTOM;
  const t0 = far - WALL_SPAN / 2;
  const mat = glassMaterial(room);
  const wall = new THREE.Group();

  // Inner and outer curved faces
  for (const r of [R, RO]) {
    const face = new THREE.Mesh(new THREE.CylinderGeometry(r, r, height, 256, 1, true, t0, WALL_SPAN), mat);
    face.position.y = WALL_BOTTOM + height / 2;
    wall.add(face);
  }
  // Top edge (RingGeometry runs from +X in XY; laid flat, cylinder angle θ maps to ring angle θ − 90°)
  const top = new THREE.Mesh(new THREE.RingGeometry(R, RO, 256, 1, t0 - Math.PI / 2, WALL_SPAN), mat);
  top.rotation.x = -Math.PI / 2;
  top.position.y = WALL_TOP;
  wall.add(top);
  // End edges: the slab's thickness at each open end
  for (const th of [t0, t0 + WALL_SPAN]) {
    const s = Math.sin(th), c = Math.cos(th);
    const pts = [
      new THREE.Vector3(s * R, WALL_BOTTOM, c * R), new THREE.Vector3(s * RO, WALL_BOTTOM, c * RO),
      new THREE.Vector3(s * RO, WALL_TOP, c * RO), new THREE.Vector3(s * R, WALL_TOP, c * R),
    ];
    const geo = new THREE.BufferGeometry().setFromPoints(pts);
    geo.setIndex([0, 1, 2, 0, 2, 3]);
    geo.computeVertexNormals();
    wall.add(new THREE.Mesh(geo, mat));
  }
  wall.position.set(room.x, 0, room.z);
  parent.add(wall);

  // Room title curving along the top of the wall
  buildCurvedTitle(parent, room, R - 0.12, info.label);
}

/**
 * Text painted onto a strip of cylinder that follows the wall's curve, centred on the far side.
 * Drawn on the inside face and flipped so it reads correctly from inside the room.
 */
function buildCurvedTitle(parent, room, radius, text) {
  const H = 1.7;                // letter band height in metres
  const px = 220;               // font size in the canvas
  const c = document.createElement('canvas');
  const ctx = c.getContext('2d');
  const label = text.toUpperCase();
  const spacing = px * 0.22;
  ctx.font = `800 ${px}px ${FONT}`;
  const chars = [...label];
  const textW = chars.reduce((s, ch) => s + ctx.measureText(ch).width, 0) + spacing * (chars.length - 1);
  c.width = Math.ceil(textW + px);
  c.height = Math.round(px * 1.45);
  ctx.font = `800 ${px}px ${FONT}`;
  ctx.textBaseline = 'middle';
  ctx.shadowColor = '#4657ed';
  ctx.shadowBlur = px * 0.22;
  ctx.fillStyle = '#ffffff';
  let x = px / 2;
  for (const ch of chars) {
    ctx.fillText(ch, x, c.height / 2);
    x += ctx.measureText(ch).width + spacing;
  }
  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  tex.anisotropy = 8;
  // Cylinder UVs run with the angle, which reads mirrored from the inside: flip horizontally
  tex.wrapS = THREE.RepeatWrapping;
  tex.repeat.x = -1;
  tex.offset.x = 1;

  const arcLen = H * (c.width / c.height);
  const theta = Math.min(arcLen / radius, WALL_SPAN * 0.9);
  const far = Math.atan2(room.dir.x, room.dir.z);
  const geo = new THREE.CylinderGeometry(radius, radius, H, 160, 1, true, far - theta / 2, theta);
  const mat = new THREE.MeshBasicMaterial({
    map: tex, transparent: true, depthWrite: false, side: THREE.BackSide, toneMapped: false,
    color: new THREE.Color(0.85, 0.85, 0.9),
  });
  const title = new THREE.Mesh(geo, mat);
  title.position.set(room.x, WALL_TOP + H / 2 + 0.1, room.z);
  title.renderOrder = 2;
  parent.add(title);
}

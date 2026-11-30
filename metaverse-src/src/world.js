import * as THREE from 'three';
import { textPlane, setTextOpacity, logoDecal, skyTexture } from './textures.js';
import { AREAS, PAGES } from './content.js';
import { buildRoomWall } from './roomwall.js';
import { BUILDERS } from './rooms.js';
import { buildLondon } from './london.js';

const CYAN = new THREE.Color('#06b6d4');
const FOG = new THREE.Color('#030a24');

/* ------------------------------------------------------------------ */
/* Hex-grid floor shader (world-space, so platforms and paths line up) */
/* ------------------------------------------------------------------ */
const shared = {
  uTime: { value: 0 },
  uAvatar: { value: new THREE.Vector3() },
  uFogColor: { value: FOG },
  uFogDensity: { value: 0.011 },
  // Glass reflection (filled in by FloorReflection each frame; strength 0 = off)
  uReflect: { value: null },
  uReflectMatrix: { value: new THREE.Matrix4() },
  uReflectStrength: { value: 0 },
};

/**
 * Sides of the platforms and walkways: black, with the floor's grid wrapped down over them. The grid
 * runs along the surface in world units, so vertical lines continue the floor's lines at the edge.
 * No line sits on the top edge itself (the first horizontal line is 0.6 m down).
 */
function sideMaterial({ scale = 1.2, line = '#4657ed', intensity = 0.7 } = {}) {
  return new THREE.ShaderMaterial({
    uniforms: { ...shared, uScale: { value: scale }, uLine: { value: new THREE.Color(line) }, uIntensity: { value: intensity } },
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
      uniform float uScale, uIntensity, uFogDensity; uniform vec3 uLine, uFogColor;
      varying vec3 vW; varying vec3 vN; varying float vDepth;
      float gridLine(vec2 p, float width) {
        vec2 g = abs(fract(p - 0.5) - 0.5) / max(fwidth(p), vec2(1e-4));
        return 1.0 - min(min(g.x, g.y) / width, 1.0);
      }
      float side(float along) {
        vec2 p = vec2(along, vW.y + 0.6) / uScale;
        return gridLine(p, 0.9) * 0.22 + gridLine(p / 4.0, 1.4) * 0.55 * 0.55;
      }
      void main() {
        // Faces pointing along X show the grid along Z and vice versa (blend for curved sides)
        float wx = abs(vN.x), wz = abs(vN.z);
        float l = (side(vW.z) * wx + side(vW.x) * wz) / max(wx + wz, 1e-3);
        vec3 col = vec3(0.004, 0.006, 0.014) + uLine * l * uIntensity;
        float fog = 1.0 - exp(-uFogDensity * uFogDensity * vDepth * vDepth);
        gl_FragColor = vec4(mix(col, uFogColor, fog), 1.0);
      }`,
  });
}

function hexMaterial({ scale = 1.2, base = '#01040f', line = '#4657ed', intensity = 0.7, pool = 1.0 } = {}) {
  return new THREE.ShaderMaterial({
    uniforms: {
      ...shared,
      uScale: { value: scale },
      uBase: { value: new THREE.Color(base) },
      uLine: { value: new THREE.Color(line) },
      uIntensity: { value: intensity },
      uPool: { value: pool },
      // TC emblem set into the hub, under the glass (texture filled in once the logo has loaded)
      uLogo: { value: null },
      uLogoSize: { value: 24 },      // metres across
      uLogoDepth: { value: 0.6 },    // metres below the glass surface
      uLogoStrength: { value: 0 },   // 0 until the texture is set
    },
    vertexShader: /* glsl */ `
      varying vec3 vW; varying float vDepth;
      void main() {
        vec4 w = modelMatrix * vec4(position, 1.0);
        vW = w.xyz;
        vec4 mv = viewMatrix * w;
        vDepth = -mv.z;
        gl_Position = projectionMatrix * mv;
      }`,
    // Terra Connect "network" floor: a fine square grid, brighter main lines every 4 cells,
    // glowing connection nodes where main lines cross, and data pulses running along the main lines.
    fragmentShader: /* glsl */ `
      uniform float uTime, uScale, uIntensity, uPool, uFogDensity;
      uniform vec3 uBase, uLine, uAvatar, uFogColor;
      uniform sampler2D uReflect; uniform mat4 uReflectMatrix; uniform float uReflectStrength;
      uniform sampler2D uLogo; uniform float uLogoSize, uLogoDepth, uLogoStrength;
      varying vec3 vW; varying float vDepth;
      const vec3 NODE = vec3(0.02, 0.71, 0.83); // brand cyan
      float gridLine(vec2 p, float width) {
        vec2 g = abs(fract(p - 0.5) - 0.5) / max(fwidth(p), vec2(1e-4));
        return 1.0 - min(min(g.x, g.y) / width, 1.0);
      }
      float hash(vec2 v) { return fract(sin(dot(v, vec2(12.9898, 78.233))) * 43758.5453); }
      void main() {
        vec2 p = vW.xz / uScale;              // minor cells (uScale metres)
        vec2 m = p / 4.0;                     // major cells
        float minor = gridLine(p, 0.9) * 0.22;
        float major = gridLine(m, 1.4);
        // Nodes at major crossings, gently twinkling
        vec2 q = (fract(m + 0.5) - 0.5) * 4.0 * uScale; // metres from nearest crossing
        float id = hash(floor(m + 0.5));
        float node = smoothstep(0.32, 0.0, length(q)) * (0.6 + 0.4 * sin(uTime * 1.5 + id * 6.28));
        float halo = smoothstep(1.4, 0.0, length(q)) * 0.12;
        // Data pulses: short bright dashes travelling along each major line
        vec2 cell = floor(m);
        float along = fract((m.x + m.y) * 0.5 - uTime * 0.12 + hash(cell) * 3.0);
        float pulse = major * smoothstep(0.86, 1.0, along) * 0.9;
        float dist = length(vW.xz - uAvatar.xz);
        float poolGlow = exp(-dist * dist / 18.0) * uPool;
        vec3 col = uBase;
        // Logo under the glass: follow the view ray down through the surface to the logo's plane,
        // so it sits below the grid and shifts with the viewing angle like something set in the floor.
        if (uLogoStrength > 0.0 && dot(vW.xz, vW.xz) < uLogoSize * uLogoSize) {
          vec3 ray = normalize(vW - cameraPosition);
          vec2 under = vW.xz + ray.xz * (uLogoDepth / max(-ray.y, 0.15));
          vec2 luv = vec2(under.x / uLogoSize + 0.5, 0.5 - under.y / uLogoSize);
          if (all(greaterThan(luv, vec2(0.0))) && all(lessThan(luv, vec2(1.0)))) {
            vec4 lg = texture2D(uLogo, luv);
            // Cool, dimmed tint: seen through tinted glass, so the grid lines read clearly on top
            col += lg.rgb * vec3(0.7, 0.82, 1.0) * lg.a * uLogoStrength;
          }
        }
        col += uLine * (minor + major * 0.55) * uIntensity * (1.0 + poolGlow * 2.5);
        col += NODE * (node * 1.6 + halo) * uIntensity * 1.6;
        col += mix(uLine, NODE, 0.5) * pulse * uIntensity;
        col += uLine * poolGlow * 0.06;
        // Glass: the mirrored scene shows faintly through the floor, slightly blurred
        if (uReflectStrength > 0.0) {
          vec4 rp = uReflectMatrix * vec4(vW, 1.0);
          vec2 ruv = rp.xy / rp.w;
          vec2 o = vec2(0.0018);
          vec3 refl = texture2D(uReflect, ruv).rgb * 0.4
            + (texture2D(uReflect, ruv + o).rgb + texture2D(uReflect, ruv - o).rgb
            + texture2D(uReflect, ruv + vec2(o.x, -o.y)).rgb + texture2D(uReflect, ruv + vec2(-o.x, o.y)).rgb) * 0.15;
          col += refl * uReflectStrength;
        }
        float fog = 1.0 - exp(-uFogDensity * uFogDensity * vDepth * vDepth);
        gl_FragColor = vec4(mix(col, uFogColor, fog), 1.0);
      }`,
  });
}

function glowMat(color, strength = 2.5, opacity = 1) {
  const c = new THREE.Color(color).multiplyScalar(strength);
  return new THREE.MeshBasicMaterial({ color: c, toneMapped: false, transparent: opacity < 1, opacity });
}

/* ------------------------------------------------------------------ */
/* World                                                                */
/* ------------------------------------------------------------------ */
export function buildWorld(scene, manager, { reducedMotion = false } = {}) {
  const updaters = [];
  const billboards = [];
  const walkable = [];      // circles + segments the avatar can stand on
  // Curved back wall of each room (roomwall.js: inner face 0.42 m inside the platform edge, 290° wide,
  // centred on the far side): the avatar can't walk into it
  const roomWalls = [];
  const ROOM_WALL_INSET = 0.42, ROOM_WALL_HALF = THREE.MathUtils.degToRad(290 / 2);
  const WALL_BODY_CLEARANCE = 0.55; // added to the usual 0.35 m: the avatar keeps 0.9 m from walls
  const interactables = []; // things the avatar can open with E / click
  const portals = [];       // rings that teleport on click
  const areas = {};

  // Milky Way sky; smaller canvas on phones to save memory
  scene.background = skyTexture({ size: matchMedia('(pointer: coarse)').matches ? 2048 : 4096 });
  scene.fog = new THREE.FogExp2(FOG, 0.011);

  // All side surfaces (platforms, walkways, landings): black, with the floor's own grid continuing
  // down over them (same cell size and colour, lined up with the floor's lines at the edge)
  const platformSide = sideMaterial();
  const floorMat = hexMaterial(); // one floor material everywhere: platforms and walkways read as a single surface
  const WALK_HALF = 2.6;          // walkway half-width ≈ portal radius, so the path is as wide as the gateway

  /**
   * Round floor with straight, patterned sides. No lit edges: the floor simply meets the dark
   * side wall (walkways join it the same way, so the floor reads as one piece).
   */
  function platform(x, z, r, parent = scene, openings = [], zone = 'hub') {
    const g = new THREE.Group();
    g.position.set(x, 0, z);
    const top = new THREE.Mesh(new THREE.CircleGeometry(r, 256), floorMat);
    top.rotation.x = -Math.PI / 2;
    g.add(top);
    const side = new THREE.Mesh(new THREE.CylinderGeometry(r, r, 0.8, 256, 1, true), platformSide);
    side.position.y = -0.4;
    g.add(side);
    parent.add(g);
    walkable.push({ type: 'circle', x, z, r, zone });
    return g;
  }

  /**
   * A walkway following a polyline (e.g. portal → bend → room) drawn as ONE piece: a single floor
   * outline with mitred corners and one continuous glowing edge per side, so bends have no seams.
   * `extendEnd` pushes the floor (not the edges) a little under the destination platform.
   */
  function pathFloor(points, parent, { extendEnd = 1 } = {}) {
    const n = points.length;
    const dirs = [];
    for (let i = 0; i < n - 1; i++) dirs.push(new THREE.Vector3().subVectors(points[i + 1], points[i]).normalize());
    const normal = (d) => new THREE.Vector3(-d.z, 0, d.x);
    const side = (s) => points.map((p, i) => {
      if (i === 0) return p.clone().addScaledVector(normal(dirs[0]), s * WALK_HALF);
      if (i === n - 1) return p.clone().addScaledVector(normal(dirs[n - 2]), s * WALK_HALF);
      const n1 = normal(dirs[i - 1]), n2 = normal(dirs[i]);
      const m = n1.clone().add(n2).normalize();
      const len = Math.min(WALK_HALF / Math.max(0.3, m.dot(n1)), WALK_HALF * 3); // mitre, capped for sharp turns
      return p.clone().addScaledVector(m, s * len);
    });
    const L = side(1), Rr = side(-1);
    // Floor outline (in shape space x = world x, y = -world z, so rotating -90° about X lands it on the ground)
    const extend = (arr) => { const c = arr.slice(); c[n - 1] = c[n - 1].clone().addScaledVector(dirs[n - 2], extendEnd); return c; };
    const outline = [...extend(L), ...extend(Rr).reverse()];
    const shape = new THREE.Shape(outline.map((p) => new THREE.Vector2(p.x, -p.z)));
    const top = new THREE.Mesh(new THREE.ShapeGeometry(shape), floorMat);
    top.rotation.x = -Math.PI / 2;
    top.position.y = 0.001;
    parent.add(top);
    const body = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.8, bevelEnabled: false }), platformSide);
    body.rotation.x = -Math.PI / 2;
    body.position.y = -0.81; // as deep as the platforms
    parent.add(body);
  }

  /**
   * A straight strip of the same floor as the platforms (the shader works in world space, so the
   * pattern continues seamlessly across the joins) with a solid, patterned underside.
   * `overlapA/B` extend the floor under the platforms so no gap shows.
   */
  function strip(a, b, parent, { overlapA = 0, overlapB = 0 } = {}) {
    const d = new THREE.Vector3().subVectors(b, a);
    const len = d.length();
    const dir = d.clone().normalize();
    const g = new THREE.Group();
    g.position.copy(a).addScaledVector(dir, len / 2);
    g.rotation.y = Math.atan2(d.x, d.z);
    const floorLen = len + overlapA + overlapB;
    const shift = (overlapB - overlapA) / 2;
    const top = new THREE.Mesh(new THREE.PlaneGeometry(WALK_HALF * 2, floorLen), floorMat);
    top.rotation.x = -Math.PI / 2;
    top.position.set(0, 0.001, shift);
    g.add(top);
    const body = new THREE.Mesh(new THREE.BoxGeometry(WALK_HALF * 2, 0.8, floorLen), platformSide);
    body.position.set(0, -0.41, shift);
    g.add(body);
    parent.add(g);
    return g;
  }

  function sign(text, height, pos, faceTo, opts = {}, parent = scene) {
    const m = textPlane(text, { height, color: new THREE.Color(0.72, 0.72, 0.72), ...opts }); // big signs: subtle bloom
    m.position.copy(pos);
    m.lookAt(faceTo.x, pos.y, faceTo.z);
    parent.add(m);
    return m;
  }

  function label(text, pos, height = 0.42, parent = scene) {
    const m = textPlane(text, { height, weight: 700, spacing: 0.04 });
    m.position.copy(pos);
    parent.add(m);
    billboards.push(m);
    return m;
  }

  const PORTAL_RING_R = 4.2;
  function portal(area, title, hubPos, dir, parent = scene) {
    const g = new THREE.Group();
    g.position.set(hubPos.x, 0, hubPos.z);
    g.rotation.y = Math.atan2(dir.x, dir.z) + Math.PI; // front faces the hub centre
    // Big full ring that the walkway passes through: its centre sits low and it is much wider than the
    // walkway, so the circle loops down on both sides and shows underneath the walkway.
    const R = PORTAL_RING_R;
    const CY = 1.2; // centre height (top of the ring ≈ 5.4 m, bottom ≈ 3 m below the floor)
    const ring = new THREE.Mesh(new THREE.TorusGeometry(R, 0.13, 20, 360), glowMat('#3f6dff', 3.2));
    ring.position.y = CY;
    g.add(ring);
    const halo = new THREE.Mesh(new THREE.TorusGeometry(R + 0.22, 0.03, 8, 320), glowMat(CYAN, 2));
    halo.position.y = CY;
    g.add(halo);
    const TEXT_Y = (CY + R) / 2; // middle of the opening above the floor
    // Portal "membrane": a dark disc that irises open from the centre (uOpen 0 = closed, 1 = open).
    // Closed, you can't see the room; open, you look straight through to the walkway and room.
    const RD = R - 0.02; // disc radius
    const discMat = new THREE.ShaderMaterial({
      uniforms: { uTime: shared.uTime, uOpen: { value: 0 }, uRadius: { value: RD } },
      side: THREE.DoubleSide,
      transparent: true,
      // The landing ends exactly in the disc's plane: a tiny fixed depth nudge (units only, so it doesn't
      // grow when the portal is seen at an angle) lets the disc win against the landing's end face
      // (no flickering dark line) while staying well behind the titles 25 cm in front
      polygonOffset: true,
      polygonOffsetFactor: 0,
      polygonOffsetUnits: -4,
      // Radius is measured from the local position (the disc is a circle segment, so its UVs aren't 0..1)
      vertexShader: 'varying vec2 vPos; void main(){ vPos = position.xy; gl_Position = projectionMatrix * modelViewMatrix * vec4(position,1.0); }',
      fragmentShader: /* glsl */ `
        uniform float uTime; uniform float uOpen; uniform float uRadius; varying vec2 vPos;
        void main(){
          vec2 p = vPos / (2.0 * uRadius); float r = length(vPos) / uRadius;
          float swirl = 0.5 + 0.5 * sin(atan(p.y, p.x) * 4.0 - uTime * 0.8 + r * 6.0);
          vec3 core = vec3(0.0, 0.006, 0.03);
          vec3 edge = vec3(0.01, 0.05, 0.22);
          vec3 col = mix(core, edge, smoothstep(0.55, 1.0, r));
          col += vec3(0.01, 0.03, 0.10) * swirl * smoothstep(0.3, 0.95, r);
          col += vec3(0.10, 0.25, 0.8) * smoothstep(0.94, 1.0, r) * 0.35;
          // Iris: the hole grows from the centre; a bright shimmer rides its edge
          float hole = uOpen * 1.08;
          float a = smoothstep(hole - 0.06, hole, r);
          float lip = (1.0 - smoothstep(0.0, 0.08, abs(r - hole))) * step(0.01, uOpen) * step(uOpen, 0.98);
          col += vec3(0.35, 0.65, 1.0) * lip * 1.4;
          // A faint tint stays across the open portal so it still reads as a gateway
          a = max(a, 0.06 * uOpen + lip);
          gl_FragColor = vec4(col, a);
        }`,
    });
    // Membrane fills the whole ring, so the portal reads as a complete gateway from every angle
    // (below the floor it's hidden under the walkway wherever the walkway is shown)
    const disc = new THREE.Mesh(new THREE.CircleGeometry(RD, 128), discMat);
    disc.renderOrder = 1; // explicit order: disc first, then the names on top (sorting by centre isn't reliable here)
    disc.position.y = CY;
    g.add(disc);
    const front = textPlane(title.toUpperCase(), { height: 1.3, spacing: 0.04, glow: '#2f6bff', fit: 2 * R - 0.8, side: THREE.FrontSide });
    front.position.set(0, TEXT_Y, 0.25);
    front.renderOrder = 2;
    g.add(front);
    const back = textPlane('BACK TO HUB', { height: 0.5, spacing: 0.1, side: THREE.FrontSide });
    back.position.set(0, TEXT_Y, -0.25);
    back.rotation.y = Math.PI;
    back.renderOrder = 2;
    g.add(back);
    parent.add(g);
    const entry = {
      area, hit: [ring, disc, front, back], group: g, front, back, discMat,
      pos: new THREE.Vector3(hubPos.x, 0, hubPos.z), open: 0,
    };
    portals.push(entry);
    return entry;
  }

  let zone = null; // current zone: 'hub' or a room key

  /* ---------------- Layout ---------------- */
  // All seven portals stand side by side in an arc in front of the spawn point, so every room is
  // visible on arrival. Each walkway runs dead straight from its portal to its room; alternate rooms
  // sit nearer / further out so neighbouring rooms in the narrow fan never collide.
  const HUB_R = 20;
  const LANDING = 4.5;  // floor extension from the hub rim out to each portal
  const NEAR_WALK = 12; // walkway length to the nearer rooms
  const FAR_WALK = 36;  // walkway length to the further rooms (every other portal)
  const ARC = 78;       // portals spread from -ARC to +ARC degrees around straight ahead (~3.7 m between rings)
  const HUB_EDGE = Math.sqrt(HUB_R ** 2 - WALK_HALF ** 2); // where walkway edges meet the hub rim
  const PORTAL_R = HUB_EDGE + LANDING;
  const radial = (deg) => {
    const th = THREE.MathUtils.degToRad(deg);
    return new THREE.Vector3(Math.sin(th), 0, -Math.cos(th));
  };
  // Portals take the rooms' left-to-right order
  const roomKeys = Object.keys(AREAS).filter((k) => k !== 'hub').sort((a, b) => AREAS[a].angle - AREAS[b].angle);
  const portalAngle = Object.fromEntries(roomKeys.map((k, i) => [k, -ARC + (2 * ARC * i) / (roomKeys.length - 1)]));

  platform(0, 0, HUB_R, scene, roomKeys.map((k) => radial(portalAngle[k])), 'hub');
  areas.hub = { x: 0, z: 0, r: HUB_R, spawn: { x: 0, z: 12, yaw: Math.PI } };

  // Just the round TC emblem, 24 m across, set under the hub's glass floor (drawn by the floor shader)
  const logo = logoDecal(manager, 24);
  floorMat.uniforms.uLogo.value = logo.material.map;
  floorMat.uniforms.uLogoStrength.value = 0.2;

  // Context handed to the room builders in rooms.js
  const ctx = {
    scene, manager, updaters, reducedMotion, glowMat, label,
    block: (x, z, r) => walkable.push({ type: 'block', x, z, r, zone: 'hub' }),
    item: (it) => interactables.push(it),
  };

  // Each room lives in its own group and is only shown once you step through its portal,
  // so the hub shows just the closed portals and a room shows just itself (plus the city).
  const SHORT = { process: 'Process', about: 'About', legal: 'Legal' };
  const zones = {}; // key -> { room, path, landing, gate, dir, segs }
  roomKeys.forEach((key, index) => {
    const def = AREAS[key];
    const dirP = radial(portalAngle[key]);                 // portal faces straight out from the hub
    const portalPos = dirP.clone().multiplyScalar(PORTAL_R);
    const dist = PORTAL_R + (index % 2 ? FAR_WALK : NEAR_WALK) + def.r;
    const center = dirP.clone().multiplyScalar(dist);       // straight out behind its portal
    const dirIn = dirP.clone();                             // the walkway arrives head-on
    const entry = center.clone().addScaledVector(dirIn, -Math.sqrt(def.r ** 2 - WALK_HALF ** 2));
    const room = { key, x: center.x, z: center.z, r: def.r, dir: dirIn };

    const roomGroup = new THREE.Group();
    const pathGroup = new THREE.Group();
    const landingGroup = new THREE.Group();
    roomGroup.name = `room:${key}`;
    pathGroup.name = `path:${key}`;
    landingGroup.name = `landing:${key}`;
    scene.add(roomGroup, pathGroup, landingGroup);

    platform(room.x, room.z, room.r, roomGroup, [dirIn.clone().negate()], key);

    // Landing (always visible) → portal → straight run → bend → room. Same floor everywhere.
    strip(dirP.clone().multiplyScalar(HUB_EDGE), portalPos, landingGroup, { overlapA: 1 });
    // End of the landing under the portal: no lit edge any more (the strip's own end face closes it);
    // the group is kept because the zone code shows/hides it with the walkway
    const capGroup = new THREE.Group();
    capGroup.name = `cap:${key}`;
    scene.add(capGroup);
    pathFloor([portalPos, entry], pathGroup);

    const seg = (a, b, extra = {}) => ({ type: 'seg', ax: a.x, az: a.z, bx: b.x, bz: b.z, w: WALK_HALF, ...extra });
    walkable.push(seg(dirP.clone().multiplyScalar(HUB_R - 1), portalPos, { zone: 'hub' }));
    const segA = seg(portalPos, entry.clone().addScaledVector(dirIn, 1), { zone: key, entry: true });
    walkable.push(segA);

    const gate = portal(key, SHORT[key] ?? def.label, portalPos, dirP);
    gate.group.name = `portal:${key}`;
    zones[key] = { room: roomGroup, path: pathGroup, landing: landingGroup, cap: capGroup, gate, dir: dirIn, segA };
    const spawn = center.clone().addScaledVector(dirIn, -(def.r - 3));
    areas[key] = {
      x: room.x, z: room.z, r: room.r, dir: dirIn,
      spawn: { x: spawn.x, z: spawn.z, yaw: Math.atan2(dirIn.x, dirIn.z) },
      path: [dirP.clone().multiplyScalar(HUB_EDGE), portalPos, entry], // for the minimap
    };
    // (The room's title is drawn curving along the top of its wall: see roomwall.js)

    // Room builders add into this room's group; their animations pause while it's hidden,
    // and their obstacles only apply inside this room.
    const roomCtx = {
      ...ctx,
      scene: roomGroup,
      label: (t, p, h) => label(t, p, h, roomGroup),
      block: (x, z, r) => walkable.push({ type: 'block', x, z, r, zone: key }),
      updaters: { push: (fn) => updaters.push((t, dt) => { if (roomGroup.visible) fn(t, dt); }) },
    };
    BUILDERS[key](roomCtx, room);
    // Backdrop wall with screens, listing what this room contains
    const clean = (t) => String(t).replace(/^(View|Read|Meet|Step \d+:)\s+/i, '');
    const items = interactables.filter((it) => it.area === key).map((it) => clean(it.data?.label ?? it.data?.name ?? it.prompt));
    buildRoomWall(roomCtx, roomGroup, room, { label: def.label, page: PAGES[def.page] ?? { title: def.label, description: '', sections: [], path: def.page }, items });
    // The wall is solid: nobody walks into it (it stands on the platform's outer 0.42 m, see roomwall.js)
    roomWalls.push({ zone: key, x: room.x, z: room.z, r: room.r - ROOM_WALL_INSET, far: Math.atan2(dirIn.x, dirIn.z) });
  });

  /** Distance from (x, z) to a segment, and how far along it (0..1, unclamped). */
  function segInfo(s, x, z) {
    const vx = s.bx - s.ax, vz = s.bz - s.az;
    const t = ((x - s.ax) * vx + (z - s.az) * vz) / (vx * vx + vz * vz);
    const c = THREE.MathUtils.clamp(t, 0, 1);
    return { d: Math.hypot(x - (s.ax + vx * c), z - (s.az + vz * c)), t };
  }

  /** Is (x, z) inside room `k`'s area: its platform or its walkway beyond the portal? */
  function inZone(k, x, z) {
    const zn = zones[k], a = areas[k];
    if (Math.hypot(x - a.x, z - a.z) <= a.r) return true;
    const A = segInfo(zn.segA, x, z);
    return A.t > 0 && A.d <= WALK_HALF + 0.2; // only once you're past the portal plane
  }

  /**
   * Which zone the visitor is in: 'hub' until they pass through a portal ring, then the room behind
   * that portal (also while walking its path). Sticky: walkways may cross other rooms' hidden
   * walkways in space, so we stay in the current room as long as we're still inside it.
   */
  function zoneAt(x, z) {
    if (zone && zone !== 'hub' && inZone(zone, x, z)) return zone;
    if (Math.hypot(x, z) <= HUB_R) return 'hub';
    for (const k of roomKeys) if (inZone(k, x, z)) return k;
    return 'hub';
  }

  /*
   * Visibility rules (like Zetavision):
   *  - In the hub: every portal stands closed; walkways and rooms are hidden.
   *    Walk up to a portal and it irises open, revealing its walkway and room through it.
   *  - Inside a room (or on its walkway): only that room, its walkway and its portal back,
   *    which stays open so you can see the hub through it.
   */
  const OPEN_DIST = 7.5;   // start opening this close to a portal (metres)
  const OPEN_SPEED = 2.2;  // open/close animation speed (per second)
  function setZone(next) { zone = next; }
  setZone('hub');

  function updatePortals(dt, avatarPos, instant = false) {
    for (const [k, zn] of Object.entries(zones)) {
      const g = zn.gate;
      const near = Math.hypot(avatarPos.x - g.pos.x, avatarPos.z - g.pos.z) < OPEN_DIST;
      const target = zone === k || (zone === 'hub' && near) ? 1 : 0;
      g.open = instant ? target : THREE.MathUtils.clamp(g.open + Math.sign(target - g.open) * OPEN_SPEED * dt, 0, 1);
      if (Math.abs(target - g.open) < 0.001) g.open = target;
      const eased = g.open * g.open * (3 - 2 * g.open);
      g.discMat.uniforms.uOpen.value = eased;
      g.discMat.depthWrite = eased < 0.02; // a closed disc hides what's behind it

      const inHub = zone === 'hub';
      g.group.visible = true;   // every portal always stands, from the hub and from inside any room
      zn.landing.visible = true; // and so does its landing
      g.front.visible = true;   // room name faces the hub…
      setTextOpacity(g.front, 1 - eased); // …and fades as the portal opens, so it doesn't clash with the room's own sign
      g.back.visible = zone === k;    // "BACK TO HUB" only from inside
      const showBehind = zone === k || (inHub && g.open > 0.01);
      zn.path.visible = showBehind;
      zn.cap.visible = !showBehind; // landing end LEDs only while the walkway beyond is hidden
      zn.room.visible = showBehind;
    }
  }

  /* ---------------- Ambience ---------------- */
  // London skyline: Tower Bridge, the Shard, Big Ben, the London Eye and more
  buildLondon(scene, updaters, { reducedMotion });

  // (No floor below the platforms: the space around them is left dark, like Zetavision.)

  // Lights for the standard materials
  scene.add(new THREE.HemisphereLight('#6d86ff', '#020417', 1.1));
  const key = new THREE.DirectionalLight('#9fb4ff', 1.2);
  key.position.set(20, 40, 10);
  scene.add(key);

  /* ---------------- Stands ---------------- */
  // A glowing pad on the floor in front of every item: walking onto it opens the item's info window
  // (see main.js). Each pad lives in its room's group, so it shows and hides with the room.
  const PAD_R = 1.15;
  // A fully lit disc of light on the floor: bright white-cyan across the whole disc, a blue rim and a
  // soft blue glow spilling just past the edge, gently breathing
  const padGeo = new THREE.CircleGeometry(PAD_R + 0.35, 96);
  const padMat = new THREE.ShaderMaterial({
    uniforms: { uTime: shared.uTime, uR: { value: PAD_R } },
    transparent: true, depthWrite: false, toneMapped: false,
    vertexShader: 'varying vec2 vP; void main(){ vP = position.xy; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
    fragmentShader: `uniform float uTime, uR; varying vec2 vP;
      void main(){
        float r = length(vP);
        float inside = smoothstep(uR + 0.02, uR - 0.04, r);       // the solid disc
        float k = clamp(r / uR, 0.0, 1.0);
        // Kept near the glow threshold so it reads as solid light without flooding the screen with bloom
        vec3 core = mix(vec3(0.72, 0.95, 1.0), vec3(0.12, 0.55, 1.05), k * k * k); // white-cyan centre → blue edge
        float halo = exp(-pow(max(r - uR, 0.0), 2.0) / 0.02) * (1.0 - inside); // glow just outside
        float breathe = 0.92 + 0.08 * sin(uTime * 2.4);
        vec3 c = core * inside * breathe + vec3(0.06, 0.3, 1.0) * halo * 0.6;
        gl_FragColor = vec4(c, max(inside, halo * 0.7));
      }`,
  });
  const PAD_GAP = 0.3; // clear floor between a stand and the item's base
  for (const it of interactables) {
    // Push the stand out from the item's base (the nearest obstacle in the same room) so it never
    // runs underneath it; it moves along the line from the base through the old prompt spot.
    let base = null, bestD = 3.5;
    for (const b of walkable) {
      if (b.type !== 'block' || b.zone !== it.area) continue;
      const d = Math.hypot(it.pos.x - b.x, it.pos.z - b.z);
      if (d < bestD) { bestD = d; base = b; }
    }
    if (base) {
      const need = base.r + PAD_R + PAD_GAP;
      if (bestD < need) {
        let dx = it.pos.x - base.x, dz = it.pos.z - base.z;
        const a = areas[it.area];
        if (Math.hypot(dx, dz) < 1e-3) { dx = a.x - base.x; dz = a.z - base.z; } // fall back: towards the room centre
        const l = Math.hypot(dx, dz) || 1;
        it.pos.set(base.x + (dx / l) * need, 0, base.z + (dz / l) * need);
      }
    }
    it.padRadius = PAD_R;
    const parent = it.area === 'hub' ? scene : zones[it.area]?.room ?? scene;
    const pad = new THREE.Mesh(padGeo, padMat);
    pad.rotation.x = -Math.PI / 2;
    pad.position.set(it.pos.x, 0.03, it.pos.z);
    pad.renderOrder = 1;
    parent.add(pad);
    it.pad = pad;
  }

  /* ---------------- API ---------------- */
  /**
   * Only the hub and the current room count (walkways can cross hidden ones in space).
   * From the hub you may also step onto any walkway's first stretch, i.e. through a portal.
   */
  const counts = (s) => s.zone === 'hub' || s.zone === zone || (zone === 'hub' && s.entry);
  function isWalkable(x, z, margin = 0.35) {
    for (const s of walkable) {
      if (s.type === 'block' && counts(s) && Math.hypot(x - s.x, z - s.z) < s.r + margin) return false;
    }
    for (const wl of roomWalls) {
      if (wl.zone !== zone) continue;
      const dx = x - wl.x, dz = z - wl.z;
      // Extra clearance for the avatar's body: it is scaled up 1.7×, so arms and shoulders reach
      // ~0.8 m from its centre and would otherwise go into the wall
      if (Math.hypot(dx, dz) <= wl.r - margin - WALL_BODY_CLEARANCE) continue;
      let ang = Math.atan2(dx, dz) - wl.far;
      ang = Math.atan2(Math.sin(ang), Math.cos(ang));
      if (Math.abs(ang) <= ROOM_WALL_HALF) return false; // inside the wall's thickness (or beyond it)
    }
    for (const s of walkable) {
      if (!counts(s)) continue;
      if (s.type === 'circle') {
        if (Math.hypot(x - s.x, z - s.z) <= s.r - margin) return true;
      } else if (s.type === 'seg') {
        const vx = s.bx - s.ax, vz = s.bz - s.az;
        const t = THREE.MathUtils.clamp(((x - s.ax) * vx + (z - s.az) * vz) / (vx * vx + vz * vz), 0, 1);
        if (Math.hypot(x - (s.ax + vx * t), z - (s.az + vz * t)) <= s.w - margin) return true;
      }
    }
    return false;
  }

  /** The area banner/URL follows the current zone once you're on its platform (not on walkways). */
  function areaAt(x, z) {
    const a = zone && areas[zone];
    return a && Math.hypot(x - a.x, z - a.z) <= a.r ? zone : null;
  }

  /** Hide decorative objects tagged with userData.minQuality above the chosen level. */
  const RANK = { low: 0, medium: 1, high: 2 };
  function setQuality(level) {
    scene.traverse((o) => {
      if (o.userData.minQuality) o.visible = RANK[level] >= RANK[o.userData.minQuality];
    });
  }

  function update(t, dt, camera, avatarPos) {
    setZone(zoneAt(avatarPos.x, avatarPos.z));
    updatePortals(dt, avatarPos);
    shared.uTime.value = t;
    shared.uAvatar.value.copy(avatarPos);
    for (const b of billboards) b.quaternion.copy(camera.quaternion);
    for (const u of updaters) u(t, dt);
  }

  /** Deep links: '/services/ios-app-development/' → { area, pos, yaw } in front of that item. */
  function locate(path) {
    const norm = (p) => (p || '').replace(/[?#].*$/, '').replace(/\/?$/, '/');
    const target = norm(path);
    if (target === '/') return { area: 'hub' };
    const it = interactables.find((i) => norm(i.data?.path) === target);
    if (!it) {
      // A room's own landing page with no single item (e.g. /portfolio/) → that room's entrance
      // Several rooms can share a landing page (Services and Solutions both use /our-services/): prefer the last listed (Services)
      const room = Object.entries(AREAS).filter(([k, d]) => k !== 'hub' && norm(d.page) === target).pop();
      return room ? { area: room[0] } : null;
    }
    // Item positions are already the spot where a visitor stands to read them; face outwards from the room centre.
    const a = areas[it.area];
    return { area: it.area, pos: it.pos.clone(), yaw: Math.atan2(it.pos.x - a.x, it.pos.z - a.z), item: it };
  }

  return {
    floorMaterial: floorMat,
    reflectUniforms: { uReflect: shared.uReflect, uReflectMatrix: shared.uReflectMatrix, uReflectStrength: shared.uReflectStrength },
    isWalkable, areaAt, areas, interactables, portals, update, locate, setQuality,
    get zone() { return zone; },
    /** Force the zone immediately (used when teleporting, before the next frame). */
    syncZone(pos) { setZone(zoneAt(pos.x, pos.z)); updatePortals(0, pos, true); },
  };
}

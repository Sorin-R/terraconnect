import * as THREE from 'three';
import { LineSegments2 } from 'three/addons/lines/LineSegments2.js';
import { Line2 } from 'three/addons/lines/Line2.js';
import { LineSegmentsGeometry } from 'three/addons/lines/LineSegmentsGeometry.js';
import { LineGeometry } from 'three/addons/lines/LineGeometry.js';
import { LineMaterial } from 'three/addons/lines/LineMaterial.js';

/*
 * Smooth lines with a real thickness (in screen pixels). Plain WebGL lines are always 1 px and
 * break up into dashes at a distance; these are drawn as thin anti-aliased ribbons instead.
 */
const materials = new Set();

export function lineMaterial({ color, width = 2, opacity = 1, toneMapped = true, fog = true } = {}) {
  const m = new LineMaterial({
    color: new THREE.Color(color),
    linewidth: width,
    transparent: opacity < 1,
    opacity,
    worldUnits: false,
  });
  m.toneMapped = toneMapped;
  m.fog = fog;
  m.resolution.set(innerWidth, innerHeight);
  materials.add(m);
  return m;
}

/** Thick version of a line-segment geometry (EdgesGeometry or any BufferGeometry of point pairs). */
export function fatSegments(geometry, material) {
  const g = new LineSegmentsGeometry().setPositions(geometry.attributes.position.array);
  return new LineSegments2(g, material);
}

/** Thick polyline through the given points. */
export function fatLine(points, material) {
  const g = new LineGeometry().setPositions(points.flatMap((p) => [p.x, p.y, p.z]));
  return new Line2(g, material);
}

/** Keep line thickness correct when the window size changes. */
export function setLineResolution(w, h) {
  for (const m of materials) m.resolution.set(w, h);
}

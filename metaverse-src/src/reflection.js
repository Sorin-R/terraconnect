import * as THREE from 'three';

/*
 * Glass floor reflection. Every floor in the world (hub, walkways, rooms) lies on the plane y = 0,
 * so a single mirrored render serves them all: each frame the scene is drawn from the camera's
 * mirror image below the floor into a texture, and the floor shader samples it projectively.
 * Adapted from three.js's Reflector (virtual camera + oblique clipping so nothing below the floor
 * shows up in the reflection).
 */
const ORIGIN = new THREE.Vector3(0, 0, 0);
/** Objects (and lights) that should appear in the glass enable this layer. */
export const REFLECT_LAYER = 1;

export class FloorReflection {
  constructor(renderer, scene, camera, { hide = [], uniforms = null } = {}) {
    this.renderer = renderer;
    this.scene = scene;
    this.camera = camera;
    this.hide = hide;             // materials to switch off while rendering (the floors themselves)
    this.scale = 0.5;             // reflection resolution relative to the screen
    this.enabled = true;
    this.virtualCamera = new THREE.PerspectiveCamera();
    this.target = new THREE.WebGLRenderTarget(1, 1, { type: THREE.HalfFloatType });
    // Shared with the floor shader (world.js hands over its uniform objects so every floor sees updates)
    this.uniforms = uniforms ?? {
      uReflect: { value: null },
      uReflectMatrix: { value: new THREE.Matrix4() },
      uReflectStrength: { value: 0 },
    };
    this.uniforms.uReflect.value = this.target.texture;
    this.uniforms.uReflectStrength.value = 0.42;
    this._plane = new THREE.Plane();
    this._clip = new THREE.Vector4();
    this._q = new THREE.Vector4();
    this._normal = new THREE.Vector3(0, 1, 0);
    this._camPos = new THREE.Vector3();
    this._rot = new THREE.Matrix4();
    this._look = new THREE.Vector3();
    this._target = new THREE.Vector3();
    this._view = new THREE.Vector3();
  }

  setSize(width, height, pixelRatio) {
    this.target.setSize(
      Math.max(1, Math.round(width * pixelRatio * this.scale)),
      Math.max(1, Math.round(height * pixelRatio * this.scale))
    );
  }

  /** Strength 0 turns the glass off (Low quality). */
  setQuality(scale, strength, width, height, pixelRatio) {
    this.scale = scale;
    this.enabled = strength > 0;
    this.uniforms.uReflectStrength.value = strength;
    this.setSize(width, height, pixelRatio);
  }

  update() {
    if (!this.enabled) return;
    const { camera, virtualCamera: vc, _normal: n } = this;
    camera.updateMatrixWorld();
    this._camPos.setFromMatrixPosition(camera.matrixWorld);
    if (this._camPos.y <= 0) return; // camera below the floor: nothing to mirror

    // Mirror the camera position, look target and up vector across y = 0
    this._view.set(this._camPos.x, -this._camPos.y, this._camPos.z);
    this._rot.extractRotation(camera.matrixWorld);
    this._look.set(0, 0, -1).applyMatrix4(this._rot).add(this._camPos);
    this._target.set(this._look.x, -this._look.y, this._look.z);
    vc.position.copy(this._view);
    vc.up.set(0, 1, 0).applyMatrix4(this._rot);
    vc.up.y = -vc.up.y;
    vc.lookAt(this._target);
    vc.near = camera.near;
    vc.far = camera.far;
    vc.updateMatrixWorld();
    vc.projectionMatrix.copy(camera.projectionMatrix);

    // World position → reflection texture coordinates
    const m = this.uniforms.uReflectMatrix.value;
    m.set(0.5, 0, 0, 0.5, 0, 0.5, 0, 0.5, 0, 0, 0.5, 0.5, 0, 0, 0, 1);
    m.multiply(vc.projectionMatrix).multiply(vc.matrixWorldInverse);

    // Oblique near plane = the floor, so anything below the floor is clipped out of the reflection
    this._plane.setFromNormalAndCoplanarPoint(n, ORIGIN);
    this._plane.applyMatrix4(vc.matrixWorldInverse);
    const c = this._clip.set(this._plane.normal.x, this._plane.normal.y, this._plane.normal.z, this._plane.constant);
    const p = vc.projectionMatrix.elements;
    const q = this._q.set(
      (Math.sign(c.x) + p[8]) / p[0],
      (Math.sign(c.y) + p[9]) / p[5],
      -1,
      (1 + p[10]) / p[14]
    );
    c.multiplyScalar(2 / c.dot(q));
    p[2] = c.x;
    p[6] = c.y;
    p[10] = c.z + 1 - 0.003;
    p[14] = c.w;

    // Render only what's on the REFLECT layer (the avatar's body + the lights it needs) on an
    // empty background: the rest of the world is "digital" and doesn't reflect in the glass.
    const r = this.renderer;
    const prevTarget = r.getRenderTarget();
    const prevXr = r.xr.enabled;
    const prevBg = this.scene.background;
    const prevClear = r.getClearColor(this._clearColor ??= new THREE.Color());
    const prevAlpha = r.getClearAlpha();
    r.xr.enabled = false;
    this.scene.background = null;
    vc.layers.set(REFLECT_LAYER);
    r.setClearColor(0x000000, 0);
    for (const mat of this.hide) mat.visible = false;
    r.setRenderTarget(this.target);
    r.clear();
    r.render(this.scene, vc);
    for (const mat of this.hide) mat.visible = true;
    r.setClearColor(prevClear, prevAlpha);
    this.scene.background = prevBg;
    r.xr.enabled = prevXr;
    r.setRenderTarget(prevTarget);
  }
}

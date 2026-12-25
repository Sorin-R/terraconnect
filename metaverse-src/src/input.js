// Keyboard, mouse-drag camera, wheel zoom, touch joystick and tap detection.
export class Input {
  constructor(canvas, joystickEl, knobEl) {
    this.keys = new Set();
    this.joy = { x: 0, y: 0 };
    this.look = { dx: 0, dy: 0 };
    this.zoom = 0;
    this.enabled = true;
    this.onInteract = null;
    this.onTap = null;           // (clientX, clientY) for a click/tap without drag
    this.lastLookAt = -1e9;      // performance.now() of the last manual camera drag

    addEventListener('keydown', (e) => {
      if (!this.enabled) return;
      if (e.target instanceof HTMLInputElement || e.target instanceof HTMLTextAreaElement
          || e.target instanceof HTMLSelectElement || e.target?.isContentEditable) return;
      const k = e.key.toLowerCase();
      if (k === ' ' && e.target instanceof HTMLButtonElement) return;
      if (['arrowup', 'arrowdown', 'arrowleft', 'arrowright', ' '].includes(k)) e.preventDefault();
      if (k === 'e' && !e.repeat) this.onInteract?.();
      if (k === ' ' && !e.repeat) this.onJump?.();
      if (k === 'm' && !e.repeat) this.onMute?.();
      if (/^[1-6]$/.test(k) && !e.repeat) this.onEmote?.(Number(k));
      this.keys.add(k);
    });
    addEventListener('keyup', (e) => this.keys.delete(e.key.toLowerCase()));
    addEventListener('blur', () => this.keys.clear());

    // Camera drag + tap (mouse or touch outside the joystick)
    const drags = new Map();
    canvas.addEventListener('pointerdown', (e) => {
      drags.set(e.pointerId, { x: e.clientX, y: e.clientY, sx: e.clientX, sy: e.clientY, moved: 0 });
      try { canvas.setPointerCapture(e.pointerId); } catch { /* pointer already gone */ }
    });
    // Two fingers on the view = pinch to zoom (instead of looking around)
    let pinchDist = null;
    const pinchSpan = () => {
      const [a, b] = [...drags.values()];
      return Math.hypot(a.x - b.x, a.y - b.y);
    };
    canvas.addEventListener('pointermove', (e) => {
      const d = drags.get(e.pointerId);
      if (!d || !this.enabled) return;
      const dx = e.clientX - d.x, dy = e.clientY - d.y;
      d.x = e.clientX; d.y = e.clientY;
      d.moved += Math.abs(dx) + Math.abs(dy);
      if (drags.size >= 2) {
        const span = pinchSpan();
        // Fingers apart → zoom in. About 3× the old rate: a normal pinch covers most of the zoom range.
        if (pinchDist != null) this.zoom += (pinchDist - span) * 0.1;
        pinchDist = span;
        return;
      }
      if (d.moved > 6) {
        this.look.dx += dx;
        this.look.dy += dy;
        this.lastLookAt = performance.now();
      }
    });
    let pinched = false; // true from the moment a second finger lands until every finger is lifted
    canvas.addEventListener('pointerdown', () => { if (drags.size >= 2) pinched = true; });
    const release = (e, allowTap) => {
      const d = drags.get(e.pointerId);
      drags.delete(e.pointerId);
      if (drags.size < 2) pinchDist = null;
      // Fingers lifting at the end of a pinch aren't taps
      if (allowTap && d && d.moved <= 6 && !pinched && this.enabled) this.onTap?.(e.clientX, e.clientY);
      if (drags.size === 0) pinched = false;
    };
    canvas.addEventListener('pointerup', (e) => release(e, true));
    canvas.addEventListener('pointercancel', (e) => release(e, false));
    canvas.addEventListener('lostpointercapture', (e) => release(e, false));
    addEventListener('blur', () => { drags.clear(); pinchDist = null; pinched = false; });
    canvas.addEventListener('wheel', (e) => { e.preventDefault(); this.zoom += Math.sign(e.deltaY); }, { passive: false });

    // Joystick
    const isTouch = matchMedia('(pointer: coarse)').matches;
    if (isTouch) {
      joystickEl.hidden = false;
      document.body.classList.add('has-joystick');
      let id = null;
      const R = 48;
      const move = (e) => {
        const r = joystickEl.getBoundingClientRect();
        let x = e.clientX - (r.left + r.width / 2);
        let y = e.clientY - (r.top + r.height / 2);
        const len = Math.hypot(x, y);
        if (len > R) { x = (x / len) * R; y = (y / len) * R; }
        knobEl.style.transform = `translate(${x}px, ${y}px)`;
        this.joy.x = x / R;
        this.joy.y = -y / R;
      };
      joystickEl.addEventListener('pointerdown', (e) => { id = e.pointerId; try { joystickEl.setPointerCapture(id); } catch { /* ignore */ } move(e); });
      joystickEl.addEventListener('pointermove', (e) => { if (e.pointerId === id) move(e); });
      const release = (e) => {
        if (e.pointerId !== id) return;
        id = null;
        this.joy.x = this.joy.y = 0;
        knobEl.style.transform = '';
      };
      joystickEl.addEventListener('pointerup', release);
      joystickEl.addEventListener('pointercancel', release);
      joystickEl.addEventListener('lostpointercapture', release);
      addEventListener('blur', () => release({ pointerId: id }));
    }
  }

  /** Movement intent: x = strafe right, y = forward, both -1..1. */
  get move() {
    if (!this.enabled) return { x: 0, y: 0, run: false };
    const k = this.keys;
    let x = (k.has('d') || k.has('arrowright') ? 1 : 0) - (k.has('a') || k.has('arrowleft') ? 1 : 0);
    let y = (k.has('w') || k.has('arrowup') ? 1 : 0) - (k.has('s') || k.has('arrowdown') ? 1 : 0);
    x += this.joy.x;
    y += this.joy.y;
    const len = Math.hypot(x, y);
    if (len > 1) { x /= len; y /= len; }
    const joyLen = Math.hypot(this.joy.x, this.joy.y);
    return { x, y, run: k.has('shift') || joyLen > 0.92 };
  }

  consumeLook() { const l = { ...this.look }; this.look.dx = this.look.dy = 0; return l; }
  consumeZoom() { const z = this.zoom; this.zoom = 0; return z; }
}

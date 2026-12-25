// All sound is synthesised with Web Audio, so there are no audio files to download.
// The context is created on the first user gesture (the Enter button), as browsers require.
export class Sound {
  constructor() {
    this.ctx = null;
    this.enabled = true;
    this.lastStep = 0;
  }

  start() {
    if (this.ctx) return;
    const AC = window.AudioContext || window.webkitAudioContext;
    if (!AC) return;
    try { this.ctx = new AC(); }
    catch { return; } // Keep the hub usable if the browser blocks audio.
    const ctx = this.ctx;
    this.master = ctx.createGain();
    this.master.gain.value = this.enabled ? 1 : 0;
    this.master.connect(ctx.destination);
    this.sfx = ctx.createGain();
    this.sfx.gain.value = 0.35;
    this.sfx.connect(this.master);
    this.ambient();
  }

  setEnabled(on) {
    this.enabled = on;
    if (!this.ctx) return;
    if (on && this.ctx.state === 'suspended') this.ctx.resume().catch(() => {});
    this.master.gain.setTargetAtTime(on ? 1 : 0, this.ctx.currentTime, 0.15);
  }

  /** Slow, quiet synth pad + filtered air: a calm "digital city at night" bed. */
  ambient() {
    const ctx = this.ctx;
    const bus = ctx.createGain();
    bus.gain.value = 0;
    bus.gain.setTargetAtTime(0.055, ctx.currentTime, 3);
    const filter = ctx.createBiquadFilter();
    filter.type = 'lowpass';
    filter.frequency.value = 900;
    filter.Q.value = 0.7;
    filter.connect(bus);
    bus.connect(this.master);

    // A-minor-ish chord, each voice slightly detuned pair for movement
    for (const f of [110, 164.81, 220, 261.63, 329.63]) {
      for (const d of [-4, 4]) {
        const o = ctx.createOscillator();
        o.type = f < 200 ? 'sine' : 'triangle';
        o.frequency.value = f;
        o.detune.value = d;
        const g = ctx.createGain();
        g.gain.value = f < 200 ? 0.5 : 0.18;
        o.connect(g).connect(filter);
        o.start();
      }
    }
    // Slow filter sweep
    const lfo = ctx.createOscillator();
    lfo.frequency.value = 0.05;
    const lfoGain = ctx.createGain();
    lfoGain.gain.value = 450;
    lfo.connect(lfoGain).connect(filter.frequency);
    lfo.start();

    // Air: looping filtered noise
    const noise = ctx.createBufferSource();
    noise.buffer = this.noiseBuffer(2);
    noise.loop = true;
    const nf = ctx.createBiquadFilter();
    nf.type = 'bandpass';
    nf.frequency.value = 500;
    nf.Q.value = 0.4;
    const ng = ctx.createGain();
    ng.gain.value = 0.12;
    noise.connect(nf).connect(ng).connect(bus);
    noise.start();
  }

  noiseBuffer(seconds) {
    const ctx = this.ctx;
    const buf = ctx.createBuffer(1, ctx.sampleRate * seconds, ctx.sampleRate);
    const d = buf.getChannelData(0);
    for (let i = 0; i < d.length; i++) d[i] = Math.random() * 2 - 1;
    return buf;
  }

  tone(freq, to, dur, type = 'sine', vol = 0.5, delay = 0) {
    if (!this.ctx || !this.enabled) return;
    const ctx = this.ctx;
    const t = ctx.currentTime + delay;
    const o = ctx.createOscillator();
    o.type = type;
    o.frequency.setValueAtTime(freq, t);
    o.frequency.exponentialRampToValueAtTime(to, t + dur);
    const g = ctx.createGain();
    g.gain.setValueAtTime(0.0001, t);
    g.gain.exponentialRampToValueAtTime(vol, t + 0.015);
    g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
    o.connect(g).connect(this.sfx);
    o.start(t);
    o.stop(t + dur + 0.05);
  }

  noiseBurst(dur, freq, vol, q = 1) {
    if (!this.ctx || !this.enabled) return;
    const ctx = this.ctx;
    const t = ctx.currentTime;
    const src = ctx.createBufferSource();
    src.buffer = this.noiseBuffer(dur + 0.05);
    const f = ctx.createBiquadFilter();
    f.type = 'bandpass';
    f.frequency.value = freq;
    f.Q.value = q;
    const g = ctx.createGain();
    g.gain.setValueAtTime(vol, t);
    g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
    src.connect(f).connect(g).connect(this.sfx);
    src.start(t);
  }

  open() { this.tone(520, 880, 0.18, 'sine', 0.35); this.tone(880, 1320, 0.14, 'sine', 0.18, 0.06); }
  close() { this.tone(700, 420, 0.16, 'sine', 0.25); }
  near() { this.tone(1200, 1500, 0.08, 'sine', 0.12); }
  portal() { this.noiseBurst(0.6, 900, 0.5, 0.5); this.tone(220, 880, 0.55, 'triangle', 0.3); }
  jump() { this.tone(300, 600, 0.15, 'triangle', 0.25); }
  land() { this.noiseBurst(0.08, 180, 0.5, 1.2); }
  emote() { this.tone(660, 990, 0.12, 'sine', 0.2); this.tone(990, 1320, 0.12, 'sine', 0.16, 0.09); }

  /** Soft footstep, rate-limited; call on each step of the walk cycle. */
  step(running) {
    if (!this.ctx || !this.enabled) return;
    const now = this.ctx.currentTime;
    if (now - this.lastStep < 0.18) return;
    this.lastStep = now;
    this.noiseBurst(0.07, running ? 260 : 200, running ? 0.35 : 0.22, 1.5);
  }
}

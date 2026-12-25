// Visitor preferences, remembered in localStorage (nothing leaves the browser).
const KEY = 'tc3d.settings.v1';

export const COLORS = ['#2f6bff', '#06b6d4', '#22c55e', '#facc15', '#f97316', '#ef4444', '#ec4899', '#a855f7', '#ffffff'];
export const QUALITY = ['auto', 'high', 'medium', 'low'];
export const FIGURES = ['m', 'f']; // man, woman

const defaults = {
  name: '',
  color: COLORS[0],
  figure: 'm',
  skin: 0,           // index into SKIN_TONES (humanAvatar.js)
  quality: 'auto',
  sound: true,
};

export function loadSettings() {
  try {
    const saved = JSON.parse(localStorage.getItem(KEY) || '{}');
    const s = { ...defaults };
    for (const key of Object.keys(defaults)) {
      if (typeof saved?.[key] === typeof defaults[key]) s[key] = saved[key];
    }
    if (!COLORS.includes(s.color)) s.color = defaults.color;
    if (!QUALITY.includes(s.quality)) s.quality = defaults.quality;
    if (!FIGURES.includes(s.figure)) s.figure = defaults.figure;
    if (!(Number.isInteger(s.skin) && s.skin >= 0 && s.skin <= 5)) s.skin = defaults.skin;
    s.name = [...s.name.replace(/[^\p{L}\p{N} .'_-]/gu, '')].slice(0, 20).join('');
    return s;
  } catch {
    return { ...defaults };
  }
}

export function saveSettings(s) {
  try { localStorage.setItem(KEY, JSON.stringify(s)); } catch { /* private mode: ignore */ }
}

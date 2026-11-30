/*
 * Test visitor for the multiplayer server: walks a circle in the hub, waves and says hello.
 * Usage: node bot.js [ws://localhost:8787] [name] [seconds] [m|f]
 */
import WebSocket from 'ws';

const url = process.argv[2] || 'ws://localhost:8787';
const name = process.argv[3] || 'Test Bot';
const seconds = Number(process.argv[4]) || 120;
const ws = new WebSocket(url, { origin: 'http://localhost:8000' });
let t = 0;
const pos = () => {
  // A 10 m circle around the hub's centre: the hub floor is a 20 m-radius disc at (0, 0)
  const a = t * 0.3;
  return { x: Math.sin(a) * 10, z: Math.cos(a) * 10, y: 0, h: a + Math.PI / 2, s: 3, zone: 'hub' };
};

ws.on('open', () => {
  ws.send(JSON.stringify({ t: 'hello', name, color: '#22c55e', figure: process.argv[5] === 'f' ? 'f' : 'm', ...pos() }));
  const iv = setInterval(() => { t += 0.1; ws.send(JSON.stringify({ t: 's', ...pos() })); }, 100);
  setTimeout(() => ws.send(JSON.stringify({ t: 'chat', text: `Hi! I'm ${name}, walking around the hub.` })), 1500);
  setInterval(() => ws.send(JSON.stringify({ t: 'emote', e: 'wave' })), 9000);
  setTimeout(() => { clearInterval(iv); ws.close(); process.exit(0); }, seconds * 1000);
});
ws.on('message', (d) => {
  const m = JSON.parse(d);
  if (m.t !== 'st') console.log(name, '<-', JSON.stringify(m).slice(0, 160));
});
ws.on('error', (e) => { console.error('bot error', e.message); process.exit(1); });

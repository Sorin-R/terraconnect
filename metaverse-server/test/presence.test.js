import test, { after, before } from 'node:test';
import assert from 'node:assert/strict';
import { once } from 'node:events';
import { setTimeout as delay } from 'node:timers/promises';
import WebSocket from 'ws';

process.env.MAX_PER_INSTANCE = '2';
process.env.ALLOWED_ORIGINS = '';
process.env.NODE_ENV = 'production';
const { allowedOrigin, server } = await import('../server.js');
const origin = 'https://terraconnect.co.uk';
let host;
before(async () => {
  server.listen(0, '127.0.0.1');
  await once(server, 'listening');
  host = '127.0.0.1:' + server.address().port;
});
after(() => server.close());

async function connect(t) {
  const ws = new WebSocket('ws://' + host, { origin });
  t.after(() => ws.terminate());
  await once(ws, 'open');
  return ws;
}

function receive(ws, type) {
  return new Promise((resolve, reject) => {
    const timer = setTimeout(() => reject(new Error('Expected ' + type)), 3000);
    function listen(data) {
      const message = JSON.parse(data);
      if (message.t !== type) return;
      clearTimeout(timer);
      ws.off('message', listen);
      resolve(message);
    }
    ws.on('message', listen);
  });
}

async function join(ws, fields = {}) {
  const welcome = receive(ws, 'welcome');
  ws.send(JSON.stringify({ t: 'hello', ...fields }));
  return welcome;
}

test('production origin defaults exclude unconfigured sites and local development', () => {
  assert.equal(allowedOrigin(origin), true);
  for (const value of [undefined, 'null', 'http://localhost:8000', 'https://example.org']) {
    assert.equal(allowedOrigin(value), false);
  }
});

test('concurrent sockets take slots only on hello, release empty instances, and relay validated data', async (t) => {
  const [first, second, third, pending] = await Promise.all(Array.from({ length: 4 }, () => connect(t)));
  const health = async () => (await fetch('http://' + host)).json();
  assert.deepEqual(await health(), { ok: true, online: 0, instances: 0 });
  const a = await join(first, { name: '  Ada  A. ', color: 'unknown', skin: 2, figure: 'f', x: 800 });
  const b = await join(second, { name: null });
  const c = await join(third);
  assert.equal(a.instance, b.instance);
  assert.notEqual(a.instance, c.instance);
  assert.equal(b.players.length, 1);
  assert.deepEqual(b.players[0], {
    id: a.id, name: 'Ada A.', figure: 'f', skin: 2, color: '#2f6bff', st: [a.id, 500, 0, 0, 0, 0, 'hub'],
  });
  assert.equal(c.players.length, 0);
  assert.deepEqual(await health(), { ok: true, online: 3, instances: 2 });
  const profile = receive(second, 'profile');
  first.send(JSON.stringify({ t: 'profile', name: {}, color: '#ffffff' }));
  assert.equal((await profile).name, 'Ada A.');
  const chat = receive(second, 'chat');
  first.send(JSON.stringify({ t: 'chat', text: [] }));
  first.send(JSON.stringify({ t: 'chat', text: '  Hello\nthere!  ' }));
  assert.equal((await chat).text, 'Hello there!');
  const leave = receive(second, 'leave');
  first.close();
  assert.equal((await leave).id, a.id);
  await Promise.all([second, third].map((client) => {
    client.close();
    return once(client, 'close');
  }));
  // Wait for the server side of the closing handshake too.
  for (let i = 0; i < 100 && (await health()).online; i++) await delay(10);
  assert.equal((await health()).instances, 0);
  // A socket waiting to join must never retain a deleted instance.
  const last = await join(pending);
  assert.equal(last.players.length, 0);
  assert.deepEqual(await health(), { ok: true, online: 1, instances: 1 });
});

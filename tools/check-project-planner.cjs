'use strict';
const assert = require('node:assert/strict');
const estimate = require('../scripts/project-planner.js');
const flow = {volume:600, minutes:5, rate:24, setup:3000, monthly:150};
assert.deepEqual(estimate('automation', flow),
    {hours:50, cost:4800, net:9600, roi:200, payback:3000 / 1050});
assert.equal(estimate('automation', {...flow, minutes:2}).net, 960);
assert.equal(estimate('automation', {...flow, monthly:1200}).payback, null);
assert.equal(estimate('automation', {...flow, monthly:0, setup:0}).roi, null);
assert.equal(estimate('automation', {...flow, setup:0}).payback, 0);
const chat = {volume:1000, minutes:6, rate:25, share:40, setup:2000, monthly:120, unit:0.08};
assert.equal(estimate('chatbot', chat).net, 7600);
assert.equal(estimate('chatbot', {...chat, share:0}).net, -4400);
assert.equal(estimate('chatbot', {...chat, share:100}).hours, 100);
assert.deepEqual(estimate('app',{design:4, build:18, integration:6, qa:4, rate:500, extras:150, monthly:100}),
    {days:32, build:16150, annual:1200, year:17350});
assert.deepEqual(estimate('website',{layouts:4, perLayout:1.5, integration:2, qa:2, rate:450, extras:200, monthly:50}),
    {days:10, build:4700, annual:600, year:5300});
console.log('Four calculators and ten numerical checks passed');

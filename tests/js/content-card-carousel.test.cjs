const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function carousel(count) {
  const cards = Array.from({length: count}, () => ({attributes: {}, setAttribute(name, value) {this.attributes[name] = value;}}));
  const events = {};
  const node = (name) => ({hidden: true, addEventListener: (type, callback) => { events[`${name}:${type}`] = callback; }});
  const controls = node('controls'), panel = node('panel'), previous = node('previous'), next = node('next'), status = {};
  const track = {style: {}};
  const nodes = {'[data-content-card-track]': track, '[data-content-card-controls]': controls, '.content-card-carousel-panel': panel, '[data-content-card-prev]': previous, '[data-content-card-next]': next, '[data-content-card-status]': status};
  return {cards, controls, status, events, track, setAttribute() {}, querySelectorAll: () => cards, querySelector: (selector) => nodes[selector]};
}

const first = carousel(3), second = carousel(2), single = carousel(1), empty = carousel(0);
const document = {querySelector: () => null, querySelectorAll: selector => selector === '[data-content-card-carousel]' ? [first, second, single, empty] : []};
vm.runInNewContext(fs.readFileSync('public/customizer/site.js', 'utf8'), {document});
assert.deepEqual(first.cards.map(card => card.inert), [false, true, true]);
assert.equal(first.status.textContent, '01 / 03');
first.events['next:click']();
assert.deepEqual(first.cards.map(card => card.inert), [true, false, true]);
assert.equal(first.track.style.transform, 'translateX(-100%)');
assert.deepEqual(second.cards.map(card => card.inert), [false, true]);
assert.equal(second.track.style.transform, 'translateX(-0%)');
first.events['next:click'](); first.events['next:click']();
assert.equal(first.cards[0].inert, false);
first.events['previous:click']();
assert.equal(first.cards[2].inert, false);
assert.equal(first.track.style.transform, 'translateX(-200%)');
let prevented = false;
first.events['panel:keydown']({key: 'ArrowRight', preventDefault: () => {prevented = true;}});
assert.equal(prevented, true);
assert.equal(first.cards[0].inert, false);
assert.equal(first.cards[1].attributes['aria-hidden'], 'true');
assert.equal(single.cards[0].inert, false);
assert.equal(empty.controls.hidden, true);
console.log('Carousel initial state, arrows, wraparound, keyboard and instance isolation passed.');

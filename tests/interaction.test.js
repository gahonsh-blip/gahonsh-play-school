const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

class MockElement {
  constructor() {
    this.attributes = new Map();
    this.listeners = new Map();
    this.hidden = false;
    this.textContent = '';
    this.classList = {
      values: new Set(),
      toggle(name, force) {
        if (force) this.values.add(name);
        else this.values.delete(name);
      },
      add(name) {
        this.values.add(name);
      },
      remove(name) {
        this.values.delete(name);
      },
    };
  }

  addEventListener(name, callback) {
    this.listeners.set(name, callback);
  }

  setAttribute(name, value) {
    this.attributes.set(name, value);
  }

  getAttribute(name) {
    return this.attributes.get(name) ?? null;
  }

  click() {
    this.listeners.get('click')?.({ target: this });
  }
}

test('menu, carousel pause/navigation, language preference, and print controls work', () => {
  const projectRoot = path.resolve(__dirname, '..');
  const source = fs.readFileSync(path.join(projectRoot, 'website/wordpress-theme/assets/site.js'), 'utf8');
  const navToggle = new MockElement();
  navToggle.setAttribute('aria-expanded', 'false');
  const navigation = new MockElement();
  const slides = [new MockElement(), new MockElement(), new MockElement()];
  const previous = new MockElement();
  const next = new MockElement();
  const pause = new MockElement();
  const status = new MockElement();
  let printCalls = 0;
  let schedulePrintCalls = 0;
  let activeTimer = null;
  let nextTimerId = 0;
  let cookie = '';

  const carousel = new MockElement();
  carousel.dataset = { carouselKind: 'photos' };
  carousel.querySelectorAll = () => slides;
  carousel.querySelector = (selector) => ({
    '[data-carousel-status]': status,
    '[data-carousel-prev]': previous,
    '[data-carousel-next]': next,
    '[data-carousel-toggle]': pause,
  })[selector] ?? null;
  const printButton = new MockElement();
  const scheduleButton = new MockElement();
  const document = {
    documentElement: { lang: 'hi-IN' },
    querySelector(selector) {
      return {
        '.nav-toggle': navToggle,
        '#primary-navigation': navigation,
        '[data-print-form]': printButton,
        '[data-print-schedule]': scheduleButton,
      }[selector] ?? null;
    },
    querySelectorAll(selector) {
      return selector === '[data-carousel]' ? [carousel] : [];
    },
    set cookie(value) {
      cookie = value;
    },
    get cookie() {
      return cookie;
    },
  };
  const window = {
    matchMedia: () => ({ matches: false }),
    setInterval: () => {
      activeTimer = ++nextTimerId;
      return activeTimer;
    },
    clearInterval: (timerId) => {
      if (activeTimer === timerId) activeTimer = null;
    },
    print: () => {
      printCalls += 1;
      if (document.body.classList.values.has('printing-schedule')) schedulePrintCalls += 1;
    },
    addEventListener(name, callback) {
      if (!this.listeners) this.listeners = new Map();
      this.listeners.set(name, callback);
    },
  };
  document.body = new MockElement();

  vm.runInNewContext(source, { document, window, location: { protocol: 'https:' } });

  assert.match(cookie, /gahonsh_lang=hi/);
  navToggle.click();
  assert.equal(navToggle.getAttribute('aria-expanded'), 'true');
  assert.equal(navigation.classList.values.has('is-open'), true);

  assert.equal(slides[0].hidden, false);
  assert.equal(slides[1].hidden, true);
  assert.equal(status.textContent, '1 / 3');
  assert.notEqual(activeTimer, null);

  pause.click();
  assert.equal(pause.getAttribute('aria-pressed'), 'true');
  assert.equal(pause.getAttribute('aria-label'), 'फोटो स्लाइडशो चलाएँ');
  assert.equal(activeTimer, null);
  next.click();
  assert.equal(slides[0].hidden, true);
  assert.equal(slides[1].hidden, false);
  assert.equal(status.textContent, '2 / 3');
  assert.equal(activeTimer, null);

  pause.click();
  assert.equal(pause.getAttribute('aria-pressed'), 'false');
  assert.notEqual(activeTimer, null);
  printButton.click();
  assert.equal(printCalls, 1);
  scheduleButton.click();
  assert.equal(schedulePrintCalls, 1);
  assert.equal(document.body.classList.values.has('printing-schedule'), true);
  window.listeners.get('afterprint')();
  assert.equal(document.body.classList.values.has('printing-schedule'), false);
});

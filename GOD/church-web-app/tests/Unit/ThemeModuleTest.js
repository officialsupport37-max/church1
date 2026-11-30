'use strict';

/**
 * Unit tests for ThemeModule.
 *
 * Tests: getPreferred(), apply(), toggle()
 */

// ---- Inline ThemeModule (mirrors public/assets/js/app.js) ----
function makeThemeModule(documentRoot, mockLocalStorage, mockMatchMedia) {
  function getPreferred() {
    const stored = mockLocalStorage.getItem('theme');
    if (stored === 'light' || stored === 'dark') return stored;
    return mockMatchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function apply(theme) {
    documentRoot.setAttribute('data-theme', theme);
    mockLocalStorage.setItem('theme', theme);
  }

  function toggle() {
    const current = documentRoot.getAttribute('data-theme') || getPreferred();
    apply(current === 'dark' ? 'light' : 'dark');
  }

  return { getPreferred, apply, toggle };
}

function makeLocalStorage(initial) {
  const store = Object.assign({}, initial || {});
  return {
    getItem: (k) => (k in store ? store[k] : null),
    setItem: (k, v) => { store[k] = v; },
    removeItem: (k) => { delete store[k]; },
  };
}

function makeMatchMedia(prefersDark) {
  return () => ({ matches: !!prefersDark });
}

// ---- getPreferred() ----
describe('ThemeModule.getPreferred()', () => {
  test('returns stored value when localStorage has "light"', () => {
    const ls = makeLocalStorage({ theme: 'light' });
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    expect(tm.getPreferred()).toBe('light');
  });

  test('returns stored value when localStorage has "dark"', () => {
    const ls = makeLocalStorage({ theme: 'dark' });
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    expect(tm.getPreferred()).toBe('dark');
  });

  test('returns "dark" from OS preference when no stored value', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(true));
    expect(tm.getPreferred()).toBe('dark');
  });

  test('returns "light" from OS preference when no stored value and OS is light', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    expect(tm.getPreferred()).toBe('light');
  });
});

// ---- apply() ----
describe('ThemeModule.apply()', () => {
  test('sets data-theme attribute on document root', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    tm.apply('dark');
    expect(document.documentElement.getAttribute('data-theme')).toBe('dark');
  });

  test('persists theme to localStorage', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    tm.apply('dark');
    expect(ls.getItem('theme')).toBe('dark');
  });

  test('apply("light") sets data-theme to light', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    tm.apply('dark');
    tm.apply('light');
    expect(document.documentElement.getAttribute('data-theme')).toBe('light');
    expect(ls.getItem('theme')).toBe('light');
  });
});

// ---- toggle() ----
describe('ThemeModule.toggle()', () => {
  test('switches from light to dark', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    tm.apply('light');
    tm.toggle();
    expect(document.documentElement.getAttribute('data-theme')).toBe('dark');
  });

  test('switches from dark to light', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    tm.apply('dark');
    tm.toggle();
    expect(document.documentElement.getAttribute('data-theme')).toBe('light');
  });

  test('double toggle restores original theme', () => {
    const ls = makeLocalStorage();
    const tm = makeThemeModule(document.documentElement, ls, makeMatchMedia(false));
    tm.apply('dark');
    tm.toggle();
    tm.toggle();
    expect(document.documentElement.getAttribute('data-theme')).toBe('dark');
  });
});

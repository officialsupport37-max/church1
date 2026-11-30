'use strict';

/**
 * Property-based tests for ThemeModule toggle behaviour.
 *
 * Uses Jest + fast-check.
 * Property: for any initial theme ('light' or 'dark'),
 *   calling toggle() twice restores the original theme and localStorage value.
 */

const fc = require('fast-check');

// ---- Inline ThemeModule (mirrors public/assets/js/app.js) ----
function makeThemeModule(documentRoot, mockLocalStorage) {
  function getPreferred() {
    const stored = mockLocalStorage.getItem('theme');
    if (stored === 'light' || stored === 'dark') return stored;
    return 'light'; // default in jsdom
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
  };
}

test('toggle() twice restores original theme and localStorage value', () => {
  fc.assert(
    fc.property(
      fc.constantFrom('light', 'dark'),
      (initialTheme) => {
        const ls = makeLocalStorage();
        const tm = makeThemeModule(document.documentElement, ls);

        tm.apply(initialTheme);
        tm.toggle();
        tm.toggle();

        expect(document.documentElement.getAttribute('data-theme')).toBe(initialTheme);
        expect(ls.getItem('theme')).toBe(initialTheme);
      }
    ),
    { numRuns: 100 }
  );
});

test('toggle() switches from light to dark', () => {
  fc.assert(
    fc.property(
      fc.constant('light'),
      (initialTheme) => {
        const ls = makeLocalStorage();
        const tm = makeThemeModule(document.documentElement, ls);
        tm.apply(initialTheme);
        tm.toggle();

        expect(document.documentElement.getAttribute('data-theme')).toBe('dark');
        expect(ls.getItem('theme')).toBe('dark');
      }
    ),
    { numRuns: 100 }
  );
});

test('toggle() switches from dark to light', () => {
  fc.assert(
    fc.property(
      fc.constant('dark'),
      (initialTheme) => {
        const ls = makeLocalStorage();
        const tm = makeThemeModule(document.documentElement, ls);
        tm.apply(initialTheme);
        tm.toggle();

        expect(document.documentElement.getAttribute('data-theme')).toBe('light');
        expect(ls.getItem('theme')).toBe('light');
      }
    ),
    { numRuns: 100 }
  );
});

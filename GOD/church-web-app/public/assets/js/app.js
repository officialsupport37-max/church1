/**
 * app.js — Church Web App Frontend JavaScript
 *
 * Modules:
 *  - ThemeModule  : dark/light theme toggle with localStorage persistence
 *  - ajaxPost     : CSRF-aware fetch helper for POST requests
 *  - Lightbox     : full-screen image overlay triggered by .lightbox-trigger
 */

'use strict';

/* ============================================================
   ThemeModule
   ============================================================ */
const ThemeModule = (() => {
  /**
   * Returns the user's preferred theme.
   * Priority: localStorage → OS preference → 'light'
   * @returns {'light'|'dark'}
   */
  function getPreferred() {
    const stored = localStorage.getItem('theme');
    if (stored === 'light' || stored === 'dark') {
      return stored;
    }
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  /**
   * Applies a theme to the document root and persists it.
   * Updates the toggle button icon to reflect the active theme.
   * @param {'light'|'dark'} theme
   */
  function apply(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);

    // Update toggle button icon/label
    const btn = document.getElementById('theme-toggle');
    if (btn) {
      if (theme === 'dark') {
        btn.innerHTML = '&#9728;'; // ☀ sun icon — click to switch to light
        btn.setAttribute('aria-label', 'Switch to light mode');
        btn.setAttribute('title', 'Switch to light mode');
      } else {
        btn.innerHTML = '&#9790;'; // ☾ moon icon — click to switch to dark
        btn.setAttribute('aria-label', 'Switch to dark mode');
        btn.setAttribute('title', 'Switch to dark mode');
      }
    }
  }

  /**
   * Reads the current theme and switches to the opposite.
   */
  function toggle() {
    const current = document.documentElement.getAttribute('data-theme') || getPreferred();
    apply(current === 'dark' ? 'light' : 'dark');
  }

  /**
   * Initialises the theme module.
   * Applies the preferred theme and attaches the toggle button listener.
   * Safe to call before or after DOMContentLoaded.
   */
  function init() {
    const run = () => {
      apply(getPreferred());

      const btn = document.getElementById('theme-toggle');
      if (btn) {
        btn.addEventListener('click', toggle);
      }
    };

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', run);
    } else {
      run();
    }
  }

  // Public API
  return { getPreferred, apply, toggle, init };
})();

/* ============================================================
   AJAX Helper
   ============================================================ */

/**
 * Sends a POST request with a JSON body and CSRF token header.
 *
 * The CSRF token is read from <meta name="csrf-token" content="..."> in the
 * document head. If the meta tag is absent the request is still sent (the
 * server will reject it if CSRF validation is enforced).
 *
 * @param {string} url   - Endpoint URL
 * @param {object} data  - Plain object to serialise as JSON
 * @returns {Promise<any>} Parsed JSON response body
 * @throws {Error} On network failure or non-2xx HTTP status
 */
async function ajaxPost(url, data) {
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfToken = csrfMeta ? csrfMeta.content : '';

  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-Token': csrfToken,
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    let message = `HTTP error ${response.status}`;
    try {
      const err = await response.json();
      if (err && err.message) message = err.message;
    } catch (_) {
      // ignore JSON parse errors on error responses
    }
    throw new Error(message);
  }

  return response.json();
}

/* ============================================================
   Lightbox Module
   ============================================================ */
const Lightbox = (() => {
  let overlay = null;
  let imgEl = null;
  let closeBtn = null;

  /** Build the overlay DOM once and append to body. */
  function buildOverlay() {
    if (overlay) return;

    overlay = document.createElement('div');
    overlay.id = 'lightbox-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Image lightbox');

    closeBtn = document.createElement('button');
    closeBtn.id = 'lightbox-close';
    closeBtn.innerHTML = '&times;';
    closeBtn.setAttribute('aria-label', 'Close lightbox');
    closeBtn.setAttribute('type', 'button');

    imgEl = document.createElement('img');
    imgEl.alt = '';

    overlay.appendChild(closeBtn);
    overlay.appendChild(imgEl);
    document.body.appendChild(overlay);

    // Close on overlay background click (not on the image itself)
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay || e.target === closeBtn) {
        close();
      }
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.classList.contains('active')) {
        close();
      }
    });
  }

  /** Open the lightbox with the given image src and alt text. */
  function open(src, alt) {
    buildOverlay();
    imgEl.src = src;
    imgEl.alt = alt || '';
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden'; // prevent background scroll
    closeBtn.focus();
  }

  /** Close the lightbox. */
  function close() {
    if (!overlay) return;
    overlay.classList.remove('active');
    imgEl.src = '';
    document.body.style.overflow = '';
  }

  /**
   * Attach click listeners to all .lightbox-trigger elements.
   * Uses event delegation on document so dynamically added images also work.
   */
  function init() {
    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('.lightbox-trigger');
      if (!trigger) return;
      e.preventDefault();

      const src = trigger.dataset.lightboxSrc || trigger.src || trigger.href || '';
      const alt = trigger.dataset.lightboxAlt || trigger.alt || trigger.title || '';
      if (src) open(src, alt);
    });
  }

  return { init, open, close };
})();

/* ============================================================
   Bootstrap-compatible AJAX form helpers
   ============================================================ */

/**
 * Wires up an AJAX form submission.
 * Expects the form to have data-ajax-url attribute (or uses form action).
 * Shows inline feedback in elements with .form-feedback class inside the form.
 *
 * @param {HTMLFormElement} form
 */
function initAjaxForm(form) {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const url = form.dataset.ajaxUrl || form.action;
    const feedbackEl = form.querySelector('.form-feedback');
    const submitBtn = form.querySelector('[type="submit"]');

    // Collect form data as plain object
    const formData = new FormData(form);
    const data = {};
    formData.forEach((value, key) => { data[key] = value; });

    // Disable submit button during request
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.dataset.originalText = submitBtn.textContent;
      submitBtn.textContent = 'Sending…';
    }

    // Clear previous feedback
    if (feedbackEl) {
      feedbackEl.textContent = '';
      feedbackEl.className = 'form-feedback';
    }

    try {
      const result = await ajaxPost(url, data);
      if (feedbackEl) {
        feedbackEl.textContent = result.message || 'Submitted successfully.';
        feedbackEl.classList.add('text-success');
      }
      form.reset();
    } catch (err) {
      if (feedbackEl) {
        feedbackEl.textContent = err.message || 'An error occurred. Please try again.';
        feedbackEl.classList.add('text-danger');
      }
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = submitBtn.dataset.originalText || 'Submit';
      }
    }
  });
}

/* ============================================================
   Initialisation
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Theme
  ThemeModule.init();

  // 2. Lightbox
  Lightbox.init();

  // 3. AJAX forms (contact, giving)
  document.querySelectorAll('form[data-ajax]').forEach(initAjaxForm);
});

// Expose ThemeModule globally so inline onclick handlers can call it if needed
window.ThemeModule = ThemeModule;
window.ajaxPost = ajaxPost;
window.Lightbox = Lightbox;

/* ============================================================
   postJson — named alias required by spec (task 7.5)
   Signature: postJson(url, data, csrfToken)
   When csrfToken is provided it takes precedence over the meta tag.
   ============================================================ */

/**
 * Sends a POST request with a JSON body and CSRF token header.
 *
 * @param {string} url        - Endpoint URL
 * @param {object} data       - Plain object to serialise as JSON
 * @param {string} [csrfToken] - Optional CSRF token; falls back to meta tag
 * @returns {Promise<any>} Parsed JSON response body
 * @throws {Error} On network failure or non-2xx HTTP status
 */
async function postJson(url, data, csrfToken) {
  if (!csrfToken) {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    csrfToken = csrfMeta ? csrfMeta.content : '';
  }

  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-Token': csrfToken,
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    let message = `HTTP error ${response.status}`;
    try {
      const err = await response.json();
      if (err && err.message) message = err.message;
    } catch (_) {
      // ignore JSON parse errors on error responses
    }
    throw new Error(message);
  }

  return response.json();
}

window.postJson = postJson;

// CommonJS export for testing environments (Node / Jest)
if (typeof module !== 'undefined') {
  module.exports = { ThemeModule };
}

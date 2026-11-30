/**
 * admin.js — Church Web App Admin Panel JavaScript
 *
 * Features:
 *  1. Confirm-before-delete: forms with data-confirm attribute show a
 *     confirmation dialog before submitting.
 *  2. Image preview: file inputs with data-preview attribute update a
 *     matching <img> element with the selected file's data URL.
 */

'use strict';

/* ============================================================
   1. Confirm-before-delete
   ============================================================ */

/**
 * Attaches a submit listener to every form that has a [data-confirm] attribute.
 * When the form is submitted the browser's native confirm() dialog is shown
 * with the value of data-confirm as the message.  If the user cancels, the
 * submit event is prevented and the form is not submitted.
 */
function initConfirmForms() {
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var message = form.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(message)) {
        e.preventDefault();
        e.stopImmediatePropagation();
      }
    });
  });
}

/* ============================================================
   2. Image preview on file input change
   ============================================================ */

/**
 * Attaches a change listener to every file input that has a [data-preview]
 * attribute.  When a file is selected the listener reads it with FileReader
 * and sets the src of the <img> element whose id matches the data-preview
 * value.
 *
 * Example markup:
 *   <input type="file" name="photo" data-preview="photo-preview" accept="image/*">
 *   <img id="photo-preview" src="/assets/img/placeholder.svg" alt="Preview">
 */
function initImagePreviews() {
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var previewId = input.getAttribute('data-preview');
      var previewImg = document.getElementById(previewId);

      if (!previewImg) {
        return; // target element not found — silently skip
      }

      var file = input.files && input.files[0];
      if (!file) {
        return; // no file selected
      }

      // Only preview image files
      if (!file.type.startsWith('image/')) {
        return;
      }

      var reader = new FileReader();
      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.classList.add('has-image');
      };
      reader.readAsDataURL(file);
    });
  });
}

/* ============================================================
   Initialisation
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {
  initConfirmForms();
  initImagePreviews();
});

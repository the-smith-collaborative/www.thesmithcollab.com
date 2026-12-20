/* ==========================================================================
   thesmithcollab.com — Overlay / Scrim component behavior
   ==========================================================================
   Pairs with assets/css/components/overlay-scrim.css. Background gets
   `inert` while the dialog is open, not just `aria-hidden` — inert also
   blocks pointer and keyboard interaction with anything behind the
   scrim, not only its visibility to assistive tech. Body scroll is
   locked for the same reason: nothing behind the overlay should be
   reachable while it's up. Scrim-click-to-close is enabled by default;
   pass { closeOnScrimClick: false } to disable it for a dialog where
   closing without confirming is the wrong default (e.g. a destructive
   action the user must explicitly cancel or confirm).

   Usage: see assets/design instructions/first Built/smith-collaborative-
   overlay-scrim.html for a full markup example (scrim + dialog +
   trigger button with matching ids).
   ========================================================================== */

function initOverlay(config) {
  var scrim = document.getElementById(config.scrimId);
  var dialog = document.getElementById(config.dialogId);
  var trigger = document.getElementById(config.triggerId);
  var inertTarget = config.inertTargetId ? document.getElementById(config.inertTargetId) : null;
  var closeOnScrimClick = config.closeOnScrimClick !== false;
  var closeSelectors = config.closeSelectors || [];

  if (!scrim || !dialog || !trigger) return;

  var lastFocused = null;

  function open() {
    lastFocused = document.activeElement;
    scrim.classList.add('open');
    if (inertTarget) inertTarget.setAttribute('inert', '');
    document.body.style.overflow = 'hidden';
    var firstFocusable = getFocusable()[0];
    if (firstFocusable) firstFocusable.focus();
    document.addEventListener('keydown', onKeydown);
  }

  function close() {
    scrim.classList.remove('open');
    if (inertTarget) inertTarget.removeAttribute('inert');
    document.body.style.overflow = '';
    document.removeEventListener('keydown', onKeydown);
    if (lastFocused) lastFocused.focus();
  }

  function getFocusable() {
    var els = dialog.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    return Array.prototype.filter.call(els, function (el) {
      return !el.disabled && el.offsetParent !== null;
    });
  }

  function onKeydown(e) {
    if (e.key === 'Escape') { close(); return; }
    if (e.key !== 'Tab') return;
    var focusables = getFocusable();
    if (!focusables.length) return;
    var first = focusables[0], last = focusables[focusables.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  }

  trigger.addEventListener('click', open);
  closeSelectors.forEach(function (sel) {
    var el = dialog.querySelector(sel);
    if (el) el.addEventListener('click', close);
  });
  if (closeOnScrimClick) {
    scrim.addEventListener('click', function (e) {
      if (e.target === scrim) close();
    });
  }

  return { open: open, close: close };
}

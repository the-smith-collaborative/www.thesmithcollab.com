/* ==========================================================================
   thesmithcollab.com — Tabs component behavior
   ==========================================================================
   Pairs with assets/css/components/tabs.css. WAI-ARIA Tabs pattern:
   automatic activation (arrow keys switch the panel immediately —
   appropriate since switching panels here is cheap, no data fetch),
   roving tabindex, and disabled tabs skipped by arrow-key navigation
   rather than merely styled to look disabled.

   Usage: give the tablist container an id, mark tabs with
   role="tab" + aria-controls pointing at their panel's id, and call
   initTabs(containerId) once the DOM is ready. See
   assets/design instructions/first Built/smith-collaborative-tabs.html
   for a full markup example.
   ========================================================================== */

function initTabs(tablistId) {
  var tablist = document.getElementById(tablistId);
  if (!tablist) return;

  var tabs = Array.prototype.slice.call(tablist.querySelectorAll('[role="tab"]'));
  var panels = tabs.map(function (t) {
    return document.getElementById(t.getAttribute('aria-controls'));
  });

  function selectTab(tab) {
    tabs.forEach(function (t) {
      var selected = t === tab;
      t.setAttribute('aria-selected', selected ? 'true' : 'false');
      t.tabIndex = selected ? 0 : -1;
    });
    panels.forEach(function (p) {
      if (p) p.hidden = true;
    });
    var panel = document.getElementById(tab.getAttribute('aria-controls'));
    if (panel) panel.hidden = false;
  }

  function nextEnabledIndex(start, dir) {
    var idx = start;
    for (var n = 0; n < tabs.length; n++) {
      idx = (idx + dir + tabs.length) % tabs.length;
      if (!tabs[idx].disabled) return idx;
    }
    return start;
  }

  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () {
      if (!tab.disabled) selectTab(tab);
    });
    tab.addEventListener('keydown', function (e) {
      var idx;
      if (e.key === 'ArrowRight') { idx = nextEnabledIndex(i, 1); }
      else if (e.key === 'ArrowLeft') { idx = nextEnabledIndex(i, -1); }
      else if (e.key === 'Home') { idx = nextEnabledIndex(-1, 1); }
      else if (e.key === 'End') { idx = nextEnabledIndex(tabs.length, -1); }
      else { return; }
      e.preventDefault();
      selectTab(tabs[idx]);
      tabs[idx].focus();
    });
  });
}

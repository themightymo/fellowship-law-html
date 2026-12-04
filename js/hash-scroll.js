// The page is rendered by js/support.js after load, so the browser's own jump to
// a #hash happens before the target exists. Wait for it to appear, then scroll.
(function () {
  var id = decodeURIComponent(location.hash.slice(1));
  if (!id) return;
  var done = false;
  function go() {
    var el = document.getElementById(id);
    if (!el) return false;
    el.scrollIntoView({ behavior: 'instant', block: 'start' });
    return true;
  }
  var obs = new MutationObserver(function () {
    if (!done && go()) { done = true; obs.disconnect(); }
  });
  obs.observe(document.documentElement, { childList: true, subtree: true });
  setTimeout(function () { obs.disconnect(); }, 8000);
  // Fonts and images can shift the layout after the first jump; settle once more on load.
  var touched = false;
  ['wheel', 'touchstart', 'keydown', 'mousedown'].forEach(function (e) {
    window.addEventListener(e, function () { touched = true; }, { once: true, passive: true });
  });
  window.addEventListener('load', function () {
    if (!touched) go();
  });
})();

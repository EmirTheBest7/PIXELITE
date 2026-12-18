/* /telegram-bots: reveal-on-scroll (once) and the desktop-admin tabs. Progressive: without this script everything is visible. */
(function () {
  var root = document.documentElement;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var items = document.querySelectorAll('.tm-rv');
  if ('IntersectionObserver' in window && !reduce) {
    root.classList.add('tm-js');
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('tm-in'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -6% 0px', threshold: 0.05 });
    items.forEach(function (el) { io.observe(el); });
  }
  var box = document.querySelector('[data-tm-tabs]');
  if (!box) { return; }
  var tabs = Array.prototype.slice.call(box.querySelectorAll('[role="tab"]'));
  var panes = Array.prototype.slice.call(box.querySelectorAll('[role="tabpanel"]'));
  function pick(i, focus) {
    tabs.forEach(function (t, k) { t.setAttribute('aria-selected', k === i ? 'true' : 'false'); t.tabIndex = k === i ? 0 : -1; });
    panes.forEach(function (p, k) { p.hidden = k !== i; });
    if (focus) { tabs[i].focus(); }
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { pick(i, false); });
    t.addEventListener('keydown', function (e) {
      var n = e.key === 'ArrowRight' ? (i + 1) % tabs.length : e.key === 'ArrowLeft' ? (i + tabs.length - 1) % tabs.length : e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : -1;
      if (n >= 0) { e.preventDefault(); pick(n, true); }
    });
  });
})();

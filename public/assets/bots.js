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

/* Feature groups fold their texts away; a link to a group (menu, cards, rail, shared URL) opens it. */
(function () {
  function openTarget() {
    var id = location.hash.slice(1), el = id && document.getElementById(id);
    var more = el && el.querySelector('[data-tm-more]');
    if (more) { more.open = true; }
  }
  window.addEventListener('hashchange', openTarget);
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="#"]');
    if (a && a.getAttribute('href') === location.hash) { openTarget(); }
  });
  openTarget();
})();

/* Price calculator. The server renders the default result; this only keeps it in step with the form. */
(function () {
  var f = document.querySelector('[data-tm-calc]');
  if (!f) { return; }
  var box = f.querySelector('[data-tm-unpriced]'), list = box.querySelector('ul');
  var lines = { once: f.querySelector('[data-lines="once"]'), yearly: f.querySelector('[data-lines="yearly"]') };
  var currency = lines.once.querySelector('b').textContent.replace(/[\d\s\u00a0]+/, '');
  function money(n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '\u00a0'); }
  function outs(k, v) { Array.prototype.forEach.call(f.querySelectorAll('[data-out="' + k + '"]'), function (el) { el.textContent = v; }); }
  function line(kind, label, n) {
    var li = document.createElement('li'), a = document.createElement('span'), b = document.createElement('b');
    li.className = 'is-add'; a.textContent = label; b.textContent = money(n) + ' ' + currency; li.appendChild(a); li.appendChild(b); lines[kind].appendChild(li);
  }
  function update() {
    var once = +f.dataset.once, yearly = +f.dataset.yearly, year = f.querySelector('input[name="years"]:checked');
    list.textContent = '';
    Array.prototype.forEach.call(f.querySelectorAll('.is-add'), function (li) { li.remove(); });
    Array.prototype.forEach.call(f.querySelectorAll('input[type="checkbox"]:checked'), function (c) {
      if (c.dataset.once === '' && c.dataset.yearly === '') { var li = document.createElement('li'); li.textContent = c.dataset.label; list.appendChild(li); }
      if (+c.dataset.once) { line('once', c.dataset.label, +c.dataset.once); }
      if (+c.dataset.yearly) { line('yearly', c.dataset.label, +c.dataset.yearly); }
      once += +c.dataset.once; yearly += +c.dataset.yearly;
    });
    box.hidden = !list.children.length;
    outs('years', year.dataset.label); outs('total', money(once + +year.value * yearly));
  }
  f.addEventListener('change', update);
  update();
})();

/* keep the chosen salon type in view on narrow screens */
(function () {
  var on = document.querySelector('.tm-who [aria-current="page"]');
  if (on) { var list = on.closest('ul'); list.scrollLeft = on.parentNode.offsetLeft - list.offsetLeft - (list.clientWidth - on.offsetWidth) / 2; }
})();

/* Phone carousels. --p is a slide's distance from the centre; bots.css draws position, size and blur from it, so a drag is just a fractional --p.
   The server renders the first position; without this script the phones stand still. */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  Array.prototype.forEach.call(document.querySelectorAll('[data-tm-car]'), function (car) {
    var slides = car.querySelectorAll('.tm-car__slide'), goers = car.querySelectorAll('[data-go]');
    var caps = car.querySelectorAll('.tm-car__cap'), tabs = car.querySelector('.tm-car__tabs'), pause = car.querySelector('[data-pause]');
    var track = car.querySelector('.tm-car__track'), n = slides.length, at = 0, timer = null, held = false, paused = false, seen = true, drag = null, dragged = false;
    function wrap(d) { return ((d % n) + n + n / 2) % n - n / 2; }
    function place(pos) {
      Array.prototype.forEach.call(slides, function (s, k) {
        var p = wrap(k - pos), a = Math.min(Math.abs(p), 2);
        s.style.setProperty('--p', p.toFixed(3));
        s.style.setProperty('--a', Math.min(a, 1).toFixed(3));
        s.style.setProperty('--o', (a <= 1 ? 1 - 0.4 * a : Math.max(0, 0.6 * (2 - a))).toFixed(3));
        s.setAttribute('data-pos', Math.round(p));
      });
    }
    function set(i) {
      at = ((i % n) + n) % n;
      place(at);
      Array.prototype.forEach.call(slides, function (s, k) { s.setAttribute('aria-hidden', k === at ? 'false' : 'true'); });
      Array.prototype.forEach.call(goers, function (d, k) { d.setAttribute('aria-current', k === at ? 'true' : 'false'); });
      Array.prototype.forEach.call(caps, function (c, k) { c.hidden = k !== at; });
      if (tabs && tabs.clientWidth) { var t = goers[at]; tabs.scrollTo({ left: t.offsetLeft - (tabs.clientWidth - t.offsetWidth) / 2, behavior: reduce.matches ? 'auto' : 'smooth' }); }
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function go() { stop(); if (!held && !paused && !drag && seen && !reduce.matches && !document.hidden) { timer = setInterval(function () { set(at + 1); }, 4000); } }
    Array.prototype.forEach.call(goers, function (d, k) { d.addEventListener('click', function () { set(k); go(); }); });
    Array.prototype.forEach.call(slides, function (s, k) { s.addEventListener('click', function () { if (!dragged && k !== at) { set(k); go(); } }); });

    // drag with mouse, pen or finger: the phones follow the pointer and snap on release
    track.addEventListener('dragstart', function (e) { e.preventDefault(); });
    track.addEventListener('pointerdown', function (e) {
      if (e.button !== 0) { return; }
      drag = { id: e.pointerId, x: e.clientX, w: slides[0].offsetWidth * 0.72, d: 0, t: e.timeStamp, lx: e.clientX, v: 0 };
      dragged = false;
      stop();
    });
    track.addEventListener('pointermove', function (e) {
      if (!drag || e.pointerId !== drag.id) { return; }
      if (e.pointerType === 'mouse' && e.buttons === 0) { release(e); return; }   // released outside before capture
      var dx = e.clientX - drag.x;
      if (!dragged) {
        if (Math.abs(dx) < 6) { return; }
        dragged = true;
        track.setPointerCapture(e.pointerId);
        car.classList.add('is-dragging');
      }
      if (e.timeStamp > drag.t) { drag.v = (e.clientX - drag.lx) / (e.timeStamp - drag.t); }
      drag.lx = e.clientX; drag.t = e.timeStamp; drag.d = -dx / drag.w;
      place(at + drag.d);
    });
    function release(e) {
      if (!drag || e.pointerId !== drag.id) { return; }
      var d = drag.d, v = drag.v;
      drag = null;
      car.classList.remove('is-dragging');
      if (dragged) {
        var steps = Math.round(d);
        if (steps === 0 && Math.abs(v) > 0.35) { steps = v < 0 ? 1 : -1; }   // a quick flick
        set(at + steps);
      }
      go();
    }
    track.addEventListener('pointerup', release);
    track.addEventListener('pointercancel', release);

    if (pause && !reduce.matches) {
      pause.hidden = false;
      pause.addEventListener('click', function () {
        paused = !paused;
        pause.classList.toggle('is-paused', paused);
        pause.setAttribute('aria-label', paused ? pause.dataset.playLabel : pause.dataset.pauseLabel);
        go();
      });
    }
    car.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { held = true; stop(); } });
    car.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { held = false; go(); } });
    car.addEventListener('focusin', function (e) { if (e.target !== pause) { held = true; stop(); } });
    car.addEventListener('focusout', function () { held = false; go(); });
    document.addEventListener('visibilitychange', go);
    if ('IntersectionObserver' in window) { new IntersectionObserver(function (es) { seen = es[0].isIntersecting; go(); }).observe(car); }
    set(0); go();
  });
})();

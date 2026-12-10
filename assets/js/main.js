/* MM Hardscape: header glass on scroll, menus, two-step estimate form, comparison slider.
   No dependencies. Every feature works (in a simpler form) without this file. */
(function () {
  'use strict';
  var d = document;

  /* Header turns to glass once it sits over content */
  var header = d.querySelector('[data-mm-header]');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 40); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Mega-panel toggles (hover and focus-within work without JS; this adds tap and Escape) */
  d.addEventListener('click', function (e) {
    var t = e.target.closest('.mm-nav__toggle');
    var openItems = d.querySelectorAll('.mm-nav__item.is-open');
    if (t) {
      var item = t.closest('.mm-nav__item');
      var willOpen = !item.classList.contains('is-open');
      openItems.forEach(function (i) { if (i !== item) close(i); });
      item.classList.toggle('is-open', willOpen);
      t.setAttribute('aria-expanded', String(willOpen));
      return;
    }
    if (!e.target.closest('.mm-nav__item--panel')) openItems.forEach(close);
  });
  function close(item) { item.classList.remove('is-open'); var b = item.querySelector('.mm-nav__toggle'); if (b) b.setAttribute('aria-expanded', 'false'); }

  /* Mobile menu */
  var menuBtn = d.querySelector('[data-mm-menubtn]');
  var mobile = d.querySelector('[data-mm-mobile]');
  function setMenu(open) {
    menuBtn.setAttribute('aria-expanded', String(open));
    mobile.hidden = !open;
    header.classList.toggle('is-open', open);
    d.body.style.overflow = open ? 'hidden' : '';
    if (open) { var first = mobile.querySelector('a'); if (first) first.focus(); }
  }
  if (menuBtn && mobile) menuBtn.addEventListener('click', function () { setMenu(menuBtn.getAttribute('aria-expanded') !== 'true'); });
  d.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    d.querySelectorAll('.mm-nav__item.is-open').forEach(close);
    if (menuBtn && menuBtn.getAttribute('aria-expanded') === 'true') { setMenu(false); menuBtn.focus(); }
  });

  /* Two-step estimate form */
  d.querySelectorAll('[data-mm-form]').forEach(function (form) {
    if (form.querySelector('[aria-invalid="true"]')) return; // server returned errors: show everything
    var steps = form.querySelectorAll('.mm-form__step');
    if (steps.length !== 2) return;
    form.classList.add('is-steps');
    steps[1].hidden = true;
    var next = form.querySelector('[data-mm-next]');
    var back = form.querySelector('[data-mm-back]');
    next.hidden = false; back.hidden = false;

    function fieldError(el, msg) {
      var wrap = el.closest('.mm-field');
      var old = wrap.querySelector('.mm-field__err');
      if (old) old.remove();
      el.removeAttribute('aria-invalid');
      el.removeAttribute('aria-describedby');
      if (!msg) return true;
      var p = d.createElement('p');
      p.className = 'mm-field__err';
      p.id = el.id + '-err';
      p.textContent = msg;
      wrap.appendChild(p);
      el.setAttribute('aria-invalid', 'true');
      el.setAttribute('aria-describedby', p.id);
      return false;
    }
    function show(i) {
      steps.forEach(function (s, k) { s.hidden = k !== i; });
      var s = steps[i];
      s.classList.add('is-entering');
      requestAnimationFrame(function () { requestAnimationFrame(function () { s.classList.remove('is-entering'); }); });
      var f = s.querySelector('select, input:not([type=hidden]), textarea');
      if (f) f.focus({ preventScroll: true });
    }
    next.addEventListener('click', function () {
      var svc = form.elements.service, town = form.elements.town;
      var ok = fieldError(svc, svc.value ? '' : 'Pick the project closest to yours.');
      ok = fieldError(town, town.value ? '' : 'Pick your town, or "Another South Jersey town".') && ok;
      if (!ok) { (svc.value ? town : svc).focus(); return; }
      show(1);
      d.dispatchEvent(new CustomEvent('mm:step2', { detail: { service: svc.value, town: town.value } }));
    });
    back.addEventListener('click', function () { show(0); });
    form.addEventListener('submit', function (e) {
      var name = form.elements.name, phone = form.elements.phone, email = form.elements.email;
      var ok = fieldError(name, name.value.trim().length >= 2 ? '' : 'Enter your name so we know who to ask for.');
      ok = fieldError(phone, phone.value.replace(/\D/g, '').length >= 10 ? '' : 'Enter a 10-digit phone number so we can call you back.') && ok;
      ok = fieldError(email, !email.value || /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value) ? '' : 'That email address looks incomplete.') && ok;
      if (!ok) { e.preventDefault(); var bad = form.querySelector('[aria-invalid="true"]'); if (bad) bad.focus(); return; }
      var btn = form.querySelector('[type=submit]');
      btn.disabled = true; btn.textContent = 'Sending…';
    });
  });

  /* 3D vs finished comparison: the range input is the source of truth (keyboard + screen readers) */
  d.querySelectorAll('[data-mm-compare]').forEach(function (el) {
    var range = el.querySelector('.mm-compare__range');
    var set = function (v) { el.style.setProperty('--pos', v + '%'); };
    range.addEventListener('input', function () { set(range.value); });
    range.addEventListener('pointerdown', function () { el.classList.add('is-dragging'); });
    ['pointerup', 'pointercancel', 'blur'].forEach(function (ev) { range.addEventListener(ev, function () { el.classList.remove('is-dragging'); }); });
  });

  /* Motion gate: honour the OS setting */
  var motionOK = !window.matchMedia || !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Scroll reveal, played once per element. Headings rise and draw their rule, section content rises in a
     short stagger, project photos unveil from the bottom. Elements already on screen are left alone,
     and without JS (or with reduced motion) everything simply shows. */
  if (motionOK && 'IntersectionObserver' in window) {
    var items = [];
    var add = function (el, kind, i) { items.push([el, kind, Math.min(i || 0, 6)]); };
    d.querySelectorAll('.mm-sec').forEach(function (s) {
      var n = 0;
      Array.prototype.forEach.call(s.children, function (c) { if (c.tagName === 'H2') add(c, 'title'); else add(c, 'up', n++); });
    });
    d.querySelectorAll('.mm-work__grid > li').forEach(function (el, i) { add(el, 'photo', i); });
    d.querySelectorAll('.mm-trust li').forEach(function (el, i) { add(el, 'up', i); });
    d.querySelectorAll('.mm-faq').forEach(function (el, i) { add(el, 'up', i); });
    d.querySelectorAll('.mm-footer__grid > *').forEach(function (el, i) { add(el, 'up', i); });
    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var t = e.target;
        /* A photo is fully clipped before its reveal, and browsers never report a fully clipped element as
           visible, so photos are watched through their unclipped grid and revealed together. */
        if (t.__mmKids) t.__mmKids.forEach(function (k) { k.classList.add('is-in'); });
        else t.classList.add('is-in');
        obs.unobserve(t);
      });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });
    var vh = window.innerHeight || 0;
    items.forEach(function (it) {
      var el = it[0];
      if (el.hasAttribute('data-reveal') || el.getBoundingClientRect().top < vh * 0.9) return; // on screen already: no flash
      el.setAttribute('data-reveal', it[1]);
      el.style.setProperty('--i', it[2]);
      if (it[1] === 'photo') {
        var g = el.parentNode;
        if (!g.__mmKids) { g.__mmKids = []; io.observe(g); }
        g.__mmKids.push(el);
      } else io.observe(el);
    });
  }

  /* Subtle hero parallax: background media only, fine pointer, motion allowed. Cheap rAF, transform only. */
  var heroMedia = d.querySelector('.mm-hero__media');
  var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (heroMedia && motionOK && finePointer) {
    var ticking = false;
    var onPx = function () {
      if (ticking) return; ticking = true;
      window.requestAnimationFrame(function () {
        var y = window.scrollY || 0;
        if (y < 900) heroMedia.style.transform = 'translate3d(0,' + (y * 0.12).toFixed(1) + 'px,0)';
        ticking = false;
      });
    };
    window.addEventListener('scroll', onPx, { passive: true });
  }
})();

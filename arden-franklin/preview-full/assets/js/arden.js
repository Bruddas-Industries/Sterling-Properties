/* ==========================================================================
   THE ARDEN — FULL SITE BEHAVIOUR (static preview, round 1)
   ==========================================================================
   Plain JavaScript, no libraries and no build step, so it moves into the
   WordPress theme's main.js as it is. Every block guards on its own markup,
   and everything hidden for an animation is only hidden under html.js
   (set by the inline script in each page's <head>), so the pages read
   fully without JavaScript. prefers-reduced-motion turns the motion off.

     1  Helpers            8  Statement words fill on scroll
     2  Contour lines      9  Threads draw on scroll
     3  Home intro        10  Carousel
     4  Curtain + page     11  Feature swap (residences)
        transitions       12  Places: photo follows the pointer
     5  Header + hero     13  Marquee
        scroll            14  Menu
     6  Reveals           15  Inquiry form
     7  Parallax          16  Anchors
   ========================================================================== */

(function () {
  'use strict';

  var html = document.documentElement;
  var ASSETS = '../theme/arden-franklin/assets/';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var mobile = function () { return window.innerWidth <= 900; };

  /* ------------------------------------------------------------ 1. helpers */
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }
  /* progress of an element through the viewport: 0 as its top reaches
     `start` (fraction of viewport height), 1 as its bottom reaches `end` */
  function progress(el, start, end) {
    var r = el.getBoundingClientRect(), vh = window.innerHeight;
    var from = vh * start, to = vh * end - r.height;
    return clamp((from - r.top) / (from - to), 0, 1);
  }

  /* One rAF loop for every scroll-linked effect */
  var tickers = [];
  var ticking = false;
  function onFrame() { ticking = false; tickers.forEach(function (fn) { fn(); }); }
  function requestTick() { if (!ticking) { ticking = true; requestAnimationFrame(onFrame); } }
  window.addEventListener('scroll', requestTick, { passive: true });
  window.addEventListener('resize', requestTick);

  /* ----------------------------------------------------- 2. contour lines
     The client's contour texture, inlined so each of its 54 lines can draw
     itself. pathLength=1 lets one dash value draw any line. */
  var contourBoxes = $$('[data-contours]');
  var contoursReady = new Promise(function (resolve) {
    if (!contourBoxes.length) { resolve(); return; }
    fetch(ASSETS + 'images/texture/contours.svg')
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
      .then(function (svg) {
        contourBoxes.forEach(function (box) {
          box.innerHTML = svg;
          $$('path', box).forEach(function (p, i) {
            p.setAttribute('pathLength', '1');
            p.style.setProperty('--d', ((i % 9) * 140 + Math.floor(i / 9) * 60) + 'ms');
          });
        });
        resolve();
      })
      .catch(function () {
        contourBoxes.forEach(function (box) { box.classList.add('contours--static'); });
        resolve();
      });
  });
  function drawContours(box) {
    if (!box || reduced) return;
    box.classList.add('is-draw');
    box.classList.remove('is-drawn');
    void box.offsetWidth;
    requestAnimationFrame(function () { box.classList.add('is-drawn'); });
  }

  /* --------------------------------------------------------- 3. home intro
     html.js-intro is set in <head> on the first home visit of a session
     (or with ?intro=1 in the address, for reviewing it again). */
  var hero = $('[data-hero]');
  var introPlaying = html.classList.contains('js-intro');

  function finishIntro() {
    html.classList.remove('js-intro', 'intro-1', 'intro-2', 'intro-3');
    introPlaying = false;
    try { sessionStorage.setItem('arden-intro', '1'); } catch (e) {}
    requestTick();
  }

  if (hero && introPlaying) {
    var brand = $('.hero__brand', hero);
    var panel = $('.hero__panel', hero);
    var timers = [];
    /* Start the brand at the centre of the screen: measure where it rests
       (layout position, ignoring the transform) and offset it from there. */
    var place = function () {
      var pr = panel.getBoundingClientRect();
      var cx = pr.left + brand.offsetLeft + brand.offsetWidth / 2;
      var cy = pr.top + brand.offsetTop + brand.offsetHeight / 2;
      html.style.setProperty('--intro-dx', (window.innerWidth / 2 - cx) + 'px');
      html.style.setProperty('--intro-dy', (window.innerHeight / 2 - cy) + 'px');
      html.style.setProperty('--intro-s', mobile() ? '1.15' : '1.3');
    };
    place();
    window.scrollTo(0, 0);

    var skip = function () {
      if (!introPlaying) return;
      timers.forEach(clearTimeout);
      html.classList.add('intro-skip', 'intro-1', 'intro-2', 'intro-3');
      requestAnimationFrame(function () {
        finishIntro();
        requestAnimationFrame(function () { html.classList.remove('intro-skip'); });
      });
      ['wheel', 'touchstart', 'keydown', 'pointerdown'].forEach(function (ev) { window.removeEventListener(ev, skip); });
    };
    ['wheel', 'touchstart', 'keydown', 'pointerdown'].forEach(function (ev) { window.addEventListener(ev, skip, { passive: true }); });

    var run = function () {
      var box = $('.contours', hero);
      if (box) box.classList.remove('is-draw');
      requestAnimationFrame(function () {
        html.classList.add('intro-1');
        timers.push(setTimeout(function () { html.classList.add('intro-2'); }, 1900));
        timers.push(setTimeout(function () { html.classList.add('intro-3'); }, 3000));
        timers.push(setTimeout(function () {
          ['wheel', 'touchstart', 'keydown', 'pointerdown'].forEach(function (ev) { window.removeEventListener(ev, skip); });
          finishIntro();
        }, 4900));
      });
    };
    /* wait for the lines and the logo, but never more than a moment */
    var logo = $('.hero__logo img', hero);
    var logoReady = new Promise(function (res) {
      if (!logo || logo.complete) res(); else { logo.addEventListener('load', res); logo.addEventListener('error', res); }
    });
    Promise.race([
      Promise.all([contoursReady, logoReady]),
      new Promise(function (res) { setTimeout(res, 1200); })
    ]).then(run);
  }

  /* ------------------------------------- 4. curtain + page transitions */
  if (html.classList.contains('is-arriving')) {
    var arrive = function () {
      html.classList.add('is-arrived');
      setTimeout(function () { html.classList.add('is-ready'); }, 280);
      setTimeout(function () { html.classList.remove('is-arriving', 'is-arrived'); }, 1400);
    };
    if (document.readyState === 'complete') requestAnimationFrame(arrive);
    else window.addEventListener('load', arrive);
    /* never hold the page behind the curtain for long */
    setTimeout(function () { if (html.classList.contains('is-arriving')) arrive(); }, 1600);
  } else {
    html.classList.add('is-ready');
  }
  contoursReady.then(function () {
    $$('.phero [data-contours]').forEach(drawContours);
  });

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || reduced || e.defaultPrevented) return;
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || a.target === '_blank' || a.hasAttribute('download')) return;
    var url = new URL(a.href, location.href);
    if (url.origin !== location.origin || !/\.html?$|\/$/.test(url.pathname)) return;
    if (url.pathname === location.pathname && url.hash) return;
    e.preventDefault();
    html.classList.add('is-leaving');
    setTimeout(function () { location.href = url.href; }, 620);
  });
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) html.classList.remove('is-leaving', 'is-arriving');
  });

  /* ------------------------------------------- 5. header + hero scroll */
  var hdr = $('.hdr');
  var darkTop = $('[data-dark-top]');
  var lastY = window.scrollY;
  if (hdr) {
    tickers.push(function () {
      var y = window.scrollY;
      var limit = darkTop ? darkTop.offsetTop + darkTop.offsetHeight - hdr.offsetHeight : 0;
      var solid = y > limit - 1;
      hdr.classList.toggle('is-solid', solid);
      hdr.classList.toggle('hdr--light', !solid);
      /* tuck the header away while reading down the page, bring it back on the way up */
      var hide = solid && y > lastY + 4 && y > limit + 300 && !html.classList.contains('menu-open');
      if (y < lastY - 4 || !solid) hide = false;
      if (Math.abs(y - lastY) > 4) hdr.classList.toggle('is-hidden', hide);
      lastY = y;
    });
  }

  if (hero) {
    var stage = $('.hero__stage', hero);
    tickers.push(function () {
      if (introPlaying) { html.classList.add('logo-off'); return; }
      var span = hero.offsetHeight - window.innerHeight;
      var p = reduced || span <= 0 ? 0 : clamp(window.scrollY / span, 0, 1);
      var open = clamp(p / 0.85, 0, 1);
      var eased = open < 0.5 ? 2 * open * open : 1 - Math.pow(-2 * open + 2, 2) / 2;
      stage.style.setProperty('--open', eased.toFixed(4));
      stage.style.setProperty('--cap', clamp((p - 0.5) / 0.35, 0, 1).toFixed(3));
      /* the big brand is on screen: keep the small header logo out of the way */
      html.classList.toggle('logo-off', p < 0.45);
    });
  }

  /* --------------------------------------------------------- 6. reveals */
  $$('[data-lines]').forEach(function (el) {
    $$('.ln', el).forEach(function (ln, i) { ln.style.setProperty('--i', i); });
  });
  $$('[data-stagger]').forEach(function (el) {
    Array.prototype.forEach.call(el.children, function (c, i) { c.style.setProperty('--i', i); });
  });
  var revealEls = $$('[data-reveal], [data-lines], [data-clip], [data-stagger]');
  if (reduced || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('is-in'); });
  } else {
    /* Chromium counts an element hidden by its own clip-path as out of view,
       so a [data-clip] photo is watched through its parent. */
    var targets = new Map();
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        (targets.get(en.target) || []).forEach(function (el) { el.classList.add('is-in'); });
        io.unobserve(en.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    revealEls.forEach(function (el) {
      var t = el.hasAttribute('data-clip') ? el.parentElement : el;
      if (!targets.has(t)) targets.set(t, []);
      targets.get(t).push(el);
      io.observe(t);
    });
  }
  /* contour boxes outside the heroes draw when they come into view */
  contoursReady.then(function () {
    if (reduced || !('IntersectionObserver' in window)) return;
    var boxes = $$('[data-contours="draw"]').filter(function (b) { return !b.closest('.phero, .hero, .menu'); });
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { drawContours(en.target); cio.unobserve(en.target); } });
    }, { threshold: 0.15 });
    boxes.forEach(function (b) { b.classList.add('is-draw'); cio.observe(b); });
  });

  /* -------------------------------------------------------- 7. parallax
     data-parallax="0.12": the element drifts against the scroll by that
     fraction of its distance from the centre of the screen. */
  var para = $$('[data-parallax]');
  if (para.length && !reduced) {
    tickers.push(function () {
      var vh = window.innerHeight, k = mobile() ? 0.5 : 1;
      para.forEach(function (el) {
        var r = el.parentElement.getBoundingClientRect();
        if (r.bottom < -200 || r.top > vh + 200) return;
        var d = (r.top + r.height / 2 - vh / 2) * parseFloat(el.getAttribute('data-parallax')) * k;
        el.style.transform = 'translate3d(0,' + d.toFixed(1) + 'px,0)';
      });
    });
  }

  /* ------------------------------------- 8. statement words fill on scroll */
  $$('[data-words]').forEach(function (el) {
    var walk = function (node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
            var s = document.createElement('span'); s.className = 'w'; s.textContent = part; frag.appendChild(s);
          });
          n.parentNode.replaceChild(frag, n);
        } else if (n.nodeType === 1) { walk(n); }
      });
    };
    walk(el);
    var words = $$('.w', el);
    if (reduced) return;
    tickers.push(function () {
      var p = progress(el, 0.85, 0.55) * (words.length + 4);
      words.forEach(function (w, i) { w.style.setProperty('--o', (0.16 + 0.84 * clamp(p - i, 0, 1)).toFixed(3)); });
    });
  });

  /* ------------------------------------------- 9. threads draw on scroll */
  $$('[data-thread]').forEach(function (el) {
    var paths = $$('path', el);
    paths.forEach(function (p) { p.setAttribute('pathLength', '1'); });
    if (reduced) { paths.forEach(function (p) { p.style.setProperty('--draw', 0); }); return; }
    tickers.push(function () {
      var p = progress(el, 0.95, 0.35);
      paths.forEach(function (path, i) { path.style.setProperty('--draw', clamp(1 - (p * 1.25 - i * 0.12), 0, 1).toFixed(4)); });
    });
  });

  /* ---------------------------------------------------------- 10. carousel */
  $$('[data-carousel]').forEach(function (car) {
    var track = $('.carousel__track', car);
    var slides = $$('.carousel__slide', car);
    var count = $('.carousel__count', car);
    var bar = $('.carousel__bar i', car);
    var n = slides.length, cur = 0;
    var pad = function (v) { return (v < 10 ? '0' : '') + v; };
    var setCur = function (i) {
      cur = i;
      slides.forEach(function (s, k) { s.classList.toggle('is-current', k === i); });
      if (count) count.textContent = pad(i + 1) + ' / ' + pad(n);
      if (bar) bar.style.setProperty('--p', ((i + 1) / n * 100) + '%');
    };
    var go = function (i) {
      i = (i + n) % n;
      track.scrollTo({ left: slides[i].offsetLeft, behavior: reduced ? 'auto' : 'smooth' });
    };
    track.addEventListener('scroll', function () {
      var i = Math.round(track.scrollLeft / track.clientWidth);
      if (i !== cur) setCur(clamp(i, 0, n - 1));
    }, { passive: true });
    $$('[data-dir]', car).forEach(function (b) {
      b.addEventListener('click', function () { go(cur + parseInt(b.getAttribute('data-dir'), 10)); });
    });
    car.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(cur + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(cur - 1); }
    });
    /* drag with a mouse (touch already swipes natively) */
    var down = false, startX = 0, startL = 0, moved = false;
    track.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse') return;
      down = true; moved = false; startX = e.clientX; startL = track.scrollLeft;
      track.classList.add('is-dragging');
    });
    window.addEventListener('pointermove', function (e) {
      if (!down) return;
      var dx = e.clientX - startX;
      if (Math.abs(dx) > 4) moved = true;
      track.scrollLeft = startL - dx;
    });
    window.addEventListener('pointerup', function (e) {
      if (!down) return;
      down = false; track.classList.remove('is-dragging');
      var dx = e.clientX - startX;
      go(Math.abs(dx) > track.clientWidth * 0.12 ? cur + (dx < 0 ? 1 : -1) : cur);
    });
    track.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
    setCur(0);
  });

  /* ----------------------------------------- 11. feature swap (residences) */
  $$('[data-swap]').forEach(function (sw) {
    var items = $$('.swap__item', sw);
    var imgs = $$('.swap__frame .swap__img', sw);
    var set = function (i) {
      items.forEach(function (it, k) { it.classList.toggle('is-on', k === i); });
      imgs.forEach(function (im, k) { im.classList.toggle('is-on', k === i); });
    };
    set(0);
    if (!('IntersectionObserver' in window)) return;
    var sio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) set(items.indexOf(en.target)); });
    }, { rootMargin: '-48% 0px -48% 0px' });
    items.forEach(function (it) { sio.observe(it); });
  });

  /* ------------------------------- 12. places: photo follows the pointer */
  $$('[data-places]').forEach(function (list) {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    var float = document.createElement('div');
    float.className = 'place-float';
    float.setAttribute('aria-hidden', 'true');
    var places = $$('.place', list);
    places.forEach(function (pl) {
      var src = pl.getAttribute('data-img');
      var im = document.createElement('img'); im.src = src; im.alt = ''; float.appendChild(im);
    });
    document.body.appendChild(float);
    var imgs = $$('img', float);
    var x = 0, y = 0, tx = 0, ty = 0, raf = null;
    var loop = function () {
      x += (tx - x) * 0.14; y += (ty - y) * 0.14;
      float.style.left = x + 'px'; float.style.top = y + 'px';
      raf = Math.abs(tx - x) + Math.abs(ty - y) > 0.5 ? requestAnimationFrame(loop) : null;
    };
    list.addEventListener('pointermove', function (e) {
      tx = e.clientX + (window.innerWidth * 0.12); ty = e.clientY;
      if (!float.classList.contains('is-on')) { x = tx; y = ty; }
      if (!raf) raf = requestAnimationFrame(loop);
    });
    places.forEach(function (pl, i) {
      pl.addEventListener('pointerenter', function () {
        float.classList.add('is-on');
        imgs.forEach(function (im, k) { im.classList.toggle('is-on', k === i); });
      });
    });
    list.addEventListener('pointerleave', function () { float.classList.remove('is-on'); });
  });

  /* ---------------------------------------------------------- 13. marquee
     Drifts on its own; scrolling speeds it up and sets its direction. */
  $$('[data-marquee]').forEach(function (mq) {
    var track = $('.marquee__track', mq);
    if (!track || reduced) return;
    var x = 0, dir = -1, boost = 0, prevY = window.scrollY, half = 0;
    var measure = function () { half = track.scrollWidth / 2; };
    measure(); window.addEventListener('resize', measure);
    var visible = true;
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }).observe(mq);
    }
    (function step() {
      var y = window.scrollY, dy = y - prevY; prevY = y;
      if (dy !== 0) { dir = dy > 0 ? -1 : 1; boost = Math.min(Math.abs(dy) * 0.6, 24); }
      boost *= 0.92;
      if (visible) {
        x += dir * (0.45 + boost);
        if (x <= -half) x += half;
        if (x > 0) x -= half;
        track.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';
      }
      requestAnimationFrame(step);
    })();
  });

  /* ------------------------------------------------------------- 14. menu */
  var menu = $('#menu');
  var menuBtn = $('.menu-btn');
  if (menu && menuBtn) {
    var menuBox = $('.contours', menu);
    var setMenu = function (open) {
      html.classList.toggle('menu-open', open);
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      $('.menu-btn__text', menuBtn).textContent = open ? 'Close' : 'Menu';
      menu.setAttribute('aria-hidden', open ? 'false' : 'true');
      document.body.style.overflow = open ? 'hidden' : '';
      if (open) {
        contoursReady.then(function () { drawContours(menuBox); });
        setTimeout(function () { var f = $('.menu__nav a', menu); if (f) f.focus({ preventScroll: true }); }, 400);
      } else {
        menuBtn.focus({ preventScroll: true });
      }
    };
    menuBtn.addEventListener('click', function () { setMenu(!html.classList.contains('menu-open')); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && html.classList.contains('menu-open')) setMenu(false);
    });
    $$('a', menu).forEach(function (a) {
      a.addEventListener('click', function () {
        if (a.getAttribute('href').charAt(0) === '#') setMenu(false);
      });
    });
  }

  /* ---------------------------------------------------- 15. inquiry form
     The preview has no server: a valid submission shows the thank-you state
     and sends nothing. On WordPress this is the arden/interest-form block,
     which saves a Lead and emails the leasing team. */
  $$('[data-inquiry]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      var first = (($('[name="first_name"]', form) || {}).value || '').trim().replace(/[<>&"]/g, '');
      var box = form.closest('.form');
      box.innerHTML =
        '<div class="form__done" role="status" tabindex="-1">' +
          '<img src="' + ASSETS + 'images/logos/arden-mark-espresso.png" alt="" aria-hidden="true">' +
          '<h3>Thank you' + (first ? ', ' + first : '') + '.</h3>' +
          '<p>You’re on The Arden’s interest list. Our leasing team will be in touch as soon as floor plans, pricing and leasing dates are available.</p>' +
          '<p class="form__fine">Design preview: this form is not connected yet, so nothing was sent.</p>' +
        '</div>';
      var done = $('.form__done', box);
      if (done) done.focus();
    });
  });

  /* ---------------------------------------------------------- 16. anchors */
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href');
      if (id.length < 2) return;
      var t = document.querySelector(id);
      if (!t) return;
      e.preventDefault();
      if (introPlaying) finishIntro();
      t.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
    });
  });

  requestTick();
})();

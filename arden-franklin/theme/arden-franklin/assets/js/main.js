/* ==========================================================================
   THE ARDEN — FRONT-END BEHAVIOUR (coming-soon splash)
   ==========================================================================
   Ported from preview/site.js: the header's scrolled state, smooth anchor
   scrolling and scroll reveal. The form posts to WordPress (blocks/interest-
   form), so this file only times it for the spam check and focuses the
   thank-you after a submission. When the full site is built, start again from
   Riverbend's main.js (floor plans, amenities, map, nav overlay).
   No build step, no dependencies. Each block guards on its own markup.
   ========================================================================== */

(function () {
  'use strict';

  function $(sel, root) { return (root || document).querySelector(sel); }
  function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

  /* ------------------------------------------------------ 1. header */
  var header = $('#site-header');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 10); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* Smooth scroll for same-page anchors */
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var href = a.getAttribute('href');
      if (href.length < 2) return;
      var target = document.querySelector(href);
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  /* ------------------------------------------------ 2. scroll reveal
     The dynamic blocks print data-animate themselves. Core blocks in the
     patterns cannot carry the attribute, so it is added here to the same
     elements the preview animates. */
  $$('.splash-intro__lead, .splash-intro__body, .splash-feature, .splash-setting__body, .splash-interest__info')
    .forEach(function (el) { el.setAttribute('data-animate', ''); });

  var reveal = $$('[data-animate]');
  $$('.splash-places').forEach(function (grid) {
    $$('[data-animate]', grid).forEach(function (el, i) { el.style.transitionDelay = (i * 90) + 'ms'; });
  });
  if (!('IntersectionObserver' in window)) {
    reveal.forEach(function (el) { el.classList.add('is-visible'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    reveal.forEach(function (el) { io.observe(el); });
  }

  /* ------------------------------------------- 3. interest-list form
     Seconds from page load to submit, for the spam check in inc/leads.php
     (too fast = a bot). After a post-back, move focus to the result. */
  var loaded = Date.now();
  document.addEventListener('submit', function (e) {
    var field = e.target.querySelector && e.target.querySelector('[data-form-elapsed]');
    if (field) field.value = String(Math.floor((Date.now() - loaded) / 1000));
  }, true);

  var result = $('.splash-form__success') || $('.splash-form__alert');
  if (result) {
    var card = result.closest('.splash-form');
    if (card) card.classList.add('is-visible');
    if (!result.hasAttribute('tabindex')) result.setAttribute('tabindex', '-1');
    // After load: the browser's jump to #inquire would otherwise reset focus.
    var focusResult = function () { setTimeout(function () { result.focus({ preventScroll: true }); }, 0); };
    if (document.readyState === 'complete') focusResult();
    else window.addEventListener('load', focusResult);
  }
})();

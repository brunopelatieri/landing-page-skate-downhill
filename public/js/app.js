/* Matheus Gatolini — Landing Page interactions */
(function () {
  'use strict';

  function onReady(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  onReady(function () {
    /* ── Reveal on scroll ── */
    var revealEls = document.querySelectorAll('.reveal, .skid-line');
    if ('IntersectionObserver' in window) {
      var revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' });
      revealEls.forEach(function (el) { revealObserver.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('visible'); });
    }

    /* ── Sticky mobile CTA — aparece após sair do hero ── */
    var stickyCta = document.getElementById('sticky-cta');
    var fabBtn = document.getElementById('btn-float-wpp');
    var hero = document.getElementById('topo');
    if (stickyCta && hero) {
      var heroObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            stickyCta.classList.add('hidden');
            stickyCta.classList.add('translate-y-full');
            if (fabBtn) { fabBtn.classList.remove('lifted'); fabBtn.classList.add('fab-hide'); }
          } else {
            stickyCta.classList.remove('hidden');
            if (fabBtn) { fabBtn.classList.add('lifted'); fabBtn.classList.remove('fab-hide'); }
            requestAnimationFrame(function () {
              stickyCta.classList.remove('translate-y-full');
            });
          }
        });
      }, { threshold: 0 });
      heroObserver.observe(hero);
    }

    /* ── Modal Bruno Goulart ── */
    var brunoModal = document.getElementById('bruno-modal');
    var brunoClose = document.getElementById('bruno-close');

    function openBrunoModal() {
      if (!brunoModal) return;
      brunoModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeBrunoModal() {
      if (!brunoModal) return;
      brunoModal.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
      if (e.target.closest('.bruno-open-card')) {
        e.preventDefault();
        openBrunoModal();
        return;
      }
      if (e.target === brunoModal) {
        closeBrunoModal();
      }
    });

    if (brunoClose) brunoClose.addEventListener('click', closeBrunoModal);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeBrunoModal();
    });
  });

})();

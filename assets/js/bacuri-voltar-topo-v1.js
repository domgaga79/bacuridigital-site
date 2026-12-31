(function () {
  'use strict';
  const button = document.getElementById('bd-back-to-top');
  if (!button) return;
  const threshold = 320;
  let pending = false;

  function update() {
    pending = false;
    button.hidden = window.scrollY < threshold;
  }
  function scheduleUpdate() {
    if (pending) return;
    pending = true;
    window.requestAnimationFrame(update);
  }

  window.addEventListener('scroll', scheduleUpdate, { passive: true });
  window.addEventListener('pageshow', scheduleUpdate);

  button.addEventListener('click', function (event) {
    // A navegação por teclado continua a partir do início da página.
    if (event.detail === 0) {
      const brand = document.querySelector('.site-header .brand');
      if (brand) brand.focus({ preventScroll: true });
    }
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, left: 0, behavior: reducedMotion ? 'instant' : 'smooth' });
  });

  update();
})();

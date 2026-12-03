/* =========================================================
   Joié Café — Contact page extras
   1) Hero parallax
   2) Brown click-glow on social cards
   3) Stop the map skeleton once the map has loaded
   (scroll reveal, header shadow and mobile menu come from script.js)
   ========================================================= */
(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- 1) Parallax ---------- */
  const img = document.querySelector('[data-parallax]');
  if (img && !reduce) {
    let ticking = false;
    const update = () => {
      const y = Math.min(window.scrollY, 700);
      img.style.transform = `translate3d(0, ${(y * 0.22).toFixed(1)}px, 0)`;
      ticking = false;
    };
    addEventListener('scroll', () => {
      if (!ticking) { requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
  }

  /* ---------- 2) Brown glow where you click a social card ---------- */
  if (!reduce) {
    document.querySelectorAll('.social-card').forEach(card => {
      card.addEventListener('pointerdown', e => {
        const r = card.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'glow-ripple';
        ripple.style.left = (e.clientX - r.left) + 'px';
        ripple.style.top  = (e.clientY - r.top)  + 'px';
        card.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove());
      });
    });
  }

  /* ---------- 3) Map loaded -> stop skeleton shimmer ---------- */
  const frame = document.querySelector('.map-frame');
  const card  = document.querySelector('.map-card');
  if (frame && card) {
    frame.addEventListener('load', () => { card.style.animation = 'none'; });
  }
})();

/* =========================================================
   Joié Café — About page extras
   1) Hero image parallax
   2) Subtle 3D tilt on the photo mosaic + special cards
   (scroll reveal, header shadow and mobile menu come from script.js)
   ========================================================= */
(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) return;

  /* ---------- 1) Parallax ---------- */
  const img = document.querySelector('[data-parallax]');
  if (img) {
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

  /* ---------- 2) Tilt (fine pointers only) ---------- */
  if (!matchMedia('(pointer: fine)').matches) return;
  document.querySelectorAll('.mosaic-item, .special-img').forEach(el => {
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      el.style.transition = 'transform .12s linear, box-shadow .5s';
      el.style.transform = `perspective(800px) rotateX(${(-y * 7).toFixed(2)}deg) rotateY(${(x * 9).toFixed(2)}deg) translateY(-6px)`;
    });
    el.addEventListener('pointerleave', () => {
      el.style.transition = '';
      el.style.transform = '';
    });
  });
})();

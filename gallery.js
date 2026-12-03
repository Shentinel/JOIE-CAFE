/* =========================================================
   Joié Café — Gallery page
   1) Hero parallax
   2) Brown click-glow + subtle 3D tilt on photo tiles
   3) Lightbox (click, arrows, keyboard, swipe, Esc)
   (scroll reveal, header shadow and mobile menu come from script.js)
   ========================================================= */
(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine   = matchMedia('(pointer: fine)').matches;

  /* ---------- 1) Parallax ---------- */
  const heroImg = document.querySelector('[data-parallax]');
  if (heroImg && !reduce) {
    let ticking = false;
    const update = () => {
      const y = Math.min(window.scrollY, 700);
      heroImg.style.transform = `translate3d(0, ${(y * 0.22).toFixed(1)}px, 0)`;
      ticking = false;
    };
    addEventListener('scroll', () => {
      if (!ticking) { requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
  }

  /* ---------- 2) Tile effects ---------- */
  const buttons = [...document.querySelectorAll('.shot-btn')];
  const countEl = document.getElementById('shot-count');
  if (countEl) countEl.textContent = buttons.length;

  buttons.forEach(btn => {
    // brown glow where you click
    btn.addEventListener('pointerdown', e => {
      if (reduce) return;
      const r = btn.getBoundingClientRect();
      const ripple = document.createElement('span');
      ripple.className = 'glow-ripple';
      ripple.style.left = (e.clientX - r.left) + 'px';
      ripple.style.top  = (e.clientY - r.top)  + 'px';
      btn.appendChild(ripple);
      ripple.addEventListener('animationend', () => ripple.remove());
    });

    // tilt follows the cursor (desktop only)
    if (fine && !reduce) {
      btn.addEventListener('pointermove', e => {
        const r = btn.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        btn.style.transition = 'transform .12s linear, box-shadow .5s';
        btn.style.transform = `perspective(900px) rotateX(${(-y * 7).toFixed(2)}deg) rotateY(${(x * 9).toFixed(2)}deg) translateY(-10px)`;
      });
      btn.addEventListener('pointerleave', () => {
        btn.style.transition = '';
        btn.style.transform = '';
      });
    }
  });

  /* ---------- 3) Lightbox ---------- */
  const lb      = document.getElementById('lightbox');
  if (!lb || !buttons.length) return;
  const lbImg   = lb.querySelector('.lb-img');
  const lbText  = lb.querySelector('.lb-text');
  const lbCount = lb.querySelector('.lb-count');
  const closeB  = lb.querySelector('.lb-close');
  const prevB   = lb.querySelector('.lb-prev');
  const nextB   = lb.querySelector('.lb-next');

  const items = buttons.map(b => {
    const img = b.querySelector('img');
    return { src: img.getAttribute('src'), alt: img.getAttribute('alt') || '' };
  });

  let current = 0;
  let lastFocus = null;

  function show(i, dir = 0) {
    current = (i + items.length) % items.length;
    const apply = () => {
      lbImg.src = items[current].src;
      lbImg.alt = items[current].alt;
      lbText.textContent = items[current].alt;
      lbCount.textContent = `${current + 1} / ${items.length}`;
      lbImg.classList.remove('is-swapping');
    };
    if (dir && !reduce) {
      lbImg.style.setProperty('--sw', (dir * -40) + 'px');
      lbImg.classList.add('is-swapping');
      setTimeout(apply, 180);
    } else {
      apply();
    }
  }

  function open(i) {
    lastFocus = document.activeElement;
    lb.hidden = false;
    document.body.classList.add('lb-lock');
    show(i);
    requestAnimationFrame(() => lb.classList.add('is-open'));
    closeB.focus();
  }

  function close() {
    lb.classList.remove('is-open');
    document.body.classList.remove('lb-lock');
    setTimeout(() => { lb.hidden = true; lbImg.src = ''; }, reduce ? 0 : 400);
    if (lastFocus) lastFocus.focus();
  }

  buttons.forEach((b, i) => b.addEventListener('click', () => open(i)));
  closeB.addEventListener('click', close);
  prevB.addEventListener('click', () => show(current - 1, -1));
  nextB.addEventListener('click', () => show(current + 1, 1));

  // click on the dark backdrop closes
  lb.addEventListener('click', e => { if (e.target === lb) close(); });

  document.addEventListener('keydown', e => {
    if (lb.hidden) return;
    if (e.key === 'Escape')     close();
    if (e.key === 'ArrowLeft')  show(current - 1, -1);
    if (e.key === 'ArrowRight') show(current + 1, 1);
  });

  // swipe on touch screens
  let sx = null;
  lb.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', e => {
    if (sx === null) return;
    const dx = e.changedTouches[0].clientX - sx;
    sx = null;
    if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
  }, { passive: true });
})();

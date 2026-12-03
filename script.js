/* =========================================================
   Joié Café — site scripts
   1) Mobile menu toggle
   2) Header scroll state
   3) Scroll-reveal animations + card tilt
   4) Hero carousel (autoplay, swipe, keyboard, brown click-glow)
   ========================================================= */

const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- 1) Mobile menu ---------- */
(() => {
  const btn = document.querySelector('.nav-toggle');
  const nav = document.getElementById('main-nav');
  if (!btn || !nav) return;

  btn.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open);
  });
})();

/* ---------- 2) Header gets a shadow once you scroll ---------- */
(() => {
  const header = document.getElementById('site-header');
  if (!header) return;
  const update = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
  update();
  addEventListener('scroll', update, { passive: true });
})();

/* ---------- 3) Lightweight scroll reveal ---------- */
(() => {
  const tag = (selector) => {
    document.querySelectorAll(selector).forEach(el => {
      el.setAttribute('data-reveal', 'up');
    });
  };

  // Keep reveal effects only on the main content.
  tag('.section-head');
  tag('.menu-card');
  tag('.ambience-card');

  const items = document.querySelectorAll('[data-reveal]');

  if (!('IntersectionObserver' in window) || reduceMotion) {
    items.forEach(el => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.05,
    rootMargin: '0px 0px 20px 0px'
  });

  items.forEach(el => observer.observe(el));
})();

/* ---------- 4) Carousels ---------- */
document.querySelectorAll('[data-carousel]').forEach(root => {

  const INTERVAL = +root.dataset.interval || 4500;   // ms per slide (set data-interval to change)

  const slides   = [...root.querySelectorAll('.slide')];
  const dotsWrap = root.querySelector('.carousel-dots');
  const prevBtn  = root.querySelector('.carousel-btn--prev');
  const nextBtn  = root.querySelector('.carousel-btn--next');

  let index = 0;
  let timer = null;
  let hovering = false;

  root.style.setProperty('--interval', INTERVAL + 'ms');

  // Build dots
  const dots = slides.map((_, i) => {
    const d = document.createElement('button');
    d.type = 'button';
    d.className = 'dot';
    d.setAttribute('role', 'tab');
    d.setAttribute('aria-label', `Go to photo ${i + 1}`);
    d.addEventListener('click', () => go(i));
    dotsWrap.appendChild(d);
    return d;
  });

  function go(i) {
    index = (i + slides.length) % slides.length;

    slides.forEach((s, n) => {
      s.classList.toggle('is-active', n === index);
      s.setAttribute('aria-hidden', n !== index);
    });

    dots.forEach((d, n) => {
      d.classList.remove('is-active');
      d.setAttribute('aria-selected', n === index);
    });
    void dots[index].offsetWidth;              // restart the progress animation
    dots[index].classList.add('is-active');

    schedule();
  }

  function schedule() {
    clearTimeout(timer);
    if (hovering || document.hidden) return;   // hover/focus pauses autoplay
    timer = setTimeout(() => go(index + 1), INTERVAL);
  }

  function pause()  { hovering = true;  root.classList.add('is-paused');    clearTimeout(timer); }
  function resume() { hovering = false; root.classList.remove('is-paused'); go(index); }

  root.addEventListener('mouseenter', pause);
  root.addEventListener('mouseleave', resume);
  root.addEventListener('focusin',    pause);
  root.addEventListener('focusout',   resume);
  document.addEventListener('visibilitychange', () => document.hidden ? clearTimeout(timer) : schedule());

  // Arrows + keyboard
  prevBtn.addEventListener('click', () => go(index - 1));
  nextBtn.addEventListener('click', () => go(index + 1));
  root.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft')  go(index - 1);
    if (e.key === 'ArrowRight') go(index + 1);
  });

  /* ----- Brown glow on click / tap (colors live in styles.css) ----- */
  function glow(e) {
    if (reduceMotion) return;
    const r = root.getBoundingClientRect();
    const ripple = document.createElement('span');
    ripple.className = 'glow-ripple';
    ripple.style.left = (e.clientX - r.left) + 'px';
    ripple.style.top  = (e.clientY - r.top)  + 'px';
    root.appendChild(ripple);
    ripple.addEventListener('animationend', () => ripple.remove());

    root.classList.remove('is-glowing');       // retrigger the frame pulse
    void root.offsetWidth;
    root.classList.add('is-glowing');
  }

  /* ----- Swipe / drag / click-to-advance ----- */
  let startX = null;
  root.addEventListener('pointerdown', e => {
    startX = e.clientX;
    root.classList.add('is-dragging');
    glow(e);
  });
  root.addEventListener('pointerup', e => {
    root.classList.remove('is-dragging');
    if (startX === null) return;
    const dx = e.clientX - startX;
    startX = null;

    if (Math.abs(dx) > 40) {
      go(dx < 0 ? index + 1 : index - 1);      // swipe
    } else if (Math.abs(dx) < 6 && !e.target.closest('.carousel-btn, .dot')) {
      go(index + 1);                           // simple click / tap
    }
  });
  root.addEventListener('pointercancel', () => {
    startX = null;
    root.classList.remove('is-dragging');
  });

  go(0);
});
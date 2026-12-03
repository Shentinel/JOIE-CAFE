/* =========================================================
   Joié Café — 3D cylinder carousel
   Add data-cylinder (instead of data-carousel) to a carousel root.
   Features: intro spin, autoplay, drag-to-rotate, arrows, dots,
   keyboard, mouse tilt, brown click-glow, pedestal pulses, sparks.
   ========================================================= */
(() => {
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer  = matchMedia('(pointer: fine)').matches;
  const mod = (a, m) => ((a % m) + m) % m;

  document.querySelectorAll('[data-cylinder]').forEach(root => {

    const INTERVAL = +root.dataset.interval || 4200;
    const track    = root.querySelector('.carousel-track');
    const dotsWrap = root.querySelector('.carousel-dots');
    const prevBtn  = root.querySelector('.carousel-btn--prev');
    const nextBtn  = root.querySelector('.carousel-btn--next');

    /* ----- Build the ring: repeat the slides until there are ~8 faces ----- */
    const originals = [...track.querySelectorAll('.slide')];
    const n = originals.length;
    const reps = Math.max(2, Math.ceil(8 / n));
    const faces = [...originals];
    for (let r = 1; r < reps; r++) {
      originals.forEach(s => {
        const c = s.cloneNode(true);
        c.querySelectorAll('a, button').forEach(el => el.tabIndex = -1);
        track.appendChild(c);
        faces.push(c);
      });
    }
    const N = faces.length;
    const theta = 360 / N;
    faces.forEach((f, i) => {
      f.classList.remove('is-active');
      f.style.setProperty('--a', (i * theta) + 'deg');
    });

    root.style.setProperty('--interval', INTERVAL + 'ms');

    /* ----- Decorations: pedestal pulses + sparks ----- */
    const floor = document.createElement('div');
    floor.className = 'cyl-floor';
    floor.setAttribute('aria-hidden', 'true');
    floor.innerHTML = '<i></i><i></i><i></i>';
    root.appendChild(floor);

    if (!reduceMotion) {
      for (let i = 0; i < 10; i++) {
        const s = document.createElement('span');
        s.className = 'cyl-spark';
        s.setAttribute('aria-hidden', 'true');
        s.style.setProperty('--x',   (6 + Math.random() * 88).toFixed(1) + '%');
        s.style.setProperty('--s',   (4 + Math.random() * 7).toFixed(1) + 'px');
        s.style.setProperty('--dx',  (-40 + Math.random() * 80).toFixed(0) + 'px');
        s.style.setProperty('--dur', (6 + Math.random() * 5).toFixed(1) + 's');
        s.style.setProperty('--dl',  (-Math.random() * 8).toFixed(1) + 's');
        root.appendChild(s);
      }
    }

    /* ----- Dots ----- */
    const dots = originals.map((_, i) => {
      const d = document.createElement('button');
      d.type = 'button';
      d.className = 'dot';
      d.setAttribute('role', 'tab');
      d.setAttribute('aria-label', `Go to slide ${i + 1}`);
      d.addEventListener('click', () => go(i));
      dotsWrap.appendChild(d);
      return d;
    });

    /* ----- State ----- */
    let step = 0;          // whole steps rotated (can go negative / past N)
    let rot = 0;           // current angle in degrees (fractional while dragging)
    let timer = null;
    let hovering = false;

    function layout() {
      const w = root.clientWidth * (innerWidth <= 900 ? 0.56 : 0.42);
      const r = (w / 2) / Math.tan(Math.PI / N) * 1.08;
      root.style.setProperty('--w', w.toFixed(1) + 'px');
      root.style.setProperty('--r', r.toFixed(1) + 'px');
    }

    function render() {
      root.style.setProperty('--rot', rot.toFixed(2));
      const front = mod(Math.round(rot / theta), N);
      faces.forEach((f, i) => {
        let d = mod(i - front, N);
        d = Math.min(d, N - d);
        f.dataset.d = d;
        f.classList.toggle('is-active', d === 0);
        const hidden = d !== 0 || i >= n;
        f.setAttribute('aria-hidden', hidden);
      });
    }

    function restartDot() {
      const cur = mod(Math.round(rot / theta), n);
      dots.forEach((d, i) => {
        d.classList.remove('is-active');
        d.setAttribute('aria-selected', i === cur);
      });
      void dots[cur].offsetWidth;                 // restart progress animation
      dots[cur].classList.add('is-active');
    }

    function setStep(s) {
      step = s;
      rot = step * theta;
      render();
      restartDot();
      schedule();
    }

    function go(i) {                               // jump to real slide i by the shortest way round
      let delta = mod(i - mod(step, n), n);
      if (delta > n / 2) delta -= n;
      setStep(step + delta);
    }

    function schedule() {
      clearTimeout(timer);
      if (hovering || document.hidden) return;
      timer = setTimeout(() => setStep(step + 1), INTERVAL);
    }

    function pause()  { hovering = true;  root.classList.add('is-paused');    clearTimeout(timer); }
    function resume() { hovering = false; root.classList.remove('is-paused'); restartDot(); schedule(); }

    root.addEventListener('mouseenter', pause);
    root.addEventListener('mouseleave', resume);
    root.addEventListener('focusin',    pause);
    root.addEventListener('focusout',   resume);
    document.addEventListener('visibilitychange', () => document.hidden ? clearTimeout(timer) : schedule());

    prevBtn.addEventListener('click', () => setStep(step - 1));
    nextBtn.addEventListener('click', () => setStep(step + 1));
    root.addEventListener('keydown', e => {
      if (e.key === 'ArrowLeft')  setStep(step - 1);
      if (e.key === 'ArrowRight') setStep(step + 1);
    });

    /* ----- Brown glow on click / tap (colors live in cylinder.css) ----- */
    function glow(e) {
      if (reduceMotion) return;
      const rect = root.getBoundingClientRect();
      const ripple = document.createElement('span');
      ripple.className = 'glow-ripple';
      ripple.style.left = (e.clientX - rect.left) + 'px';
      ripple.style.top  = (e.clientY - rect.top)  + 'px';
      root.appendChild(ripple);
      ripple.addEventListener('animationend', () => ripple.remove());

      root.classList.remove('is-glowing');
      void root.offsetWidth;
      root.classList.add('is-glowing');
    }

    /* ----- Drag to spin the cylinder / click to advance ----- */
    const PX_PER_DEG = 3.2;
    let startX = 0, startRot = 0, moved = false;

    function onMove(e) {
      const dx = e.clientX - startX;
      if (!moved && Math.abs(dx) > 6) {
        moved = true;
        root.classList.add('is-dragging');
        clearTimeout(timer);
      }
      if (!moved) return;
      rot = startRot - dx / PX_PER_DEG;
      render();
    }

    function end(e) {
      window.removeEventListener('pointermove', onMove);
      window.removeEventListener('pointerup', end);
      window.removeEventListener('pointercancel', end);
      root.classList.remove('is-dragging');
      if (moved) {
        setStep(Math.round(rot / theta));          // snap to the nearest face
      } else if (e.type === 'pointerup' && !(e.target.closest && e.target.closest('.carousel-btn, .dot, a'))) {
        setStep(step + 1);                         // simple click / tap
      }
    }

    root.addEventListener('pointerdown', e => {
      if (e.target.closest('.carousel-btn, .dot')) return;
      glow(e);
      startX = e.clientX;
      startRot = rot;
      moved = false;
      window.addEventListener('pointermove', onMove);
      window.addEventListener('pointerup', end);
      window.addEventListener('pointercancel', end);
    });

    /* ----- Mouse tilt (desktop only) ----- */
    if (finePointer && !reduceMotion) {
      root.addEventListener('pointermove', e => {
        if (root.classList.contains('is-dragging')) return;
        const rect = root.getBoundingClientRect();
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        root.style.setProperty('--tilt', (-3 - y * 8).toFixed(2) + 'deg');
      });
      root.addEventListener('pointerleave', () => root.style.setProperty('--tilt', '-3deg'));
    }

    addEventListener('resize', layout);

    /* ----- Start, with a full-spin intro ----- */
    layout();
    if (reduceMotion) {
      setStep(0);
    } else {
      rot = -360;
      render();
      void root.offsetWidth;
      root.classList.add('is-intro');
      requestAnimationFrame(() => {
        setStep(0);
        setTimeout(() => root.classList.remove('is-intro'), 2700);
      });
    }
  });
})();

/* =========================================================
   Joié Café — Reservation page
   1) Clickable floor plan  -> fills the Table number field
   2) Clickable calendar + time slots
   3) Confirm Reservation -> opens the Instapay / payment section
   4) Confirm Payment -> saves booking + emails the customer (EmailJS)
   (scroll reveal, header shadow and mobile menu come from script.js)
   ========================================================= */

/* ---------------------------------------------------------
   EMAIL SETTINGS — fill these in (free account at emailjs.com)
   Until they are filled in, the booking still completes but no
   email is sent, and the confirmation dialog says so.
   --------------------------------------------------------- */
const EMAILJS = {
  publicKey:  '',   // Account > API keys > Public Key
  serviceId:  '',   // Email Services > your connected Gmail/Outlook/etc.
  templateId: ''    // Email Templates > your template (To Email = {{to_email}})
};

const DEPOSIT_PER_GUEST = 150;      // ₱ per guest, deducted from the bill
const MAX_GUESTS = 8;
const SLOT_START = 7 * 60;          // 7:00 AM
const SLOT_END = 21 * 60;           // 9:00 PM last seating
const HOLD_MINUTES = 90;            // how long a booking blocks a table
const BOOK_AHEAD_DAYS = 60;

/* ---------- Tables (x, y = centre on the 600x540 plan) ---------- */
const TABLES = [
  { id: 'T1',  cap: 2, shape: 'round', x: 62,  y: 205, zone: 'Window side' },
  { id: 'T2',  cap: 2, shape: 'round', x: 62,  y: 285, zone: 'Window side' },
  { id: 'T3',  cap: 2, shape: 'round', x: 62,  y: 365, zone: 'Window side' },
  { id: 'T4',  cap: 2, shape: 'round', x: 62,  y: 445, zone: 'Window side' },
  { id: 'T5',  cap: 4, shape: 'square', x: 185, y: 215, zone: 'Main floor' },
  { id: 'T6',  cap: 4, shape: 'square', x: 185, y: 335, zone: 'Main floor' },
  { id: 'T7',  cap: 4, shape: 'square', x: 185, y: 445, zone: 'Main floor' },
  { id: 'T8',  cap: 4, shape: 'square', x: 335, y: 215, zone: 'Main floor' },
  { id: 'T9',  cap: 4, shape: 'square', x: 335, y: 335, zone: 'Main floor' },
  { id: 'T10', cap: 6, shape: 'rect', w: 96,  h: 52, x: 495, y: 175, zone: 'Garden side' },
  { id: 'T11', cap: 6, shape: 'rect', w: 96,  h: 52, x: 495, y: 305, zone: 'Garden side' },
  { id: 'T12', cap: 8, shape: 'rect', w: 120, h: 54, x: 495, y: 435, zone: 'Group table' }
];

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const NS = 'http://www.w3.org/2000/svg';

const state = { guests: 2, table: null, date: null, time: null, month: null, ref: null };

/* ---------- helpers ---------- */
const pad = n => String(n).padStart(2, '0');
const toKey = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
const fromKey = k => { const [y, m, d] = k.split('-').map(Number); return new Date(y, m - 1, d); };
const toMin = t => { const [h, m] = t.split(':').map(Number); return h * 60 + m; };
const fmtTime = t => { const [h, m] = t.split(':').map(Number); return `${((h + 11) % 12) + 1}:${pad(m)} ${h < 12 ? 'AM' : 'PM'}`; };
const fmtDate = k => fromKey(k).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
const peso = n => '₱' + n.toLocaleString('en-PH', { minimumFractionDigits: 2 });
const tableById = id => TABLES.find(t => t.id === id);
const today0 = () => { const d = new Date(); d.setHours(0, 0, 0, 0); return d; };
const deposit = () => state.guests * DEPOSIT_PER_GUEST;
const PH_MOBILE = /^(\+?63|0)9\d{9}$/;

/* bookings are remembered in this browser so reserved tables show on the plan */
const store = {
  get() { try { return JSON.parse(localStorage.getItem('joie_bookings') || '[]'); } catch { return []; } },
  add(b) { try { localStorage.setItem('joie_bookings', JSON.stringify([...this.get(), b])); } catch {} }
};
const isReserved = (tableId, date, time) =>
  !!(date && time) && store.get().some(b => b.table === tableId && b.date === date &&
    Math.abs(toMin(b.time) - toMin(time)) < HOLD_MINUTES);

/* =========================================================
   1) FLOOR PLAN
   ========================================================= */
const svg = $('#floorplan');
const el = (name, attrs = {}, parent) => {
  const n = document.createElementNS(NS, name);
  for (const k in attrs) n.setAttribute(k, attrs[k]);
  if (parent) parent.appendChild(n);
  return n;
};

function chairPositions(t) {
  const out = [];
  if (t.shape === 'rect') {
    const top = Math.ceil(t.cap / 2), bot = t.cap - top;
    const row = (n, y) => { for (let i = 0; i < n; i++) out.push([t.x - t.w / 2 + (t.w / (n + 1)) * (i + 1), y]); };
    row(top, t.y - t.h / 2 - 9); row(bot, t.y + t.h / 2 + 9);
  } else {
    const r = t.shape === 'round' ? 30 : 36;
    for (let i = 0; i < t.cap; i++) {
      const a = (Math.PI * 2 * i) / t.cap - Math.PI / 2;
      out.push([t.x + Math.cos(a) * r, t.y + Math.sin(a) * r]);
    }
  }
  return out;
}

function drawPlan() {
  el('rect', { class: 'room', x: 12, y: 12, width: 576, height: 516, rx: 26 }, svg);
  el('rect', { class: 'zone', x: 28, y: 28, width: 190, height: 100, rx: 16 }, svg);
  el('text', { class: 'zone-label', x: 123, y: 84 }, svg).textContent = 'Flower Studio';
  el('rect', { class: 'zone zone--bar', x: 320, y: 28, width: 252, height: 56, rx: 14 }, svg);
  el('text', { class: 'zone-label', x: 446, y: 61 }, svg).textContent = 'Coffee & Pastry Bar';
  el('line', { class: 'window', x1: 12, y1: 160, x2: 12, y2: 490 }, svg);
  el('line', { class: 'door', x1: 250, y1: 528, x2: 350, y2: 528 }, svg);
  el('text', { class: 'door-label', x: 300, y: 512 }, svg).textContent = 'ENTRANCE';

  TABLES.forEach(t => {
    const g = el('g', { class: 'tbl', 'data-id': t.id, tabindex: 0, role: 'button' }, svg);
    chairPositions(t).forEach(([cx, cy]) => el('circle', { class: 'chair', cx, cy, r: 6.5 }, g));
    if (t.shape === 'round') el('circle', { class: 'top', cx: t.x, cy: t.y, r: 23 }, g);
    else if (t.shape === 'square') el('rect', { class: 'top', x: t.x - 24, y: t.y - 24, width: 48, height: 48, rx: 9 }, g);
    else el('rect', { class: 'top', x: t.x - t.w / 2, y: t.y - t.h / 2, width: t.w, height: t.h, rx: 12 }, g);
    el('text', { x: t.x, y: t.y + 1 }, g).textContent = t.id;
    el('text', { class: 'seats', x: t.x, y: t.y + 12 }, g).textContent = t.cap + ' seats';
    el('title', {}, g);
    g.addEventListener('click', () => chooseTable(t.id));
    g.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chooseTable(t.id); }
    });
  });
}

function refreshTables() {
  let cleared = false;
  $$('.tbl', svg).forEach(g => {
    const t = tableById(g.dataset.id);
    const reserved = isReserved(t.id, state.date, state.time);
    const small = t.cap < state.guests;
    g.classList.toggle('is-reserved', reserved);
    g.classList.toggle('is-small', small && !reserved);
    g.classList.toggle('is-selected', state.table === t.id);
    g.setAttribute('aria-pressed', state.table === t.id);
    g.setAttribute('aria-label', `Table ${t.id}, ${t.cap} seats, ${t.zone}${reserved ? ', reserved' : small ? ', too small' : ''}`);
    $('title', g).textContent = `${t.id} · ${t.cap} seats · ${t.zone}` + (reserved ? ' · Reserved' : small ? ' · Too small for your group' : '');
    if (state.table === t.id && (reserved || small)) cleared = true;
  });
  if (cleared) {
    state.table = null;
    syncTableField();
    $$('.tbl', svg).forEach(g => g.classList.remove('is-selected'));
    $('#plan-hint').textContent = 'Your table is no longer available — please pick another.';
  }
}

function chooseTable(id) {
  const t = tableById(id);
  if (isReserved(id, state.date, state.time)) { $('#plan-hint').textContent = `${id} is already reserved at that time.`; return; }
  if (t.cap < state.guests) { $('#plan-hint').textContent = `${id} seats ${t.cap}. Pick a bigger table for ${state.guests} guests.`; return; }
  state.table = id;
  syncTableField(true);
  refreshTables();
  $('#plan-hint').textContent = `Table ${id} selected.`;
}

function syncTableField(flash) {
  const f = $('#f-table');
  const t = state.table && tableById(state.table);
  f.value = t ? `${t.id} (${t.zone}, seats ${t.cap})` : '';
  f.classList.toggle('has-value', !!t);
  if (flash) { f.classList.remove('has-value'); void f.offsetWidth; f.classList.add('has-value'); }
}

/* =========================================================
   2) GUESTS, CALENDAR, TIME SLOTS
   ========================================================= */
function setGuests(n) {
  state.guests = Math.min(MAX_GUESTS, Math.max(1, n));
  $('#g-count').textContent = state.guests;
  refreshTables();
}
$('#g-minus').addEventListener('click', () => setGuests(state.guests - 1));
$('#g-plus').addEventListener('click', () => setGuests(state.guests + 1));

function renderCalendar() {
  const cal = $('#cal');
  const first = new Date(state.month.getFullYear(), state.month.getMonth(), 1);
  const days = new Date(first.getFullYear(), first.getMonth() + 1, 0).getDate();
  const t0 = today0();
  const last = new Date(t0); last.setDate(last.getDate() + BOOK_AHEAD_DAYS);
  const thisMonth = new Date(t0.getFullYear(), t0.getMonth(), 1);

  cal.innerHTML = '';
  const head = document.createElement('div'); head.className = 'cal-head';
  const mk = (txt, label) => { const b = document.createElement('button'); b.type = 'button'; b.className = 'cal-nav'; b.textContent = txt; b.setAttribute('aria-label', label); return b; };
  const prev = mk('‹', 'Previous month'), next = mk('›', 'Next month');
  const title = document.createElement('strong');
  title.textContent = first.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
  prev.disabled = first <= thisMonth;
  next.disabled = new Date(first.getFullYear(), first.getMonth() + 1, 1) > last;
  prev.onclick = () => { state.month = new Date(first.getFullYear(), first.getMonth() - 1, 1); renderCalendar(); };
  next.onclick = () => { state.month = new Date(first.getFullYear(), first.getMonth() + 1, 1); renderCalendar(); };
  head.append(prev, title, next);
  cal.appendChild(head);

  const grid = document.createElement('div'); grid.className = 'cal-grid';
  ['S', 'M', 'T', 'W', 'T', 'F', 'S'].forEach(d => { const s = document.createElement('div'); s.className = 'cal-dow'; s.textContent = d; grid.appendChild(s); });
  for (let i = 0; i < first.getDay(); i++) { const b = document.createElement('span'); b.className = 'cal-day cal-blank'; grid.appendChild(b); }
  for (let d = 1; d <= days; d++) {
    const date = new Date(first.getFullYear(), first.getMonth(), d);
    const key = toKey(date);
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'cal-day'; b.textContent = d;
    b.disabled = date < t0 || date > last;
    if (key === toKey(t0)) b.classList.add('is-today');
    if (key === state.date) b.classList.add('is-selected');
    b.setAttribute('aria-label', fmtDate(key));
    b.onclick = () => selectDate(key);
    grid.appendChild(b);
  }
  cal.appendChild(grid);
}

function selectDate(key) {
  state.date = key;
  $('#f-date').value = key;
  $('#picked-date').textContent = fmtDate(key);
  if (state.time && !slotAllowed(state.time)) { state.time = null; $('#f-time').value = ''; }
  renderCalendar();
  renderSlots();
  refreshTables();
}

function slotAllowed(t) {
  if (state.date === toKey(today0())) {
    const now = new Date();
    return toMin(t) > now.getHours() * 60 + now.getMinutes() + 30;
  }
  return true;
}

function renderSlots() {
  const wrap = $('#slots');
  wrap.innerHTML = '';
  if (!state.date) {
    wrap.innerHTML = '<p class="slots-empty">Choose a date to see available times.</p>';
    $('#picked-time').textContent = 'Select a date first';
    return;
  }
  let any = false;
  for (let m = SLOT_START; m <= SLOT_END; m += 30) {
    const t = `${pad(Math.floor(m / 60))}:${pad(m % 60)}`;
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'slot'; b.textContent = fmtTime(t); b.dataset.t = t;
    b.setAttribute('role', 'option');
    b.disabled = !slotAllowed(t);
    if (!b.disabled) any = true;
    if (t === state.time) b.classList.add('is-selected');
    b.onclick = () => selectTime(t);
    wrap.appendChild(b);
  }
  if (!any) wrap.innerHTML = '<p class="slots-empty">No more times today — please pick another date.</p>';
  $('#picked-time').textContent = state.time ? fmtTime(state.time) : 'No time selected';
}

function selectTime(t) {
  state.time = t;
  $('#f-time').value = t;
  $('#picked-time').textContent = fmtTime(t);
  $$('.slot').forEach(b => b.classList.toggle('is-selected', b.dataset.t === t));
  refreshTables();
}

/* =========================================================
   3) CONFIRM RESERVATION -> payment section
   ========================================================= */
const first = () => $('#f-first').value.trim();
const last = () => $('#f-last').value.trim();
const fullName = () => `${first()} ${last()}`.trim();

function summaryDL(extra) {
  const t = tableById(state.table);
  const rows = [
    ['Name', fullName()],
    ['Table', `${t.id} · ${t.zone}`],
    ['Date', fmtDate(state.date)],
    ['Time', fmtTime(state.time)],
    ['Guests', state.guests]
  ];
  if (extra) rows.push(...extra);
  const dl = document.createElement('dl');
  rows.forEach(([k, v]) => {
    const dt = document.createElement('dt'); dt.textContent = k;
    const dd = document.createElement('dd'); dd.textContent = v;
    dl.append(dt, dd);
  });
  return dl;
}

function lockReservation(on) {
  $('#reserve-form').classList.toggle('is-locked', on);
  $('#plan-wrap').classList.toggle('is-locked', on);
  $('#reserve-btn').disabled = on;
  $('#reserve-btn').textContent = on ? 'Reservation Confirmed ✓' : 'Confirm Reservation';
}

$('#reserve-form').addEventListener('submit', e => {
  e.preventDefault();
  const msg = $('#msg-1');
  $$('#reserve-form .pill').forEach(i => i.classList.remove('is-invalid'));
  const bad = (sel, text) => { $(sel).classList.add('is-invalid'); $(sel).focus(); msg.textContent = text; };

  if (!state.table) { msg.textContent = 'Please choose a table on the floor plan.'; $('#plan-wrap').scrollIntoView({ behavior: 'smooth', block: 'center' }); return; }
  if (first().length < 2) return bad('#f-first', 'Please enter your first name.');
  if (last().length < 1) return bad('#f-last', 'Please enter your last name.');
  if (!state.date) { msg.textContent = 'Please choose a date.'; return; }
  if (!state.time) { msg.textContent = 'Please choose a time.'; return; }
  if (isReserved(state.table, state.date, state.time)) { msg.textContent = 'That table was just reserved. Please pick another.'; refreshTables(); return; }

  msg.textContent = '';
  $('#qr-amount').textContent = peso(deposit());
  const box = $('#summary'); box.innerHTML = ''; box.appendChild(summaryDL());
  $('#pay-btn').textContent = `Confirm Payment · ${peso(deposit())}`;

  lockReservation(true);
  const row = $('#pay-row');
  row.hidden = false;
  setTimeout(() => row.scrollIntoView({ behavior: 'smooth', block: 'start' }), 80);
});

$('#back-1').addEventListener('click', () => {
  $('#pay-row').hidden = true;
  lockReservation(false);
  $('#booking').scrollIntoView({ behavior: 'smooth', block: 'start' });
});

/* =========================================================
   4) CONFIRM PAYMENT -> save booking -> send email
   ========================================================= */
async function sendConfirmationEmail(params) {
  const ready = EMAILJS.publicKey && EMAILJS.serviceId && EMAILJS.templateId && window.emailjs;
  if (!ready) return { ok: false, reason: 'not-configured' };
  try {
    await emailjs.send(EMAILJS.serviceId, EMAILJS.templateId, params, { publicKey: EMAILJS.publicKey });
    return { ok: true };
  } catch (err) {
    console.error('EmailJS error', err);
    return { ok: false, reason: 'error' };
  }
}

$('#pay-form').addEventListener('submit', async e => {
  e.preventDefault();
  const msg = $('#msg-2');
  $$('#pay-form .pill').forEach(i => i.classList.remove('is-invalid'));
  const bad = (sel, text) => { $(sel).classList.add('is-invalid'); $(sel).focus(); msg.textContent = text; };

  const payRef = $('#p-ref').value.trim();
  const email = $('#p-email').value.trim();
  const phone = $('#p-phone').value.trim();
  if (!/^[A-Za-z0-9-]{6,}$/.test(payRef.replace(/\s/g, ''))) return bad('#p-ref', 'Enter the reference number from your Instapay receipt.');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) return bad('#p-email', 'Enter a valid email so we can send your confirmation.');
  if (!PH_MOBILE.test(phone.replace(/[\s-]/g, ''))) return bad('#p-phone', 'Enter a valid PH mobile number (e.g. 09171234567).');
  if (isReserved(state.table, state.date, state.time)) { msg.textContent = 'Sorry, this table was just taken. Please edit your reservation.'; return; }

  msg.textContent = '';
  const btn = $('#pay-btn');
  btn.disabled = true; btn.textContent = 'Confirming payment…';
  await new Promise(r => setTimeout(r, 900));

  const t = tableById(state.table);
  const d = new Date();
  state.ref = `JOIE-${String(d.getFullYear()).slice(2)}${pad(d.getMonth() + 1)}${pad(d.getDate())}-${Math.random().toString(36).slice(2, 6).toUpperCase()}`;
  const booking = {
    ref: state.ref, table: t.id, date: state.date, time: state.time, guests: state.guests,
    name: fullName(), email, phone, note: $('#p-note').value.trim(), payRef, amount: deposit()
  };
  store.add(booking);

  btn.textContent = 'Sending confirmation email…';
  const result = await sendConfirmationEmail({
    to_email: email,
    to_name: first(),
    reference: booking.ref,
    payment_reference: payRef,
    table: `${t.id} (${t.zone}, seats ${t.cap})`,
    date: fmtDate(booking.date),
    time: fmtTime(booking.time),
    guests: String(booking.guests),
    amount: peso(booking.amount),
    phone,
    notes: booking.note || 'None',
    cafe_address: 'Unit 4, Heritage Plaza, Cor. Acacia Avenue, Makati City, Metro Manila',
    cafe_phone: '+63 (02) 8892-JOIE'
  });

  $('#done-ref').textContent = booking.ref;
  const box = $('#done-summary'); box.innerHTML = '';
  box.appendChild(summaryDL([['Paid', peso(booking.amount)], ['Instapay ref', payRef]]));
  const status = $('#email-status');
  status.classList.toggle('is-warn', !result.ok);
  status.textContent = result.ok
    ? `A confirmation email was sent to ${email}.`
    : result.reason === 'not-configured'
      ? 'Reservation saved. Email is not set up yet — add your EmailJS keys in reservation.js to send confirmations.'
      : 'Reservation saved, but the confirmation email could not be sent. Please screenshot this page or call us.';

  btn.disabled = false;
  btn.textContent = 'Confirm Payment';
  refreshTables();
  $('#done-modal').hidden = false;
});

/* ----- Start over ----- */
$('#new-res').addEventListener('click', () => {
  $('#done-modal').hidden = true;
  $('#reserve-form').reset(); $('#pay-form').reset();
  Object.assign(state, { table: null, date: null, time: null, guests: 2 });
  $('#g-count').textContent = 2;
  $('#f-date').value = ''; $('#f-time').value = '';
  $('#picked-date').textContent = 'No date selected';
  $('#pay-row').hidden = true;
  lockReservation(false);
  syncTableField();
  $('#plan-hint').textContent = 'Tap a table to select it.';
  renderCalendar(); renderSlots(); refreshTables();
  $('#booking').scrollIntoView({ behavior: 'smooth', block: 'start' });
});

/* ---------- init ---------- */
(() => {
  const t = today0();
  state.month = new Date(t.getFullYear(), t.getMonth(), 1);
  drawPlan();
  renderCalendar();
  renderSlots();
  refreshTables();
})();
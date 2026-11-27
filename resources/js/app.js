import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatNumber,
  formatDate,
  formatDateTime,
  formatTime,
  fromNow,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const BK = window.BK || {};

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
function touchLang() {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
}
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('dateTime', () => (iso) => {
  touchLang();
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return formatTime(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  touchLang();
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});

// ─── UI store — key: bk-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('bk-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('bk-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    // Surface the cookie banner on first visit (no choice persisted yet).
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: bk-auth ───────────────────────────────────────────────
// Mirrors booking/react stores/auth.ts (demo admin@agenda.com / demo123).
Alpine.store('auth', {
  user: load('bk-auth', { user: null }).user ?? null,

  init() {
    // Sync from server session (set on the page) on first load if present.
    if (BK.user && !this.user) {
      this.user = BK.user;
    }
    Alpine.effect(() => {
      this.user;
      save('bk-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Booking wizard store — key: bk-booking ──────────────────────────────────
// Mirrors booking/react stores/booking.ts. Steps:
//   0 service → 1 professional → 2 date+time → 3 details → 4 confirmation
const EMPTY_CONTACT = { name: '', email: '', phone: '', notes: '' };
const savedBooking = load('bk-booking', {});
Alpine.store('booking', {
  step: savedBooking.step ?? 0,
  serviceId: savedBooking.serviceId ?? null,
  professionalId: savedBooking.professionalId ?? null,
  date: savedBooking.date ?? null,
  time: savedBooking.time ?? null,
  contact: savedBooking.contact ?? { ...EMPTY_CONTACT },

  init() {
    Alpine.effect(() => {
      this.step;
      this.serviceId;
      this.professionalId;
      this.date;
      this.time;
      this.contact;
      save('bk-booking', {
        step: this.step,
        serviceId: this.serviceId,
        professionalId: this.professionalId,
        date: this.date,
        time: this.time,
        contact: this.contact,
      });
    });
  },
  setStep(step) {
    this.step = step;
  },
  next() {
    this.step = Math.min(this.step + 1, 4);
  },
  back() {
    this.step = Math.max(this.step - 1, 0);
  },
  setService(id) {
    // Changing service invalidates a previously chosen pro/time.
    const changed = this.serviceId !== id;
    this.serviceId = id;
    if (changed) {
      this.professionalId = null;
      this.time = null;
    }
  },
  setProfessional(id) {
    this.professionalId = id;
    this.time = null;
  },
  setDate(date) {
    this.date = date;
    this.time = null;
  },
  setTime(time) {
    this.time = time;
  },
  setContact(patch) {
    this.contact = { ...this.contact, ...patch };
  },
  reset() {
    this.step = 0;
    this.serviceId = null;
    this.professionalId = null;
    this.date = null;
    this.time = null;
    this.contact = { ...EMPTY_CONTACT };
  },
});

// ─── Booking data store — key: bk-data ───────────────────────────────────────
// Mirrors booking/react stores/bk.ts: services / professionals / appointments /
// clients with the same add/update/remove/setStatus logic and id sequence.
let seq = 5000;
const nextId = () => ++seq;

function slugify(name) {
  return String(name)
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

const _beautyIds = ['1521590832167-7bcbfaa6381f','1562322140-8baeececf3df','1503951914875-452162b0f3f1','1604654894610-df63bc536371','1522337360788-8b13dee7a37e','1596755389378-c31d21fd1273','1470259078422-826894b933aa','1600948836101-f9ffda59d250','1516975080664-ed2fc6a32937','1571290274554-6a2eaa771e5f','1522338242992-e1a54906a8da','1633681926022-84c23e8cb2d6'];
const _peopleIds = ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'];
const _cityIds = ['1477959858617-67f85cf4f1df','1496568816309-51d7c20e3b21','1480714378408-67cf0d13bc1b'];
function _imgHash(s) { let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function _imgCat(seed) { const s = String(seed).toLowerCase(); if (/agent|client|user|person|team|member|author|testi|review|avatar|profile|staff|pro-|cli-/.test(s)) return _peopleIds; if (/hero|city|skyline|neighbor|hood|bairro|location|map/.test(s)) return _cityIds; return _beautyIds; }
function serviceImage(seed, w = 800, h = 600) {
  const ids = _imgCat(seed);
  return `https://images.unsplash.com/photo-${ids[_imgHash('svc-' + seed) % ids.length]}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

const savedData = load('bk-data', {});
Alpine.store('bk', {
  services: savedData.services ?? (BK.services || []),
  professionals: savedData.professionals ?? (BK.professionals || []),
  appointments: savedData.appointments ?? (BK.appointments || []),
  clients: savedData.clients ?? (BK.clients || []),

  init() {
    Alpine.effect(() => {
      this.services.length;
      this.professionals.length;
      this.appointments.length;
      this.clients.length;
      save('bk-data', {
        services: this.services,
        professionals: this.professionals,
        appointments: this.appointments,
        clients: this.clients,
      });
    });
  },

  // ── Services ──
  addService(s) {
    const id = nextId();
    const service = {
      ...s,
      id,
      slug: `${slugify(s.name)}-${id}`,
      photo: s.photo ?? serviceImage(`${id}`),
    };
    this.services.unshift(service);
    return service;
  },
  updateService(id, patch) {
    const s = this.services.find((x) => x.id === id);
    if (s) Object.assign(s, patch);
  },
  toggleServiceActive(id) {
    const s = this.services.find((x) => x.id === id);
    if (s) s.active = !s.active;
  },
  removeService(id) {
    const i = this.services.findIndex((s) => s.id === id);
    if (i !== -1) this.services.splice(i, 1);
  },

  // ── Professionals ──
  addProfessional(p) {
    const id = nextId();
    const pro = { ...p, id, slug: `${slugify(p.name)}-${id}` };
    this.professionals.unshift(pro);
    return pro;
  },
  updateProfessional(id, patch) {
    const p = this.professionals.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },
  toggleProfessionalActive(id) {
    const p = this.professionals.find((x) => x.id === id);
    if (p) p.active = !p.active;
  },

  // ── Clients ──
  addClient(c) {
    const id = nextId();
    const client = {
      ...c,
      id,
      avatar: c.avatar ?? `https://images.unsplash.com/photo-${_peopleIds[id % 6]}?w=120&h=120&fit=crop&q=70&auto=format`,
      since: new Date().toISOString().slice(0, 10),
    };
    this.clients.unshift(client);
    return client;
  },

  // ── Appointments ──
  createAppointment(a) {
    const id = nextId();
    const appointment = { ...a, id };
    this.appointments.unshift(appointment);
    return appointment;
  },
  updateAppointment(id, patch) {
    const a = this.appointments.find((x) => x.id === id);
    if (a) Object.assign(a, patch);
  },
  setStatus(id, status) {
    const a = this.appointments.find((x) => x.id === id);
    if (a) a.status = status;
  },
  removeAppointment(id) {
    const i = this.appointments.findIndex((a) => a.id === id);
    if (i !== -1) this.appointments.splice(i, 1);
  },

  // ── Lookups (mirror booking/react data/query.ts) ──
  serviceById(id) {
    if (id == null) return null;
    return this.services.find((s) => s.id === id) || null;
  },
  serviceBySlug(slug) {
    return this.services.find((s) => s.slug === slug) || null;
  },
  professionalById(id) {
    if (id == null) return null;
    return this.professionals.find((p) => p.id === id) || null;
  },
  clientById(id) {
    if (id == null) return null;
    return this.clients.find((c) => c.id === id) || null;
  },
  professionalsForService(serviceId) {
    return this.professionals.filter((p) => p.active && p.serviceIds.includes(serviceId));
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Mirror booking/react src/data/{mock,query}.ts pure functions.

const CATEGORIES = ['cabelo', 'barba', 'estetica', 'unhas', 'massagem', 'saude'];

function ymd(d) {
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}
function dateFromYmd(key) {
  const [y, m, d] = key.split('-').map(Number);
  return new Date(y, m - 1, d);
}
function minutesToLabel(mins) {
  const h = Math.floor(mins / 60);
  const m = mins % 60;
  return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
}

function searchServices(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter(
    (s) => s.name.toLowerCase().includes(q) || s.description.toLowerCase().includes(q)
  );
}

/**
 * Generate the bookable time slots for a professional on a given day.
 * Mirrors booking/react data/query.ts generateSlots().
 */
function generateSlots(professional, service, dayKey, appointments, step = 30) {
  if (!professional || !service) return [];
  const date = dateFromYmd(dayKey);
  const weekday = date.getDay();
  const win = professional.schedule[weekday];
  if (!win) return [];

  const [startH, endH] = win;
  const open = startH * 60;
  const close = endH * 60;

  const busy = appointments
    .filter(
      (a) =>
        a.professionalId === professional.id &&
        a.status !== 'cancelado' &&
        ymd(new Date(a.datetime)) === dayKey
    )
    .map((a) => {
      const d = new Date(a.datetime);
      const s = d.getHours() * 60 + d.getMinutes();
      return [s, s + a.duration];
    });

  const now = new Date();
  const isTodayKey = dayKey === ymd(now);
  const nowMins = now.getHours() * 60 + now.getMinutes();

  const slots = [];
  for (let t = open; t + service.duration <= close; t += step) {
    const overlaps = busy.some(([bs, be]) => t < be && t + service.duration > bs);
    const past = isTodayKey && t <= nowMins;
    slots.push({ label: minutesToLabel(t), start: t, available: !overlaps && !past });
  }
  return slots;
}

function availableSlotCount(professional, service, dayKey, appointments) {
  return generateSlots(professional, service, dayKey, appointments).filter((s) => s.available).length;
}

function appointmentsForDay(list, dayKey) {
  return list
    .filter((a) => ymd(new Date(a.datetime)) === dayKey)
    .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
}

function appointmentsForClient(list, clientId) {
  return list
    .filter((a) => a.clientId === clientId)
    .sort((a, b) => +new Date(b.datetime) - +new Date(a.datetime));
}

function upcomingAppointments(list, limit) {
  const now = Date.now();
  const out = list
    .filter((a) => +new Date(a.datetime) >= now && a.status !== 'cancelado')
    .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
  return limit ? out.slice(0, limit) : out;
}

function pastAppointments(list) {
  const now = Date.now();
  return list
    .filter((a) => +new Date(a.datetime) < now || a.status === 'concluido' || a.status === 'cancelado')
    .sort((a, b) => +new Date(b.datetime) - +new Date(a.datetime));
}

function startOfWeek(d) {
  const out = new Date(d);
  const day = out.getDay();
  const diff = (day + 6) % 7; // Monday as first day
  out.setDate(out.getDate() - diff);
  out.setHours(0, 0, 0, 0);
  return out;
}

function computeMetrics(appointments, professionals) {
  const todayKey = ymd(new Date());
  const weekStart = startOfWeek(new Date());
  const weekEnd = new Date(weekStart);
  weekEnd.setDate(weekEnd.getDate() + 7);

  const today = appointments.filter(
    (a) => ymd(new Date(a.datetime)) === todayKey && a.status !== 'cancelado'
  ).length;

  const inWeek = appointments.filter((a) => {
    const t = +new Date(a.datetime);
    return t >= +weekStart && t < +weekEnd && a.status !== 'cancelado';
  });

  const revenue = inWeek
    .filter((a) => a.status === 'confirmado' || a.status === 'concluido')
    .reduce((s, a) => s + a.price, 0);

  const weekday = new Date().getDay();
  const totalMinutes = professionals
    .filter((p) => p.active)
    .reduce((sum, p) => {
      const w = p.schedule[weekday];
      return sum + (w ? (w[1] - w[0]) * 60 : 0);
    }, 0);
  const bookedMinutes = appointments
    .filter((a) => ymd(new Date(a.datetime)) === todayKey && a.status !== 'cancelado')
    .reduce((s, a) => s + a.duration, 0);
  const occupancy = totalMinutes > 0 ? Math.round((bookedMinutes / totalMinutes) * 100) : 0;

  return { today, week: inWeek.length, revenue, occupancy };
}

function countByService(appointments, services, limit = 5) {
  const counts = new Map();
  for (const a of appointments) {
    if (a.status === 'cancelado') continue;
    counts.set(a.serviceId, (counts.get(a.serviceId) ?? 0) + 1);
  }
  return [...counts.entries()]
    .map(([id, count]) => ({ service: services.find((s) => s.id === id), count }))
    .filter((x) => x.service)
    .sort((a, b) => b.count - a.count)
    .slice(0, limit);
}

function countByStatus(appointments) {
  const out = { pendente: 0, confirmado: 0, concluido: 0, cancelado: 0 };
  for (const a of appointments) out[a.status]++;
  return out;
}

window.bkHelpers = {
  CATEGORIES,
  slugify,
  serviceImage,
  ymd,
  dateFromYmd,
  searchServices,
  generateSlots,
  availableSlotCount,
  appointmentsForDay,
  appointmentsForClient,
  upcomingAppointments,
  pastAppointments,
  computeMetrics,
  countByService,
  countByStatus,
  revenueSeries: () => BK.revenueSeries || { categories: [], appointments: [], revenue: [] },
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();

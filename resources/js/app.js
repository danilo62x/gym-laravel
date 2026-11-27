import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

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

const GY = window.GY || {};

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: gy-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('gy-ui', {});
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
      save('gy-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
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

// ─── Auth store — key: gy-auth ───────────────────────────────────────────────
Alpine.store('auth', {
  user: load('gy-auth', { user: null }).user ?? null,

  init() {
    if (GY.user && !this.user) {
      this.user = GY.user;
    }
    Alpine.effect(() => {
      this.user;
      save('gy-auth', { user: this.user });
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

// ─── Gym data store — key: gy-gym ────────────────────────────────────────────
// Mirrors gym/react stores/gym.ts: students / plans / classes / instructors /
// modalities / workouts / checkins / payments + studentFilters, with the same
// add/update/remove/enroll/book/assign/checkIn/registerPayment logic & id seq.
let seq = 1000;
const nextId = () => ++seq;
const _IMG_GY = { fitness: ['1534438327276-14e5300c3a48','1571019614242-c5c5dee9f50b','1517836357463-d25dfeac3438','1583454110551-21f2fa2afe61','1605296867304-46d5465a13f1','1526506118085-60ce8714f8c5','1594737625785-a6cbdabd333c','1574680096145-d05b474e2155','1506629082955-511b1aa562c8','1581009137042-c552e485697a','1489944440615-453fc2b6a9a9','1540497077202-7c8a3999166f'], people: ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'] };
function _gyHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function _gyImg(seed, w, h) { const ids = /inst|tutor|staff|avatar|profile/.test(String(seed).toLowerCase()) ? _IMG_GY.people : _IMG_GY.fitness; return `https://images.unsplash.com/photo-${ids[_gyHash(seed) % ids.length]}?w=${w}&h=${h}&fit=crop&q=70&auto=format`; }
const photo = (id) => _gyImg('s' + id, 160, 160);
const todayIso = () => new Date().toISOString().slice(0, 10);

const savedData = load('gy-gym', {});
Alpine.store('gym', {
  students: savedData.students ?? (GY.students || []),
  plans: savedData.plans ?? (GY.plans || []),
  classes: savedData.classes ?? (GY.classes || []),
  instructors: GY.instructors || [],
  modalities: GY.modalities || [],
  workouts: savedData.workouts ?? (GY.workouts || []),
  checkins: savedData.checkins ?? (GY.checkins || []),
  payments: savedData.payments ?? (GY.payments || []),
  studentFilters: savedData.studentFilters ?? { query: '', status: '', planId: '' },

  init() {
    Alpine.effect(() => {
      this.students.length;
      this.plans.length;
      this.classes.length;
      this.workouts.length;
      this.checkins.length;
      this.payments.length;
      this.studentFilters.query;
      this.studentFilters.status;
      this.studentFilters.planId;
      save('gy-gym', {
        students: this.students,
        plans: this.plans,
        classes: this.classes,
        workouts: this.workouts,
        checkins: this.checkins,
        payments: this.payments,
        studentFilters: this.studentFilters,
      });
    });
  },

  // ── Students ──
  addStudent(s) {
    const id = nextId();
    const student = { ...s, id, photo: photo(id), frequency: 0, workoutId: null };
    this.students.unshift(student);
    return student;
  },
  updateStudent(id, patch) {
    const s = this.students.find((x) => x.id === id);
    if (s) Object.assign(s, patch);
  },
  removeStudent(id) {
    const i = this.students.findIndex((s) => s.id === id);
    if (i !== -1) this.students.splice(i, 1);
  },
  setStudentFilters(patch) {
    this.studentFilters = { ...this.studentFilters, ...patch };
  },

  // ── Plans / enrollment ──
  enroll(studentId, planId) {
    const s = this.students.find((x) => x.id === studentId);
    if (s) {
      s.planId = planId;
      if (s.status === 'inativo') s.status = 'ativo';
    }
  },
  addPlan(p) {
    const id = nextId();
    const plan = { ...p, id };
    this.plans.push(plan);
    return plan;
  },
  updatePlan(id, patch) {
    const p = this.plans.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },

  // ── Classes ──
  addClass(c) {
    const id = nextId();
    const gymClass = { ...c, id, enrolled: 0 };
    this.classes.push(gymClass);
    return gymClass;
  },
  bookClass(classId) {
    const cls = this.classes.find((c) => c.id === classId);
    if (!cls || cls.enrolled >= cls.capacity) return false;
    cls.enrolled += 1;
    return true;
  },
  cancelClass(classId) {
    const cls = this.classes.find((c) => c.id === classId);
    if (cls) cls.enrolled = Math.max(0, cls.enrolled - 1);
  },

  // ── Workouts ──
  addWorkout(w) {
    const id = nextId();
    const workout = { ...w, id };
    this.workouts.unshift(workout);
    return workout;
  },
  updateWorkout(id, patch) {
    const w = this.workouts.find((x) => x.id === id);
    if (w) Object.assign(w, patch);
  },
  assignWorkout(studentId, workoutId) {
    const s = this.students.find((x) => x.id === studentId);
    if (s) s.workoutId = workoutId;
  },

  // ── Check-in ──
  checkIn(studentId) {
    const check = { id: nextId(), studentId, at: new Date().toISOString() };
    this.checkins.unshift(check);
    const s = this.students.find((x) => x.id === studentId);
    if (s) s.frequency += 1;
    return check;
  },

  // ── Payments ──
  registerPayment(paymentId) {
    const pay = this.payments.find((p) => p.id === paymentId);
    if (pay) {
      pay.status = 'pago';
      pay.paidAt = todayIso();
      const s = this.students.find((x) => x.id === pay.studentId);
      if (s && s.status === 'inadimplente') s.status = 'ativo';
    }
  },

  // ── Lookups ──
  planName(id) {
    return this.plans.find((p) => p.id === id)?.name ?? '—';
  },
  modalityById(id) {
    return this.modalities.find((m) => m.id === id) || null;
  },
  instructorName(id) {
    return this.instructors.find((i) => i.id === id)?.name ?? '';
  },
});

// ─── Shared query/format helpers (mirror gym/react query.ts + format.ts) ─────
function ymd(d) {
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}
function isToday(iso) {
  return new Date(iso).toDateString() === new Date().toDateString();
}

window.gyHelpers = {
  ymd,
  isToday,

  searchStudents(list, query) {
    const q = (query || '').trim().toLowerCase();
    if (!q) return list;
    return list.filter((s) => s.name.toLowerCase().includes(q) || s.email.toLowerCase().includes(q));
  },
  filterStudents(list, f) {
    let out = list;
    if (f.query) out = this.searchStudents(out, f.query);
    if (f.status) out = out.filter((s) => s.status === f.status);
    if (f.planId) out = out.filter((s) => String(s.planId) === String(f.planId));
    return out;
  },
  paginate(list, page, pageSize) {
    const start = (page - 1) * pageSize;
    return list.slice(start, start + pageSize);
  },

  // Classes (weekly grid)
  classesByWeekday(list) {
    const out = { 0: [], 1: [], 2: [], 3: [], 4: [], 5: [], 6: [] };
    for (const c of list) (out[c.weekday] ??= []).push(c);
    for (const k of Object.keys(out)) out[+k].sort((a, b) => a.start.localeCompare(b.start));
    return out;
  },
  classTimeSlots(list) {
    return Array.from(new Set(list.map((c) => c.start))).sort((a, b) => a.localeCompare(b));
  },
  classOccupancy(c) {
    return Math.round((c.enrolled / c.capacity) * 100);
  },

  // Check-ins
  todayCheckins(list) {
    return list.filter((c) => isToday(c.at)).sort((a, b) => +new Date(b.at) - +new Date(a.at));
  },
  frequencySeries(list, days = 14) {
    const buckets = {};
    const order = [];
    for (let i = days - 1; i >= 0; i--) {
      const d = new Date();
      d.setDate(d.getDate() - i);
      const key = ymd(d);
      buckets[key] = 0;
      order.push(key);
    }
    for (const c of list) {
      const key = ymd(new Date(c.at));
      if (key in buckets) buckets[key]++;
    }
    return {
      categories: order.map((k) => {
        const [, m, day] = k.split('-');
        return `${day}/${m}`;
      }),
      data: order.map((k) => buckets[k]),
    };
  },

  // Modalities popularity
  popularModalities(classes) {
    const map = new Map();
    for (const c of classes) map.set(c.modality, (map.get(c.modality) ?? 0) + c.enrolled);
    return Array.from(map.entries())
      .map(([modality, enrolled]) => ({ modality, enrolled }))
      .sort((a, b) => b.enrolled - a.enrolled);
  },

  // Payments / financials
  currentCompetence() {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
  },
  revenueThisMonth(list) {
    const comp = this.currentCompetence();
    return list.filter((p) => p.competence === comp && p.status === 'pago').reduce((s, p) => s + p.amount, 0);
  },
  overdueAmount(list) {
    return list.filter((p) => p.status === 'atrasado').reduce((s, p) => s + p.amount, 0);
  },
  pendingThisMonth(list) {
    const comp = this.currentCompetence();
    return list.filter((p) => p.competence === comp && p.status === 'pendente').reduce((s, p) => s + p.amount, 0);
  },
  paymentsForStudent(list, studentId) {
    return list.filter((p) => p.studentId === studentId).sort((a, b) => b.competence.localeCompare(a.competence));
  },

  // Due soon & birthdays
  dueSoon(students, days = 7) {
    const now = new Date();
    const out = [];
    for (const s of students) {
      if (s.status === 'inativo') continue;
      const due = new Date(now.getFullYear(), now.getMonth(), s.dueDay);
      if (due < now) due.setMonth(due.getMonth() + 1);
      const diff = (due.getTime() - now.getTime()) / 86400000;
      if (diff <= days) out.push({ student: s, due });
    }
    return out.sort((a, b) => +a.due - +b.due);
  },
  birthdaysSoon(students, days = 30) {
    const now = new Date();
    const out = [];
    for (const s of students) {
      const [, m, d] = s.birthDate.split('-').map(Number);
      let date = new Date(now.getFullYear(), m - 1, d);
      if (date < new Date(now.getFullYear(), now.getMonth(), now.getDate())) {
        date = new Date(now.getFullYear() + 1, m - 1, d);
      }
      const diff = (date.getTime() - now.getTime()) / 86400000;
      if (diff <= days) out.push({ student: s, date });
    }
    return out.sort((a, b) => +a.date - +b.date);
  },

  // Dashboard metrics
  computeMetrics(students, checkins, payments) {
    const active = students.filter((s) => s.status === 'ativo').length;
    const inactive = students.filter((s) => s.status === 'inativo').length;
    const total = students.length || 1;
    return {
      activeStudents: active,
      checkinsToday: this.todayCheckins(checkins).length,
      revenue: this.revenueThisMonth(payments),
      retention: Math.round(((total - inactive) / total) * 100),
      overdueStudents: students.filter((s) => s.status === 'inadimplente').length,
    };
  },

  statusBadge: { ativo: 'success', inadimplente: 'warning', inativo: 'gray' },
  payColor: { pago: 'success', pendente: 'warning', atrasado: 'error' },
  levelColor: { iniciante: 'success', intermediario: 'warning', avancado: 'error' },

  // Format passthroughs
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),
  formatTime: (iso) =>
    new Date(iso).toLocaleTimeString(i18n.lang, { hour: '2-digit', minute: '2-digit' }),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();

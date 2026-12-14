/**
 * PORTFOLIO FETCH ENGINE — Latihan 6 (INT-1)
 * Integrasi asynchronous Fetch API: data keahlian, proyek, pengalaman, dan sertifikat
 * ditarik dari backend Laravel, form kontak dikirim via POST fetch(), dan statistik
 * GitHub ditarik dari GitHub REST API publik.
 *
 * Struktur:
 *  1. Helper (escape HTML, URL aman, debounce)
 *  2. Fungsi render MURNI (data -> string HTML)  <- bisa diuji tanpa browser
 *  3. Fungsi DOM + fetch (loadSkills, loadProjects, ..., form kontak, GitHub)
 *
 * Konfigurasi dibaca dari window.PORTFOLIO_CONFIG (diisi oleh Blade):
 *   { apiBase: 'http://127.0.0.1:8000/api', githubUser: 'username' }
 */
(function () {
  'use strict';

  const CFG = (typeof window !== 'undefined' && window.PORTFOLIO_CONFIG) || {};
  const API_BASE_URL = String(CFG.apiBase || '/api').replace(/\/$/, '');
  const PORTFOLIO_API = API_BASE_URL + '/portfolio';
  const GITHUB_USER = CFG.githubUser || '';

  /* =====================================================================
   * 1. HELPER
   * ===================================================================== */

  /** Escape karakter HTML agar data dari API tidak bisa menyuntikkan tag/skrip (anti XSS). */
  function esc(value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  /** Hanya izinkan tautan http(s), path relatif, atau anchor (#). Menolak javascript: dsb. */
  function safeUrl(url) {
    if (typeof url !== 'string') return '';
    const u = url.trim();
    return /^(https?:\/\/|\/|#)/i.test(u) ? u : '';
  }

  /** Debounce: tunda eksekusi fungsi sampai pengguna berhenti memicu event selama `wait` ms. */
  function debounce(func, wait) {
    let timeout;
    return function executedFunction() {
      const args = arguments;
      clearTimeout(timeout);
      timeout = setTimeout(function () { func.apply(null, args); }, wait === undefined ? 400 : wait);
    };
  }

  /** Daftar teknologi: dukung array (dari API) maupun string "A, B, C". */
  function toTechList(value) {
    if (Array.isArray(value)) return value.map(String).map(function (t) { return t.trim(); }).filter(Boolean);
    if (typeof value === 'string') return value.split(',').map(function (t) { return t.trim(); }).filter(Boolean);
    return [];
  }

  /* =====================================================================
   * 2. FUNGSI RENDER MURNI (data -> string HTML)
   * ===================================================================== */

  /* ---------- Skeleton (animate-pulse) ---------- */
  const SK = 'bg-surface-container-highest';

  function skeletonHTML(type, count) {
    let html = '';
    for (let i = 0; i < count; i++) {
      if (type === 'skill') {
        html += '<div class="animate-pulse p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-space-sm" aria-hidden="true">' +
          '<div class="flex items-center justify-between"><div class="h-5 w-32 rounded ' + SK + '"></div><div class="h-4 w-10 rounded ' + SK + '"></div></div>' +
          '<div class="h-3 w-full rounded ' + SK + '"></div><div class="h-3 w-2/3 rounded ' + SK + '"></div>' +
          '<div class="flex gap-1.5 pt-1"><div class="h-6 w-14 rounded-full ' + SK + '"></div><div class="h-6 w-16 rounded-full ' + SK + '"></div><div class="h-6 w-12 rounded-full ' + SK + '"></div></div>' +
          '<div class="h-2 w-full rounded-full ' + SK + ' mt-2"></div></div>';
      } else if (type === 'project') {
        html += '<div class="animate-pulse rounded-2xl bg-surface-container-low border border-outline-variant/30 overflow-hidden" aria-hidden="true">' +
          '<div class="h-52 w-full ' + SK + '"></div>' +
          '<div class="p-space-lg flex flex-col gap-space-sm">' +
          '<div class="flex gap-2"><div class="h-6 w-20 rounded-full ' + SK + '"></div><div class="h-6 w-14 rounded-full ' + SK + '"></div></div>' +
          '<div class="h-5 w-2/3 rounded ' + SK + '"></div><div class="h-3 w-full rounded ' + SK + '"></div><div class="h-3 w-4/5 rounded ' + SK + '"></div>' +
          '<div class="h-10 w-full rounded-full ' + SK + ' mt-2"></div></div></div>';
      } else if (type === 'cert') {
        html += '<div class="animate-pulse p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-space-sm" aria-hidden="true">' +
          '<div class="flex items-center justify-between"><div class="h-10 w-10 rounded-xl ' + SK + '"></div><div class="h-6 w-24 rounded-full ' + SK + '"></div></div>' +
          '<div class="h-5 w-3/4 rounded ' + SK + '"></div><div class="h-3 w-1/2 rounded ' + SK + '"></div></div>';
      } else {
        html += '<div class="animate-pulse flex flex-col gap-space-sm" aria-hidden="true">' +
          '<div class="h-3 w-24 rounded ' + SK + '"></div><div class="h-5 w-2/3 rounded ' + SK + '"></div>' +
          '<div class="h-3 w-1/2 rounded ' + SK + '"></div><div class="h-3 w-full rounded ' + SK + '"></div></div>';
      }
    }
    return html;
  }

  function errorBoxHTML(message) {
    return '<div role="alert" class="col-span-full p-space-md rounded-xl bg-error/10 border border-error/30 text-error font-body-sm text-body-sm text-center">' + esc(message) + '</div>';
  }

  function emptyBoxHTML(message) {
    return '<div class="col-span-full text-center py-space-xl rounded-2xl border border-dashed border-outline-variant/60 text-on-surface-variant font-body-md text-body-md">' + esc(message) + '</div>';
  }

  /* ---------- Skills: dikelompokkan per kategori (kartu bento) ---------- */
  const CATEGORY_ORDER = ['Frontend', 'Backend', 'Database', 'Tools'];
  const CATEGORY_META = {
    Frontend: { icon: 'terminal',        color: 'text-primary',      bar: 'from-primary to-primary-container',           title: 'Frontend Development', description: 'Membuat struktur dan tampilan halaman web.' },
    Backend:  { icon: 'dns',             color: 'text-tertiary',     bar: 'from-tertiary-container to-tertiary',         title: 'Backend Development',  description: 'Mempelajari logika aplikasi dan pemrosesan data.' },
    Database: { icon: 'database',        color: 'text-secondary',    bar: 'from-secondary-container to-secondary',       title: 'Database & Data',      description: 'Mengenal penyimpanan dan pengelolaan data.' },
    Tools:    { icon: 'design_services', color: 'text-surface-tint', bar: 'from-primary to-surface-tint',                title: 'UI/UX & Tools',        description: 'Alat bantu untuk desain dan pengembangan.' }
  };
  const DEFAULT_META = { icon: 'bolt', color: 'text-primary', bar: 'from-primary to-primary-container', description: '' };

  /** Kelompokkan array skill dari API menjadi [{category, items, level}] berurutan. */
  function groupSkills(skills) {
    const map = {};
    (skills || []).forEach(function (s) {
      const key = s.category || 'Lainnya';
      (map[key] = map[key] || []).push(s);
    });
    const keys = Object.keys(map).sort(function (a, b) {
      const ia = CATEGORY_ORDER.indexOf(a), ib = CATEGORY_ORDER.indexOf(b);
      return (ia === -1 ? 99 : ia) - (ib === -1 ? 99 : ib);
    });
    return keys.map(function (key) {
      const items = map[key];
      const sum = items.reduce(function (acc, i) { return acc + (Number(i.level) || 0); }, 0);
      return { category: key, items: items, level: Math.round(sum / items.length) };
    });
  }

  /** Label status penguasaan dari nilai level (0-100). */
  function levelCaption(level) {
    return level <= 50 ? 'Dalam proses belajar' : 'Sedang dikembangkan';
  }

  function skillCardsHTML(skills) {
    return groupSkills(skills).map(function (group) {
      const meta = Object.assign({}, DEFAULT_META, CATEGORY_META[group.category] || { title: group.category });
      const pills = group.items.map(function (s) {
        return '<span class="py-1 px-2.5 rounded-full font-label-code text-[11px] bg-surface-container-highest text-on-surface-variant" title="Tingkat: ' +
          esc(Number(s.level) || 0) + '%">' + esc(s.name) + '</span>';
      }).join('');
      return '<article class="p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 flex flex-col">' +
        '<div class="flex items-center justify-between mb-space-sm">' +
          '<div class="flex items-center gap-space-xs">' +
            '<span class="material-symbols-outlined ' + meta.color + ' text-[24px]" aria-hidden="true">' + esc(meta.icon) + '</span>' +
            '<h3 class="font-label-lg text-label-lg font-bold text-on-surface">' + esc(meta.title) + '</h3>' +
          '</div>' +
          '<span class="font-label-code text-[12px] font-bold ' + meta.color + '">' + group.level + '%</span>' +
        '</div>' +
        '<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">' + esc(meta.description) + '</p>' +
        '<div class="flex flex-wrap gap-1.5 mb-space-md">' + pills + '</div>' +
        '<div class="mt-auto">' +
          '<div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden mb-space-sm" role="progressbar" aria-valuenow="' + group.level + '" aria-valuemin="0" aria-valuemax="100" aria-label="Tingkat belajar ' + esc(meta.title) + '">' +
            '<div class="h-full bg-gradient-to-r ' + meta.bar + ' rounded-full" style="width:' + group.level + '%"></div>' +
          '</div>' +
          '<div class="flex items-center justify-between text-on-surface-variant font-label-code text-[11px]">' +
            '<span>Status penguasaan</span><span class="' + meta.color + ' font-semibold">' + levelCaption(group.level) + '</span>' +
          '</div>' +
        '</div>' +
      '</article>';
    }).join('');
  }

  /* ---------- Projects ---------- */
  const PROJECT_ACCENT = {
    mobile: { label: 'Mobile App',          pill: 'bg-tertiary-container/20 text-tertiary',  btn: 'bg-gradient-to-r from-primary-container to-tertiary-container' },
    design: { label: 'UI/UX & Prototyping', pill: 'bg-primary-container/20 text-primary',    btn: 'bg-primary-container' },
    web:    { label: 'Web Development',     pill: 'bg-secondary-container/20 text-secondary', btn: 'bg-gradient-to-r from-primary-container to-secondary-container' }
  };

  function shorten(text, max) {
    const t = String(text || '');
    return t.length > max ? t.slice(0, max - 1).trim() + '…' : t;
  }

  /** Ilustrasi mockup (dipakai bila proyek belum punya thumbnail atau gambarnya gagal dimuat). */
  function projectMockHTML(category, title, tech) {
    const name = esc(shorten(title, 34));
    const t0 = esc(tech[0] || ''), t1 = esc(tech[1] || ''), t2 = esc(tech[2] || '');
    const sub = esc(tech.slice(0, 2).join(' • '));
    if (category === 'mobile') {
      return '<div data-mock class="absolute inset-0 bg-gradient-to-br from-tertiary-container/30 via-surface-container-high to-primary-container/20"></div>' +
        '<div data-mock class="relative w-full max-w-[260px] rounded-xl bg-surface-container-lowest p-3 shadow-2xl flex flex-col">' +
          '<div class="flex items-center justify-between mb-2"><span class="font-label-code text-[10px] text-tertiary font-bold tracking-wider">MOBILE APP</span><span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span></div>' +
          '<div class="h-16 rounded-lg bg-surface-container-high flex items-center justify-center text-center p-2 mb-2"><span class="font-label-code text-[11px] text-on-surface font-semibold">' + name + '</span></div>' +
          '<div class="flex gap-1.5"><div class="flex-1 h-5 rounded bg-tertiary/20 flex items-center justify-center font-label-code text-[9px] text-tertiary">' + t0 + '</div><div class="flex-1 h-5 rounded bg-primary/20 flex items-center justify-center font-label-code text-[9px] text-primary">' + t1 + '</div></div>' +
        '</div>';
    }
    if (category === 'design') {
      return '<div data-mock class="absolute inset-0 bg-gradient-to-br from-primary-container/25 via-surface-container-high to-secondary-container/20"></div>' +
        '<div data-mock class="relative w-full max-w-[260px] rounded-xl bg-surface-container-lowest p-3 shadow-2xl flex flex-col">' +
          '<div class="flex items-center justify-between mb-2"><span class="font-label-code text-[10px] text-primary font-bold tracking-wider">UI / UX DESIGN</span><span class="material-symbols-outlined text-[14px] text-primary" aria-hidden="true">lightbulb</span></div>' +
          '<div class="h-16 rounded-lg bg-surface-container-high flex flex-col items-center justify-center text-center p-2 mb-2"><span class="font-label-code text-[11px] text-on-surface font-semibold">' + name + '</span><span class="font-label-code text-[9px] text-on-surface-variant">' + sub + '</span></div>' +
          '<div class="h-5 rounded bg-primary-container/20 flex items-center justify-center font-label-code text-[9px] text-primary font-bold">' + (t2 || 'Prototype') + '</div>' +
        '</div>';
    }
    return '<div data-mock class="absolute inset-0 bg-gradient-to-br from-secondary-container/25 via-surface-container to-primary/20"></div>' +
      '<div data-mock class="relative w-full max-w-[260px] rounded-xl bg-surface-container-lowest p-3 shadow-2xl flex flex-col">' +
        '<div class="flex items-center gap-1.5 mb-2"><span class="w-2 h-2 rounded-full bg-error"></span><span class="w-2 h-2 rounded-full bg-tertiary"></span><span class="w-2 h-2 rounded-full bg-primary"></span><span class="font-label-code text-[9px] text-on-surface-variant ml-auto">' + esc(tech.slice(0, 2).join(' • ')) + '</span></div>' +
        '<div class="h-16 rounded-lg bg-surface-container-high flex flex-col justify-center px-3 mb-2"><span class="font-label-code text-[11px] text-primary font-bold">' + name + '</span><span class="font-label-code text-[9px] text-on-surface-variant">' + sub + '</span></div>' +
        '<div class="h-5 rounded bg-surface-container flex items-center justify-between px-2 font-label-code text-[9px] text-secondary"><span>' + (t2 || 'Responsive') + '</span><span>' + (t0 || '') + '</span></div>' +
      '</div>';
  }

  function projectCardHTML(project) {
    const category = PROJECT_ACCENT[project.category] ? project.category : 'web';
    const accent = PROJECT_ACCENT[category];
    const tech = toTechList(project.tech_stack);
    const thumb = safeUrl(project.thumbnail_url);
    const demo = safeUrl(project.demo_url);
    const repo = safeUrl(project.repo_url);

    const image = thumb
      ? '<img src="' + esc(thumb) + '" alt="" loading="lazy" data-fallback class="absolute inset-0 w-full h-full object-cover">'
      : '';

    const demoBtn = demo
      ? '<a href="' + esc(demo) + '" target="_blank" rel="noopener noreferrer" class="flex-1 py-2.5 px-space-md rounded-full ' + accent.btn + ' text-on-primary font-label-md text-label-md font-bold text-center active:scale-95 transition-all">Demo ↗</a>'
      : '<a href="#kontak" class="flex-1 py-2.5 px-space-md rounded-full ' + accent.btn + ' text-on-primary font-label-md text-label-md font-bold text-center active:scale-95 transition-all">Tanya Proyek ↗</a>';
    const repoBtn = repo
      ? '<a href="' + esc(repo) + '" target="_blank" rel="noopener noreferrer" class="py-2.5 px-4 rounded-full bg-surface-container text-on-surface font-label-md text-label-md font-semibold text-center hover:bg-surface-container-high transition-colors">Repository ↗</a>'
      : '';

    const techPills = tech.map(function (t) {
      return '<span class="py-1 px-2.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-code text-[11px]">' + esc(t) + '</span>';
    }).join('');

    return '<article class="project-item rounded-2xl bg-surface-container-low border border-outline-variant/30 overflow-hidden shadow-lg flex flex-col" data-cat="' + esc(category) + '">' +
      '<div class="w-full h-52 bg-surface-container-high relative overflow-hidden flex items-center justify-center p-space-md" role="img" aria-label="Ilustrasi proyek ' + esc(project.title) + '">' +
        projectMockHTML(category, project.title, tech) + image +
      '</div>' +
      '<div class="p-space-lg flex flex-col flex-1">' +
        '<div class="flex items-center gap-2 mb-space-xs flex-wrap">' +
          '<span class="py-1 px-2.5 rounded-full ' + accent.pill + ' font-label-code text-[11px] font-semibold">' + accent.label + '</span>' + techPills +
        '</div>' +
        '<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-xs">' + esc(project.title) + '</h3>' +
        '<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">' + esc(project.description || 'Deskripsi proyek belum diisi.') + '</p>' +
        '<div class="mt-auto flex items-center gap-space-sm pt-space-xs">' + demoBtn + repoBtn + '</div>' +
      '</div>' +
    '</article>';
  }

  /** Saring proyek menurut kategori (all|web|mobile|design) dan kata kunci pencarian. */
  function filterProjects(projects, category, keyword) {
    const kw = String(keyword || '').toLowerCase().trim();
    return (projects || []).filter(function (p) {
      if (category && category !== 'all' && p.category !== category) return false;
      if (!kw) return true;
      const haystack = [
        p.title, p.description, toTechList(p.tech_stack).join(' '),
        (p.skills || []).map(function (s) { return s.name; }).join(' ')
      ].join(' ').toLowerCase();
      return haystack.indexOf(kw) !== -1;
    });
  }

  /* ---------- Sertifikat ---------- */
  const CERT_STYLES = [
    { icon: 'workspace_premium', color: 'bg-primary-container/20 text-primary' },
    { icon: 'auto_awesome',      color: 'bg-tertiary/20 text-tertiary' },
    { icon: 'verified',          color: 'bg-secondary-container/20 text-secondary' }
  ];

  function certificateCardHTML(cert, index) {
    const style = CERT_STYLES[index % CERT_STYLES.length];
    const link = safeUrl(cert.credential_url);
    return '<article class="p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 flex flex-col">' +
      '<div class="flex items-center justify-between gap-2 mb-space-sm">' +
        '<div class="w-10 h-10 rounded-xl ' + style.color + ' flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">' + style.icon + '</span></div>' +
        '<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-tertiary font-label-code text-[11px] font-bold text-right">' + esc(cert.year || 'DATA PERLU DILENGKAPI') + '</span>' +
      '</div>' +
      '<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-1">' + esc(cert.title) + '</h3>' +
      '<p class="font-body-sm text-body-sm text-on-surface mb-space-md"><strong class="font-semibold">Penerbit:</strong> ' + esc(cert.issuer) + '</p>' +
      (link ? '<div class="mt-auto pt-space-xs font-label-code text-[11px]"><a href="' + esc(link) + '" target="_blank" rel="noopener noreferrer" class="text-primary font-bold hover:underline">Lihat Kredensial ↗</a></div>' : '') +
    '</article>';
  }

  /* ---------- Pengalaman (timeline) ---------- */
  const TIMELINE_COLORS = ['text-primary', 'text-tertiary', 'text-secondary'];
  const EXPERIENCE_TYPE = { education: 'PENDIDIKAN', work: 'PENGALAMAN' };

  function timelineItemHTML(exp, index) {
    const color = TIMELINE_COLORS[index % TIMELINE_COLORS.length];
    const lines = (exp.highlights && exp.highlights.length) ? exp.highlights : (exp.description ? [exp.description] : []);
    return '<article class="relative flex flex-col">' +
      '<div class="absolute -left-6 top-1.5 w-3 h-3 rounded-full bg-current dot-glow ' + color + '" aria-hidden="true"></div>' +
      '<div class="flex items-center gap-2 flex-wrap mb-1">' +
        '<span class="font-label-code text-[11px] font-bold ' + color + ' uppercase tracking-wider">' + esc(exp.period) + '</span>' +
        '<span class="py-0.5 px-2 rounded-full bg-surface-container-high text-on-surface-variant font-label-code text-[10px] tracking-wider">' + esc(EXPERIENCE_TYPE[exp.type] || String(exp.type || '').toUpperCase()) + '</span>' +
      '</div>' +
      '<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">' + esc(exp.title) + '</h3>' +
      '<h4 class="font-label-md text-label-md text-on-surface-variant mt-0.5">' + esc(exp.organization) + '</h4>' +
      lines.map(function (l) { return '<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">' + esc(l) + '</p>'; }).join('') +
    '</article>';
  }

  /* ---------- Widget GitHub ---------- */
  function githubPillHTML(data) {
    const url = safeUrl(data.html_url);
    const avatar = safeUrl(data.avatar_url);
    return '<a href="' + esc(url) + '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 py-1.5 px-3 rounded-full bg-surface-container-low border border-outline-variant/30 text-on-surface-variant hover:text-primary transition-colors font-label-code text-[12px]">' +
      (avatar ? '<img src="' + esc(avatar) + '" alt="Avatar GitHub" class="w-6 h-6 rounded-full" loading="lazy">' : '') +
      '<span class="font-semibold text-on-surface">@' + esc(data.login) + '</span>' +
      '<span aria-hidden="true">•</span><span>' + esc(data.public_repos) + ' Repositori</span>' +
      '<span aria-hidden="true">•</span><span>' + esc(data.followers) + ' Followers</span>' +
    '</a>';
  }

  /* Ekspor untuk pengujian di Node (tidak berpengaruh di browser). */
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
      esc: esc, safeUrl: safeUrl, debounce: debounce, toTechList: toTechList,
      skeletonHTML: skeletonHTML, errorBoxHTML: errorBoxHTML, emptyBoxHTML: emptyBoxHTML,
      groupSkills: groupSkills, levelCaption: levelCaption, skillCardsHTML: skillCardsHTML,
      projectCardHTML: projectCardHTML, filterProjects: filterProjects,
      certificateCardHTML: certificateCardHTML, timelineItemHTML: timelineItemHTML,
      githubPillHTML: githubPillHTML
    };
    return;
  }

  /* =====================================================================
   * 3. DOM + FETCH (hanya berjalan di browser)
   * ===================================================================== */

  const $ = function (id) { return document.getElementById(id); };

  /** GET ke API portofolio dengan header Accept: application/json. */
  async function getJSON(path) {
    const response = await fetch(PORTFOLIO_API + path, { headers: { Accept: 'application/json' } });
    if (!response.ok) throw new Error('HTTP Error: ' + response.status);
    return response.json();
  }

  function setBusy(container, busy) {
    if (container) container.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  function setText(id, value) {
    const el = $(id);
    if (el) el.textContent = value;
  }

  /* ---------- Keahlian ---------- */
  async function loadSkills() {
    const container = $('skills-container');
    if (!container) return;
    container.innerHTML = skeletonHTML('skill', 4);
    setBusy(container, true);
    try {
      const result = await getJSON('/skills');
      const skills = result.data || [];
      container.innerHTML = skills.length
        ? skillCardsHTML(skills)
        : emptyBoxHTML('Belum ada keahlian yang ditambahkan ke database.');
      setText('stat-tech', skills.length || '0');
      setText('stat-categories', groupSkills(skills).length || '0');
    } catch (error) {
      console.error('Gagal memuat skills:', error);
      container.innerHTML = errorBoxHTML('Gagal memuat data keahlian dari server. Pastikan server Laravel aktif.');
    } finally {
      setBusy(container, false);
    }
  }

  /* ---------- Proyek (+ filter kategori & pencarian) ---------- */
  let allProjects = [];
  let activeCategory = 'all';
  let searchKeyword = '';

  function renderProjects() {
    const container = $('projects-container');
    if (!container) return;
    const list = filterProjects(allProjects, activeCategory, searchKeyword);
    container.innerHTML = list.length
      ? list.map(projectCardHTML).join('')
      : emptyBoxHTML(allProjects.length
          ? 'Tidak ada proyek yang sesuai dengan kriteria pencarian.'
          : 'Belum ada proyek yang ditambahkan ke database.');
  }

  async function loadProjects() {
    const container = $('projects-container');
    if (!container) return;
    container.innerHTML = skeletonHTML('project', 3);
    setBusy(container, true);
    try {
      const result = await getJSON('/projects?per_page=20');
      allProjects = result.data || [];
      const total = (result.meta && result.meta.total) || allProjects.length;
      setText('filter-count-all', '(' + total + ')');
      setText('stat-projects', total);
      renderProjects();
    } catch (error) {
      console.error('Gagal memuat projects:', error);
      container.innerHTML = errorBoxHTML('Gagal memuat daftar proyek dari API.');
    } finally {
      setBusy(container, false);
    }
  }

  function bindProjectControls() {
    const ON = ['bg-primary-container', 'text-on-primary'];
    const OFF = ['bg-surface-container', 'text-on-surface-variant'];
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        buttons.forEach(function (b) {
          b.classList.remove.apply(b.classList, ON); b.classList.add.apply(b.classList, OFF);
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.remove.apply(btn.classList, OFF); btn.classList.add.apply(btn.classList, ON);
        btn.setAttribute('aria-pressed', 'true');
        activeCategory = btn.dataset.category || 'all';
        renderProjects();
      });
    });

    const search = $('search-project');
    if (search) {
      search.addEventListener('input', debounce(function (e) {
        searchKeyword = e.target.value;
        renderProjects();
      }, 400));
    }

    // Gambar thumbnail gagal dimuat -> buang <img>, ilustrasi mockup di bawahnya tetap tampil.
    const container = $('projects-container');
    if (container) {
      container.addEventListener('error', function (e) {
        if (e.target && e.target.tagName === 'IMG' && e.target.hasAttribute('data-fallback')) e.target.remove();
      }, true);
    }
  }

  /* ---------- Pengalaman & Sertifikat ---------- */
  async function loadExperiences() {
    const container = $('experiences-container');
    if (!container) return;
    container.innerHTML = skeletonHTML('timeline', 3);
    setBusy(container, true);
    try {
      const result = await getJSON('/experiences');
      const list = result.data || [];
      container.innerHTML = list.length
        ? list.map(timelineItemHTML).join('')
        : emptyBoxHTML('Belum ada riwayat pendidikan atau pengalaman.');
    } catch (error) {
      console.error('Gagal memuat pengalaman:', error);
      container.innerHTML = errorBoxHTML('Gagal memuat riwayat pendidikan dan pengalaman.');
    } finally {
      setBusy(container, false);
    }
  }

  async function loadCertificates() {
    const container = $('certificates-container');
    if (!container) return;
    container.innerHTML = skeletonHTML('cert', 2);
    setBusy(container, true);
    try {
      const result = await getJSON('/certificates');
      const certs = result.data || [];
      container.innerHTML = certs.length
        ? certs.map(certificateCardHTML).join('')
        : emptyBoxHTML('Belum ada sertifikat.');
    } catch (error) {
      console.error('Gagal memuat sertifikat:', error);
      container.innerHTML = errorBoxHTML('Gagal memuat data sertifikat.');
    } finally {
      setBusy(container, false);
    }
  }

  /* ---------- Form kontak: POST fetch + validasi 422 inline + toast ---------- */
  const FIELDS = ['sender_name', 'sender_email', 'subject', 'body'];
  const INPUT_OK = 'border-outline-variant/50';
  const INPUT_BAD = 'border-error';

  function showToast(type, message) {
    const toast = $('toast-notification');
    if (!toast) return;
    const base = 'p-3 rounded-xl border font-body-sm text-body-sm text-center ';
    if (type === 'success') {
      toast.className = base + 'bg-tertiary/10 text-tertiary border-tertiary/30';
      toast.innerHTML = '✅ <strong>Berhasil!</strong> ' + esc(message);
    } else {
      toast.className = base + 'bg-error/10 text-error border-error/30';
      toast.innerHTML = '⚠️ <strong>Pemberitahuan:</strong> ' + esc(message);
    }
    toast.classList.remove('hidden');
    toast.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function resetFormErrors() {
    FIELDS.forEach(function (field) {
      const err = $('error-' + field);
      const input = $(field);
      if (err) { err.textContent = ''; err.classList.add('hidden'); }
      if (input) { input.classList.remove(INPUT_BAD); input.classList.add(INPUT_OK); input.removeAttribute('aria-invalid'); }
    });
    const toast = $('toast-notification');
    if (toast) toast.classList.add('hidden');
  }

  function displayValidationErrors(errors) {
    Object.keys(errors || {}).forEach(function (field) {
      const messages = errors[field];
      const err = $('error-' + field);
      const input = $(field);
      if (err) { err.textContent = Array.isArray(messages) ? messages[0] : String(messages); err.classList.remove('hidden'); }
      if (input) { input.classList.remove(INPUT_OK); input.classList.add(INPUT_BAD); input.setAttribute('aria-invalid', 'true'); }
    });
  }

  function setSubmitLoading(isLoading) {
    const btn = $('btn-submit-message');
    const text = $('btn-text');
    const spinner = $('btn-spinner');
    const icon = $('btn-icon');
    if (!btn) return;
    btn.disabled = isLoading;
    btn.setAttribute('aria-busy', isLoading ? 'true' : 'false');
    if (text) text.textContent = isLoading ? 'Mengirim Pesan...' : 'Kirim Pesan';
    if (spinner) spinner.classList.toggle('hidden', !isLoading);
    if (icon) icon.classList.toggle('hidden', isLoading);
  }

  function bindContactForm() {
    const form = $('contact-form');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      resetFormErrors();
      setSubmitLoading(true);

      const payload = {};
      FIELDS.forEach(function (field) { payload[field] = ($(field).value || '').trim(); });

      try {
        const response = await fetch(PORTFOLIO_API + '/messages', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify(payload)
        });

        let result = {};
        try { result = await response.json(); } catch (parseError) { /* respons bukan JSON */ }

        if (response.status === 201) {
          showToast('success', result.message || 'Pesan Anda berhasil terkirim! Terima kasih telah menghubungi.');
          form.reset();
        } else if (response.status === 422) {
          displayValidationErrors(result.errors || {});
          showToast('error', 'Mohon periksa kembali kolom formulir yang bertanda merah.');
        } else if (response.status === 429) {
          showToast('error', 'Terlalu banyak pesan dikirim dalam waktu singkat. Mohon tunggu 1 menit.');
        } else {
          showToast('error', result.message || 'Terjadi kesalahan pada server saat mengirim pesan.');
        }
      } catch (error) {
        console.error('Fetch error:', error);
        showToast('error', 'Gagal terhubung ke server. Periksa koneksi internet atau server backend.');
      } finally {
        setSubmitLoading(false);
      }
    });
  }

  /* ---------- API eksternal: GitHub REST API ---------- */
  async function loadGitHubStats() {
    const container = $('github-stats-container');
    if (!container || !GITHUB_USER) return;
    try {
      const response = await fetch('https://api.github.com/users/' + encodeURIComponent(GITHUB_USER), {
        headers: { Accept: 'application/vnd.github+json' }
      });
      if (!response.ok) return; // diam saja bila offline / kena rate limit GitHub
      container.innerHTML = githubPillHTML(await response.json());
    } catch (error) {
      console.warn('Gagal memuat GitHub Stats:', error);
    }
  }

  /* ---------- Inisialisasi ---------- */
  function init() {
    bindProjectControls();
    bindContactForm();
    loadSkills();
    loadProjects();
    loadExperiences();
    loadCertificates();
    loadGitHubStats();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

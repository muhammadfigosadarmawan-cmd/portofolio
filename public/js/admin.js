/**
 * DASHBOARD ADMIN — Latihan 7
 * CRUD Proyek & Keahlian lewat REST API yang dilindungi Laravel Sanctum.
 * Setiap request membawa header "Authorization: Bearer <token>"; respons 401 membersihkan
 * token dan mengembalikan admin ke halaman login.
 *
 * Struktur: 1) fungsi murni (render HTML & penyusun payload — bisa diuji tanpa browser)
 *           2) DOM + fetch (hanya di browser)
 */
(function () {
  'use strict';

  const CFG = (typeof window !== 'undefined' && window.ADMIN_CONFIG) || {};
  const API = String(CFG.apiBase || '/api').replace(/\/$/, '');
  const LOGIN_URL = CFG.loginUrl || '/admin/login';
  const IMAGE_BASE = String(CFG.imageBase || '/images').replace(/\/$/, '');
  const TOKEN_KEY = 'admin_token';
  const NAME_KEY = 'admin_name';

  /* =====================================================================
   * 1. FUNGSI MURNI
   * ===================================================================== */

  /** Escape HTML: seluruh data dari API di-escape sebelum masuk innerHTML (anti XSS). */
  function esc(value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function toTechList(value) {
    if (Array.isArray(value)) return value.map(String).map(function (t) { return t.trim(); }).filter(Boolean);
    if (typeof value === 'string') return value.split(',').map(function (t) { return t.trim(); }).filter(Boolean);
    return [];
  }

  /** URL gambar untuk pratinjau: URL absolut dipakai apa adanya, nama file diarahkan ke /images. */
  function thumbnailSrc(thumbnail, imageBase) {
    const t = String(thumbnail || '').trim();
    if (!t) return '';
    if (/^https?:\/\//i.test(t)) return t;
    if (/^(javascript|data):/i.test(t)) return '';
    return String(imageBase || IMAGE_BASE).replace(/\/$/, '') + '/' + encodeURI(t.replace(/^\/+/, ''));
  }

  const CATEGORY_LABEL = { web: 'Web', mobile: 'Mobile', design: 'Design' };
  const CATEGORY_BADGE = {
    web: 'bg-secondary-container/20 text-secondary',
    mobile: 'bg-tertiary-container/20 text-tertiary',
    design: 'bg-primary-container/20 text-primary'
  };
  const SKILL_BADGE = {
    Frontend: 'bg-primary-container/20 text-primary',
    Backend: 'bg-tertiary-container/20 text-tertiary',
    Database: 'bg-secondary-container/20 text-secondary',
    Tools: 'bg-surface-container-highest text-on-surface-variant'
  };

  const BTN_EDIT = 'py-1.5 px-3 rounded-full bg-primary-container/20 text-primary hover:bg-primary-container/30 font-label-md text-[12px] font-semibold transition-colors';
  const BTN_DELETE = 'py-1.5 px-3 rounded-full bg-error/10 text-error hover:bg-error/20 font-label-md text-[12px] font-semibold transition-colors';

  function messageRowHTML(colspan, message, isError) {
    return '<tr><td colspan="' + colspan + '" class="text-center py-8 ' + (isError ? 'text-error' : 'text-on-surface-variant') + '">' + esc(message) + '</td></tr>';
  }

  function projectRowHTML(p) {
    const category = CATEGORY_LABEL[p.category] ? p.category : 'web';
    const tech = toTechList(p.tech_stack).join(', ');
    return '<tr class="hover:bg-surface-container/60 transition-colors">' +
      '<td class="py-3.5 px-4"><div class="font-semibold text-on-surface">' + esc(p.title) + '</div>' +
        '<div class="font-label-code text-[11px] text-on-surface-variant">/' + esc(p.slug) + '</div></td>' +
      '<td class="py-3.5 px-4"><span class="inline-block py-1 px-2.5 rounded-full ' + CATEGORY_BADGE[category] + ' font-label-code text-[11px] font-semibold">' + CATEGORY_LABEL[category] + '</span></td>' +
      '<td class="py-3.5 px-4 text-on-surface-variant">' + esc(tech || '—') + '</td>' +
      '<td class="py-3.5 px-4">' + (p.is_featured
        ? '<span class="inline-block py-1 px-2.5 rounded-full bg-tertiary/15 text-tertiary font-label-code text-[11px] font-bold">Unggulan</span>'
        : '<span class="text-on-surface-variant">—</span>') + '</td>' +
      '<td class="py-3.5 px-4 text-right whitespace-nowrap"><div class="inline-flex gap-2">' +
        '<button type="button" data-action="edit" data-type="projects" data-id="' + esc(p.id) + '" class="' + BTN_EDIT + '">Edit</button>' +
        '<button type="button" data-action="delete" data-type="projects" data-id="' + esc(p.id) + '" data-label="' + esc(p.title) + '" class="' + BTN_DELETE + '">Hapus</button>' +
      '</div></td></tr>';
  }

  function skillRowHTML(s) {
    const level = Math.max(0, Math.min(100, Number(s.level) || 0));
    return '<tr class="hover:bg-surface-container/60 transition-colors">' +
      '<td class="py-3.5 px-4 font-semibold text-on-surface">' + esc(s.name) + '</td>' +
      '<td class="py-3.5 px-4"><span class="inline-block py-1 px-2.5 rounded-full ' + (SKILL_BADGE[s.category] || SKILL_BADGE.Tools) + ' font-label-code text-[11px] font-semibold">' + esc(s.category) + '</span></td>' +
      '<td class="py-3.5 px-4"><div class="flex items-center gap-2 min-w-[140px]">' +
        '<div class="flex-1 h-2 rounded-full bg-surface-container-highest overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-primary to-primary-container" style="width:' + level + '%"></div></div>' +
        '<span class="font-label-code text-[11px] text-on-surface-variant w-9 text-right">' + level + '%</span></div></td>' +
      '<td class="py-3.5 px-4 text-right whitespace-nowrap"><div class="inline-flex gap-2">' +
        '<button type="button" data-action="edit" data-type="skills" data-id="' + esc(s.id) + '" class="' + BTN_EDIT + '">Edit</button>' +
        '<button type="button" data-action="delete" data-type="skills" data-id="' + esc(s.id) + '" data-label="' + esc(s.name) + '" class="' + BTN_DELETE + '">Hapus</button>' +
      '</div></td></tr>';
  }

  /** Pilihan keahlian (checkbox berbentuk chip) di form proyek. */
  function skillChoicesHTML(skills, selectedIds) {
    const selected = (selectedIds || []).map(Number);
    if (!skills || !skills.length) {
      return '<span class="font-body-sm text-body-sm text-on-surface-variant">Belum ada keahlian. Tambahkan dulu di tab Keahlian.</span>';
    }
    return skills.map(function (s) {
      const checked = selected.indexOf(Number(s.id)) !== -1 ? ' checked' : '';
      return '<label class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full bg-surface-container text-on-surface-variant font-label-code text-[11px] cursor-pointer select-none hover:bg-surface-container-high">' +
        '<input type="checkbox" name="skill_ids" value="' + esc(s.id) + '"' + checked + ' class="accent-primary-container">' +
        '<span>' + esc(s.name) + '</span></label>';
    }).join('');
  }

  function emptyToNull(value) {
    const v = String(value === null || value === undefined ? '' : value).trim();
    return v === '' ? null : v;
  }

  /** Susun payload JSON proyek dari nilai form. Field opsional kosong dikirim sebagai null. */
  function buildProjectPayload(values, skillIds) {
    return {
      title: String(values.title || '').trim(),
      category: values.category,
      tech_stack: String(values.tech_stack || '').trim(),
      description: String(values.description || '').trim(),
      demo_url: emptyToNull(values.demo_url),
      repo_url: emptyToNull(values.repo_url),
      thumbnail: emptyToNull(values.thumbnail),
      is_featured: Boolean(values.is_featured),
      skill_ids: (skillIds || []).map(Number)
    };
  }

  function buildSkillPayload(values) {
    const raw = String(values.level === null || values.level === undefined ? '' : values.level).trim();
    return {
      name: String(values.name || '').trim(),
      category: values.category,
      level: raw === '' ? null : Number(raw)
    };
  }

  if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
      esc: esc, toTechList: toTechList, thumbnailSrc: thumbnailSrc, messageRowHTML: messageRowHTML,
      projectRowHTML: projectRowHTML, skillRowHTML: skillRowHTML, skillChoicesHTML: skillChoicesHTML,
      buildProjectPayload: buildProjectPayload, buildSkillPayload: buildSkillPayload
    };
    return;
  }

  /* =====================================================================
   * 2. DOM + FETCH
   * ===================================================================== */

  const $ = function (id) { return document.getElementById(id); };
  const store = {
    get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    remove: function (k) { try { localStorage.removeItem(k); } catch (e) { /* abaikan */ } }
  };

  const token = store.get(TOKEN_KEY);
  if (!token) {
    // Penjaga halaman: tanpa token tidak ada yang ditampilkan.
    window.location.href = LOGIN_URL;
    return;
  }

  let activeTab = 'projects';
  let projectsCache = [];
  let skillsCache = [];
  let deleteTarget = null;
  let alertTimer = null;

  function forceLogout() {
    store.remove(TOKEN_KEY);
    store.remove(NAME_KEY);
    window.location.href = LOGIN_URL;
  }

  /** Request terautentikasi. 401 -> logout paksa. Mengembalikan {status, ok, data}. */
  async function api(path, options) {
    options = options || {};
    const headers = { Accept: 'application/json', Authorization: 'Bearer ' + token };
    if (options.body !== undefined) headers['Content-Type'] = 'application/json';

    const response = await fetch(API + path, {
      method: options.method || 'GET',
      headers: headers,
      body: options.body !== undefined ? JSON.stringify(options.body) : undefined
    });

    if (response.status === 401) { forceLogout(); throw new Error('Tidak terautentikasi'); }

    let data = {};
    try { data = await response.json(); } catch (e) { /* respons bukan JSON */ }
    return { status: response.status, ok: response.ok, data: data };
  }

  /* ---------- Notifikasi ---------- */
  function showAlert(type, message) {
    const el = $('dashboard-alert');
    if (!el) return;
    const base = 'mb-space-md p-3 rounded-xl border font-body-sm text-body-sm ';
    el.className = base + (type === 'success'
      ? 'bg-tertiary/10 text-tertiary border-tertiary/30'
      : 'bg-error/10 text-error border-error/30');
    el.innerHTML = (type === 'success' ? '✅ ' : '⚠️ ') + esc(message);
    clearTimeout(alertTimer);
    alertTimer = setTimeout(function () { el.classList.add('hidden'); }, 6000);
  }

  function setLoading(btnId, textId, loading, idle, busy) {
    const btn = $(btnId);
    const text = $(textId);
    if (btn) { btn.disabled = loading; btn.setAttribute('aria-busy', loading ? 'true' : 'false'); }
    if (text) text.textContent = loading ? busy : idle;
  }

  /* ---------- Modal ---------- */
  const MODALS = ['project-modal', 'skill-modal', 'delete-modal'];
  function openModal(id) { const m = $(id); if (m) m.classList.remove('hidden'); }
  function closeModal(id) { const m = $(id); if (m) m.classList.add('hidden'); }

  /* ---------- Error validasi inline ---------- */
  function clearFieldErrors(prefix, fields) {
    fields.forEach(function (f) {
      const err = $(prefix + '-error-' + f);
      const input = $(prefix + '-' + f);
      if (err) { err.textContent = ''; err.classList.add('hidden'); }
      if (input) { input.classList.remove('border-error'); input.classList.add('border-outline-variant/50'); input.removeAttribute('aria-invalid'); }
    });
  }

  function showFieldErrors(prefix, errors) {
    Object.keys(errors || {}).forEach(function (field) {
      const key = field.indexOf('skill_ids') === 0 ? 'skill_ids' : field;
      const err = $(prefix + '-error-' + key);
      const input = $(prefix + '-' + key);
      const message = Array.isArray(errors[field]) ? errors[field][0] : String(errors[field]);
      if (err) { err.textContent = message; err.classList.remove('hidden'); }
      if (input) { input.classList.remove('border-outline-variant/50'); input.classList.add('border-error'); input.setAttribute('aria-invalid', 'true'); }
    });
  }

  const PROJECT_FIELDS = ['title', 'category', 'tech_stack', 'description', 'demo_url', 'repo_url', 'thumbnail', 'skill_ids'];
  const SKILL_FIELDS = ['name', 'category', 'level'];

  /* ---------- Tab ---------- */
  const TAB_TEXT = {
    projects: { title: 'Kelola Koleksi Proyek', subtitle: 'Tambah, ubah, atau hapus proyek yang tampil di website publik.', button: 'Tambah Proyek Baru' },
    skills: { title: 'Kelola Keahlian', subtitle: 'Atur daftar keahlian dan level penguasaan yang tampil di website publik.', button: 'Tambah Keahlian Baru' }
  };

  function setTab(name) {
    activeTab = name;
    const ON = ['bg-primary-container', 'text-on-primary'];
    const OFF = ['bg-surface-container', 'text-on-surface-variant'];
    document.querySelectorAll('[data-tab]').forEach(function (btn) {
      const on = btn.dataset.tab === name;
      btn.classList.remove.apply(btn.classList, on ? OFF : ON);
      btn.classList.add.apply(btn.classList, on ? ON : OFF);
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    document.querySelectorAll('[data-panel]').forEach(function (panel) {
      panel.classList.toggle('hidden', panel.dataset.panel !== name);
    });
    const t = TAB_TEXT[name];
    if ($('page-title')) $('page-title').textContent = t.title;
    if ($('page-subtitle')) $('page-subtitle').textContent = t.subtitle;
    if ($('btn-create-text')) $('btn-create-text').textContent = t.button;
  }

  /* ---------- Muat data ---------- */
  async function loadProjects() {
    const tbody = $('projects-table-body');
    if (!tbody) return;
    tbody.innerHTML = messageRowHTML(5, 'Memuat data proyek dari server...');
    try {
      const res = await api('/admin/projects');
      projectsCache = (res.data && res.data.data) || [];
      tbody.innerHTML = projectsCache.length
        ? projectsCache.map(projectRowHTML).join('')
        : messageRowHTML(5, 'Belum ada proyek. Klik "Tambah Proyek Baru" untuk memulai.');
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') tbody.innerHTML = messageRowHTML(5, 'Gagal memuat data proyek dari server.', true);
    }
  }

  async function loadSkills() {
    const tbody = $('skills-table-body');
    if (!tbody) return;
    tbody.innerHTML = messageRowHTML(4, 'Memuat data keahlian dari server...');
    try {
      const res = await api('/admin/skills');
      skillsCache = (res.data && res.data.data) || [];
      tbody.innerHTML = skillsCache.length
        ? skillsCache.map(skillRowHTML).join('')
        : messageRowHTML(4, 'Belum ada keahlian. Klik "Tambah Keahlian Baru" untuk memulai.');
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') tbody.innerHTML = messageRowHTML(4, 'Gagal memuat data keahlian dari server.', true);
    }
  }

  /* ---------- Proyek: form tambah / edit ---------- */
  function updateThumbnailPreview() {
    const box = $('thumbnail-preview-box');
    const img = $('thumbnail-preview');
    const input = $('project-thumbnail');
    if (!box || !img || !input) return;
    const src = thumbnailSrc(input.value, IMAGE_BASE);
    if (src) { img.setAttribute('src', src); box.classList.remove('hidden'); }
    else { img.removeAttribute('src'); box.classList.add('hidden'); }
  }

  function renderSkillChoices(selectedIds) {
    const box = $('project-skills');
    if (box) box.innerHTML = skillChoicesHTML(skillsCache, selectedIds);
  }

  function selectedSkillIds() {
    return Array.prototype.map.call(
      document.querySelectorAll('#project-skills input[name="skill_ids"]:checked'),
      function (cb) { return Number(cb.value); }
    );
  }

  function fillProjectForm(p) {
    $('project-id').value = p ? p.id : '';
    $('project-title').value = p ? p.title : '';
    $('project-category').value = p ? p.category : 'web';
    $('project-tech_stack').value = p ? (p.tech_stack || '') : '';
    $('project-description').value = p ? (p.description || '') : '';
    $('project-demo_url').value = p ? (p.demo_url || '') : '';
    $('project-repo_url').value = p ? (p.repo_url || '') : '';
    $('project-thumbnail').value = p ? (p.thumbnail || '') : '';
    $('project-is_featured').checked = p ? Boolean(p.is_featured) : false;
    renderSkillChoices(p ? p.skill_ids : []);
    updateThumbnailPreview();
  }

  async function openProjectModal(id) {
    clearFieldErrors('project', PROJECT_FIELDS);
    if (!skillsCache.length) await loadSkills();

    if (!id) {
      $('project-modal-title').textContent = 'Tambah Proyek Baru';
      fillProjectForm(null);
      openModal('project-modal');
      return;
    }

    // Ambil data terbaru dari server (GET /admin/projects/{id}) sebelum mengisi form edit.
    try {
      const res = await api('/admin/projects/' + id);
      if (!res.ok) { showAlert('error', (res.data && res.data.message) || 'Data proyek tidak ditemukan.'); await loadProjects(); return; }
      $('project-modal-title').textContent = 'Edit Data Proyek';
      fillProjectForm(res.data.data);
      openModal('project-modal');
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') showAlert('error', 'Gagal mengambil detail proyek dari server.');
    }
  }

  async function submitProject(e) {
    e.preventDefault();
    clearFieldErrors('project', PROJECT_FIELDS);
    setLoading('btn-save-project', 'btn-save-project-text', true, 'Simpan Proyek', 'Menyimpan...');

    const id = $('project-id').value;
    const payload = buildProjectPayload({
      title: $('project-title').value, category: $('project-category').value,
      tech_stack: $('project-tech_stack').value, description: $('project-description').value,
      demo_url: $('project-demo_url').value, repo_url: $('project-repo_url').value,
      thumbnail: $('project-thumbnail').value, is_featured: $('project-is_featured').checked
    }, selectedSkillIds());

    try {
      const res = await api(id ? '/admin/projects/' + id : '/admin/projects', { method: id ? 'PUT' : 'POST', body: payload });
      if (res.ok) {
        closeModal('project-modal');
        showAlert('success', res.data.message || 'Proyek berhasil disimpan.');
        await loadProjects();
      } else if (res.status === 422) {
        showFieldErrors('project', res.data.errors);
      } else {
        showAlert('error', (res.data && res.data.message) || 'Terjadi kesalahan saat menyimpan proyek.');
      }
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') showAlert('error', 'Gagal terhubung ke server.');
    } finally {
      setLoading('btn-save-project', 'btn-save-project-text', false, 'Simpan Proyek', 'Menyimpan...');
    }
  }

  /* ---------- Keahlian: form tambah / edit ---------- */
  function fillSkillForm(s) {
    $('skill-id').value = s ? s.id : '';
    $('skill-name').value = s ? s.name : '';
    $('skill-category').value = s ? s.category : 'Frontend';
    $('skill-level').value = s ? s.level : 50;
  }

  async function openSkillModal(id) {
    clearFieldErrors('skill', SKILL_FIELDS);
    if (!id) {
      $('skill-modal-title').textContent = 'Tambah Keahlian Baru';
      fillSkillForm(null);
      openModal('skill-modal');
      return;
    }
    try {
      const res = await api('/admin/skills/' + id);
      if (!res.ok) { showAlert('error', (res.data && res.data.message) || 'Data keahlian tidak ditemukan.'); await loadSkills(); return; }
      $('skill-modal-title').textContent = 'Edit Data Keahlian';
      fillSkillForm(res.data.data);
      openModal('skill-modal');
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') showAlert('error', 'Gagal mengambil detail keahlian dari server.');
    }
  }

  async function submitSkill(e) {
    e.preventDefault();
    clearFieldErrors('skill', SKILL_FIELDS);
    setLoading('btn-save-skill', 'btn-save-skill-text', true, 'Simpan Keahlian', 'Menyimpan...');

    const id = $('skill-id').value;
    const payload = buildSkillPayload({ name: $('skill-name').value, category: $('skill-category').value, level: $('skill-level').value });

    try {
      const res = await api(id ? '/admin/skills/' + id : '/admin/skills', { method: id ? 'PUT' : 'POST', body: payload });
      if (res.ok) {
        closeModal('skill-modal');
        showAlert('success', res.data.message || 'Keahlian berhasil disimpan.');
        await loadSkills();
      } else if (res.status === 422) {
        showFieldErrors('skill', res.data.errors);
      } else {
        showAlert('error', (res.data && res.data.message) || 'Terjadi kesalahan saat menyimpan keahlian.');
      }
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') showAlert('error', 'Gagal terhubung ke server.');
    } finally {
      setLoading('btn-save-skill', 'btn-save-skill-text', false, 'Simpan Keahlian', 'Menyimpan...');
    }
  }

  /* ---------- Hapus (dengan modal konfirmasi) ---------- */
  function askDelete(type, id, label) {
    deleteTarget = { type: type, id: id };
    const text = $('delete-modal-text');
    if (text) text.textContent = 'Apakah Anda yakin ingin menghapus "' + label + '"? Tindakan ini tidak dapat dibatalkan.';
    openModal('delete-modal');
  }

  async function confirmDelete() {
    if (!deleteTarget) return;
    const target = deleteTarget;
    setLoading('btn-confirm-delete', 'btn-confirm-delete-text', true, 'Ya, Hapus Sekarang', 'Menghapus...');
    try {
      const res = await api('/admin/' + target.type + '/' + target.id, { method: 'DELETE' });
      closeModal('delete-modal');
      deleteTarget = null;
      showAlert(res.ok ? 'success' : 'error', (res.data && res.data.message) || (res.ok ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'));
      if (target.type === 'projects') await loadProjects(); else await loadSkills();
    } catch (error) {
      if (error.message !== 'Tidak terautentikasi') showAlert('error', 'Gagal terhubung ke server saat menghapus.');
    } finally {
      setLoading('btn-confirm-delete', 'btn-confirm-delete-text', false, 'Ya, Hapus Sekarang', 'Menghapus...');
    }
  }

  async function logout() {
    try { await api('/logout', { method: 'POST' }); } catch (e) { /* tetap keluar walau gagal */ }
    forceLogout();
  }

  /* ---------- Inisialisasi ---------- */
  function init() {
    const name = store.get(NAME_KEY);
    if (name && $('admin-greeting')) $('admin-greeting').textContent = 'Halo, ' + name;

    document.querySelectorAll('[data-tab]').forEach(function (btn) {
      btn.addEventListener('click', function () { setTab(btn.dataset.tab); });
    });

    $('btn-open-create-modal').addEventListener('click', function () {
      if (activeTab === 'projects') openProjectModal(null); else openSkillModal(null);
    });
    $('btn-close-project-modal').addEventListener('click', function () { closeModal('project-modal'); });
    $('btn-close-skill-modal').addEventListener('click', function () { closeModal('skill-modal'); });
    $('btn-cancel-delete').addEventListener('click', function () { closeModal('delete-modal'); deleteTarget = null; });
    $('btn-confirm-delete').addEventListener('click', confirmDelete);
    $('btn-logout').addEventListener('click', logout);
    $('form-project').addEventListener('submit', submitProject);
    $('form-skill').addEventListener('submit', submitSkill);
    $('project-thumbnail').addEventListener('input', updateThumbnailPreview);
    $('thumbnail-preview').addEventListener('error', function () { $('thumbnail-preview-box').classList.add('hidden'); });

    // Delegasi klik tombol Edit/Hapus pada baris tabel (tanpa onclick inline).
    document.addEventListener('click', function (e) {
      const btn = e.target && e.target.closest ? e.target.closest('[data-action]') : null;
      if (!btn) return;
      const type = btn.dataset.type;
      const id = Number(btn.dataset.id);
      if (btn.dataset.action === 'edit') {
        if (type === 'projects') openProjectModal(id); else openSkillModal(id);
      } else if (btn.dataset.action === 'delete') {
        askDelete(type, id, btn.dataset.label || 'data ini');
      }
    });

    // Tombol Esc menutup modal yang terbuka.
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') MODALS.forEach(closeModal);
    });

    setTab('projects');
    loadSkills();
    loadProjects();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

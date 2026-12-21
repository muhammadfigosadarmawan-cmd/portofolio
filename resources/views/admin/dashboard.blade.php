@extends('layouts.admin')

@section('title', 'Dashboard Admin | Panel Portofolio')

@section('content')
<!-- Navbar atas -->
<header class="sticky top-0 z-20 bg-surface-container-lowest/80 backdrop-blur-xl shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
  <div class="h-16 w-full max-w-[1280px] mx-auto px-gutter-mobile md:px-margin flex items-center justify-between">
    <div class="flex items-center gap-space-sm">
      <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-container to-tertiary-container text-on-primary font-headline-sm text-[13px] font-extrabold flex items-center justify-center">FD</span>
      <span class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-surface">Panel Portofolio</span>
      <span class="hidden sm:inline-block py-0.5 px-2.5 rounded-full bg-primary-container/20 text-primary font-label-code text-[11px] font-bold">Admin</span>
    </div>
    <div class="flex items-center gap-space-sm">
      <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden sm:inline font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Lihat Situs ↗</a>
      <span id="admin-greeting" class="hidden md:inline font-label-code text-[12px] text-on-surface-variant">Halo, Admin</span>
      <button id="btn-logout" type="button" class="py-2 px-4 rounded-full bg-error/10 text-error hover:bg-error/20 font-label-md text-label-md font-semibold transition-colors">Keluar (Logout)</button>
    </div>
  </div>
</header>

<main class="w-full max-w-[1280px] mx-auto px-gutter-mobile md:px-margin py-space-xl">
  <div class="flex flex-col gap-space-md sm:flex-row sm:items-end sm:justify-between mb-space-lg">
    <div>
      <p class="font-label-code text-label-code text-primary uppercase font-bold tracking-widest mb-space-xs">Manajemen Konten</p>
      <h1 id="page-title" class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg font-bold text-on-surface leading-tight">Kelola Koleksi Proyek</h1>
      <p id="page-subtitle" class="font-body-md text-body-md text-on-surface-variant mt-1">Tambah, ubah, atau hapus proyek yang tampil di website publik.</p>
    </div>
    <button id="btn-open-create-modal" type="button" class="inline-flex items-center justify-center gap-2 py-3 px-space-lg rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-lg shadow-primary-container/20 active:scale-95 transition-all">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span><span id="btn-create-text">Tambah Proyek Baru</span>
    </button>
  </div>

  <!-- Tab -->
  <div class="flex items-center gap-2 mb-space-md" role="tablist" aria-label="Jenis data">
    <button type="button" role="tab" data-tab="projects" aria-selected="true" class="tab-btn py-2 px-4 rounded-full bg-primary-container text-on-primary font-label-md text-label-md font-semibold transition-all">Proyek</button>
    <button type="button" role="tab" data-tab="skills" aria-selected="false" class="tab-btn py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Keahlian</button>
  </div>

  <!-- Notifikasi aksi -->
  <div id="dashboard-alert" role="status" aria-live="polite" class="hidden mb-space-md"></div>

  <!-- Panel Proyek -->
  <section id="panel-projects" data-panel="projects" class="rounded-2xl bg-surface-container-low border border-outline-variant/30 overflow-hidden shadow-lg">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse font-body-sm text-body-sm">
        <thead>
          <tr class="bg-surface-container text-on-surface-variant font-label-code text-[11px] uppercase tracking-wider">
            <th scope="col" class="py-3.5 px-4">Judul Proyek</th>
            <th scope="col" class="py-3.5 px-4">Kategori</th>
            <th scope="col" class="py-3.5 px-4">Teknologi</th>
            <th scope="col" class="py-3.5 px-4">Unggulan</th>
            <th scope="col" class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="projects-table-body" class="divide-y divide-outline-variant/20">
          <tr><td colspan="5" class="text-center py-8 text-on-surface-variant">Memuat data proyek dari server...</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Panel Keahlian -->
  <section id="panel-skills" data-panel="skills" class="hidden rounded-2xl bg-surface-container-low border border-outline-variant/30 overflow-hidden shadow-lg">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse font-body-sm text-body-sm">
        <thead>
          <tr class="bg-surface-container text-on-surface-variant font-label-code text-[11px] uppercase tracking-wider">
            <th scope="col" class="py-3.5 px-4">Nama Keahlian</th>
            <th scope="col" class="py-3.5 px-4">Kategori</th>
            <th scope="col" class="py-3.5 px-4">Level</th>
            <th scope="col" class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="skills-table-body" class="divide-y divide-outline-variant/20">
          <tr><td colspan="4" class="text-center py-8 text-on-surface-variant">Memuat data keahlian dari server...</td></tr>
        </tbody>
      </table>
    </div>
  </section>
</main>

<!-- MODAL FORM PROYEK (TAMBAH / EDIT) -->
<div id="project-modal" role="dialog" aria-modal="true" aria-labelledby="project-modal-title" class="fixed inset-0 z-30 hidden items-center justify-center p-4 bg-surface-container-lowest/70 backdrop-blur-sm overflow-y-auto flex">
  <div class="w-full max-w-lg my-auto rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-2xl p-space-lg">
    <h2 id="project-modal-title" class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-md">Tambah Proyek Baru</h2>
    <form id="form-project" class="flex flex-col gap-space-md" novalidate>
      <input type="hidden" id="project-id">
        <div class="flex flex-col gap-1.5">
          <label for="project-title" class="font-label-md text-label-md font-semibold text-on-surface">Judul Proyek *</label>
          <input id="project-title" type="text" required maxlength="150" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="project-error-title" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="project-category" class="font-label-md text-label-md font-semibold text-on-surface">Kategori *</label>
          <select id="project-category" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all"><option value="web">Web</option><option value="mobile">Mobile</option><option value="design">Design</option></select>
          <p id="project-error-category" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="project-tech_stack" class="font-label-md text-label-md font-semibold text-on-surface">Teknologi (pisahkan dengan koma) *</label>
          <input id="project-tech_stack" type="text" required placeholder="Laravel, Tailwind CSS, MySQL" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="project-error-tech_stack" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="project-description" class="font-label-md text-label-md font-semibold text-on-surface">Deskripsi Singkat *</label>
          <textarea id="project-description" rows="3" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all resize-none"></textarea>
          <p id="project-error-description" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
          <div class="flex flex-col gap-1.5">
            <label for="project-demo_url" class="font-label-md text-label-md font-semibold text-on-surface">URL Demo</label>
            <input id="project-demo_url" type="url" placeholder="https://..." class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
            <p id="project-error-demo_url" class="hidden font-body-sm text-[12px] text-error"></p>
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="project-repo_url" class="font-label-md text-label-md font-semibold text-on-surface">URL Repository</label>
            <input id="project-repo_url" type="url" placeholder="https://github.com/..." class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
            <p id="project-error-repo_url" class="hidden font-body-sm text-[12px] text-error"></p>
          </div>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="project-thumbnail" class="font-label-md text-label-md font-semibold text-on-surface">Thumbnail (URL gambar atau nama file di public/images)</label>
          <input id="project-thumbnail" type="text" placeholder="https://.../gambar.png" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="project-error-thumbnail" class="hidden font-body-sm text-[12px] text-error"></p>
          <div id="thumbnail-preview-box" class="hidden mt-1 rounded-xl overflow-hidden border border-outline-variant/30 bg-surface-container-lowest">
            <img id="thumbnail-preview" alt="Pratinjau thumbnail proyek" class="w-full max-h-40 object-cover">
          </div>
        </div>
        <div class="flex flex-col gap-1.5">
          <span class="font-label-md text-label-md font-semibold text-on-surface">Keahlian yang dipakai</span>
          <div id="project-skills" class="flex flex-wrap gap-2 max-h-36 overflow-y-auto p-1"></div>
          <p id="project-error-skill_ids" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
          <input id="project-is_featured" type="checkbox" class="w-4 h-4 accent-primary-container">
          <span class="font-label-md text-label-md text-on-surface">Tandai sebagai proyek unggulan</span>
        </label>
      <div class="flex justify-end gap-space-sm pt-space-md border-t border-outline-variant/30">
        <button type="button" id="btn-close-project-modal" class="py-2.5 px-5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md font-semibold transition-colors">Batal</button>
        <button type="submit" id="btn-save-project" class="py-2.5 px-6 rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-md active:scale-95 transition-all disabled:opacity-60 disabled:cursor-not-allowed"><span id="btn-save-project-text">Simpan Proyek</span></button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL FORM KEAHLIAN (TAMBAH / EDIT) -->
<div id="skill-modal" role="dialog" aria-modal="true" aria-labelledby="skill-modal-title" class="fixed inset-0 z-30 hidden items-center justify-center p-4 bg-surface-container-lowest/70 backdrop-blur-sm overflow-y-auto flex">
  <div class="w-full max-w-md my-auto rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-2xl p-space-lg">
    <h2 id="skill-modal-title" class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-md">Tambah Keahlian Baru</h2>
    <form id="form-skill" class="flex flex-col gap-space-md" novalidate>
      <input type="hidden" id="skill-id">
        <div class="flex flex-col gap-1.5">
          <label for="skill-name" class="font-label-md text-label-md font-semibold text-on-surface">Nama Keahlian *</label>
          <input id="skill-name" type="text" required maxlength="80" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="skill-error-name" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="skill-category" class="font-label-md text-label-md font-semibold text-on-surface">Kategori *</label>
          <select id="skill-category" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all"><option value="Frontend">Frontend</option><option value="Backend">Backend</option><option value="Database">Database</option><option value="Tools">Tools</option></select>
          <p id="skill-error-category" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="skill-level" class="font-label-md text-label-md font-semibold text-on-surface">Level (0-100) *</label>
          <input id="skill-level" type="number" required min="0" max="100" step="1" value="50" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="skill-error-level" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
      <div class="flex justify-end gap-space-sm pt-space-md border-t border-outline-variant/30">
        <button type="button" id="btn-close-skill-modal" class="py-2.5 px-5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md font-semibold transition-colors">Batal</button>
        <button type="submit" id="btn-save-skill" class="py-2.5 px-6 rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-md active:scale-95 transition-all disabled:opacity-60 disabled:cursor-not-allowed"><span id="btn-save-skill-text">Simpan Keahlian</span></button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL KONFIRMASI HAPUS AMAN -->
<div id="delete-modal" role="alertdialog" aria-modal="true" aria-labelledby="delete-modal-title" aria-describedby="delete-modal-text" class="fixed inset-0 z-40 hidden items-center justify-center p-4 bg-surface-container-lowest/70 backdrop-blur-sm flex">
  <div class="w-full max-w-sm rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-2xl p-space-lg text-center">
    <div class="mx-auto mb-space-sm w-12 h-12 rounded-full bg-error/10 text-error flex items-center justify-center"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">warning</span></div>
    <h3 id="delete-modal-title" class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-xs">Konfirmasi Hapus</h3>
    <p id="delete-modal-text" class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
    <div class="flex justify-center gap-space-sm">
      <button type="button" id="btn-cancel-delete" class="py-2.5 px-5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md font-semibold transition-colors">Batal</button>
      <button type="button" id="btn-confirm-delete" class="py-2.5 px-5 rounded-full bg-error text-surface font-label-md text-label-md font-bold shadow-md active:scale-95 transition-all disabled:opacity-60 disabled:cursor-not-allowed"><span id="btn-confirm-delete-text">Ya, Hapus Sekarang</span></button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  window.ADMIN_CONFIG = {
    apiBase: @json(url('/api')),
    loginUrl: @json(route('admin.login')),
    imageBase: @json(url('/images'))
  };
</script>
<script src="{{ asset('js/admin.js') }}" defer></script>
@endpush

<!-- PROJECTS — dirender dinamis dari GET /api/portfolio/projects oleh public/js/portfolio.js -->
<section id="proyek" class="py-space-xl lg:py-space-2xl">
  <x-section-heading kicker="03 / PROYEK PILIHAN" title="Karya & Eksplorasi Digital">Gunakan filter atau kolom pencarian untuk menemukan proyek. Tautan demo dan repository bisa diganti setelah tersedia.</x-section-heading>

  <div class="flex flex-col gap-space-md md:flex-row md:items-center md:justify-between mb-space-lg">
    <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar" role="group" aria-label="Filter proyek">
      <button type="button" data-category="all" aria-pressed="true" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-primary-container text-on-primary font-label-md text-label-md font-semibold transition-all">Semua <span id="filter-count-all"></span></button>
      <button type="button" data-category="mobile" aria-pressed="false" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Mobile</button>
      <button type="button" data-category="design" aria-pressed="false" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Design</button>
      <button type="button" data-category="web" aria-pressed="false" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Web</button>
    </div>
    <div class="relative w-full md:w-72">
      <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
      <input id="search-project" type="search" placeholder="Cari proyek atau teknologi..." aria-label="Cari proyek" autocomplete="off" class="w-full pl-10 pr-4 py-2.5 rounded-full bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all">
    </div>
  </div>

  <div id="projects-container" class="flex flex-col gap-space-lg md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-gutter" aria-live="polite" aria-busy="true">
    <noscript><p class="col-span-full font-body-sm text-body-sm text-on-surface-variant">Aktifkan JavaScript untuk melihat daftar proyek.</p></noscript>
  </div>
  <p class="mt-space-lg font-body-sm text-body-sm text-on-surface-variant">Penting: ilustrasi kartu dibuat otomatis dari kategori proyek. Isi kolom thumbnail, demo, dan repository di database dengan data asli milikmu sebelum dikumpulkan.</p>
</section>

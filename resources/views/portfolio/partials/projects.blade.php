<!-- PROJECTS -->
<section id="proyek" class="py-space-xl lg:py-space-2xl">
  <x-section-heading kicker="03 / PROYEK PILIHAN" title="Karya & Eksplorasi Digital">Gunakan filter untuk melihat kategori proyek. Tautan demo dan repository bisa diganti setelah tersedia.</x-section-heading>

  <div class="flex items-center gap-2 mb-space-lg overflow-x-auto pb-1 no-scrollbar" role="group" aria-label="Filter proyek">
    <button type="button" data-category="all" aria-pressed="true" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-primary-container text-on-primary font-label-md text-label-md font-semibold transition-all">Semua ({{ count($projects) }})</button>
    <button type="button" data-category="mobile" aria-pressed="false" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Mobile</button>
    <button type="button" data-category="design" aria-pressed="false" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Design</button>
    <button type="button" data-category="web" aria-pressed="false" class="filter-btn shrink-0 py-2 px-4 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md font-semibold transition-all hover:bg-surface-container-high">Web</button>
  </div>

  <div class="flex flex-col gap-space-lg md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-gutter">
    @foreach ($projects as $project)
    <article class="project-item rounded-2xl bg-surface-container-low border border-outline-variant/30 overflow-hidden shadow-lg flex flex-col" data-cat="{{ $project['category'] }}">
      <div class="w-full h-52 bg-surface-container-high relative overflow-hidden flex items-center justify-center p-space-md" role="img" aria-label="{{ $project['art_label'] }}">
        @switch($project['art'])
          @case('one')
          <div class="absolute inset-0 bg-gradient-to-br from-tertiary-container/30 via-surface-container-high to-primary-container/20"></div>
          <div class="relative w-full max-w-[260px] rounded-xl bg-surface-container-lowest p-3 shadow-2xl flex flex-col">
            <div class="flex items-center justify-between mb-2"><span class="font-label-code text-[10px] text-tertiary font-bold tracking-wider">TUKANGIN APP</span><span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span></div>
            <div class="h-16 rounded-lg bg-surface-container-high flex items-center justify-center text-center p-2 mb-2"><span class="font-label-code text-[11px] text-on-surface font-semibold">Cari Layanan Perbaikan Rumah</span></div>
            <div class="flex gap-1.5"><div class="flex-1 h-5 rounded bg-tertiary/20 flex items-center justify-center font-label-code text-[9px] text-tertiary">Pilih Layanan</div><div class="flex-1 h-5 rounded bg-primary/20 flex items-center justify-center font-label-code text-[9px] text-primary">Detail Pesanan</div></div>
          </div>
          @break
          @case('two')
          <div class="absolute inset-0 bg-gradient-to-br from-primary-container/25 via-surface-container-high to-secondary-container/20"></div>
          <div class="relative w-full max-w-[260px] rounded-xl bg-surface-container-lowest p-3 shadow-2xl flex flex-col">
            <div class="flex items-center justify-between mb-2"><span class="font-label-code text-[10px] text-primary font-bold tracking-wider">FIGMA PROTOTYPE</span><span class="material-symbols-outlined text-[14px] text-primary" aria-hidden="true">lightbulb</span></div>
            <div class="h-16 rounded-lg bg-surface-container-high flex flex-col items-center justify-center text-center p-2 mb-2"><span class="font-label-code text-[11px] text-on-surface font-semibold">Aplikasi Penjualan Lampu</span><span class="font-label-code text-[9px] text-on-surface-variant">Katalog • Detail Produk</span></div>
            <div class="h-5 rounded bg-primary-container/20 flex items-center justify-center font-label-code text-[9px] text-primary font-bold">Wireframe • Prototype</div>
          </div>
          @break
          @case('three')
          <div class="absolute inset-0 bg-gradient-to-br from-secondary-container/25 via-surface-container to-primary/20"></div>
          <div class="relative w-full max-w-[260px] rounded-xl bg-surface-container-lowest p-3 shadow-2xl flex flex-col">
            <div class="flex items-center gap-1.5 mb-2"><span class="w-2 h-2 rounded-full bg-error"></span><span class="w-2 h-2 rounded-full bg-tertiary"></span><span class="w-2 h-2 rounded-full bg-primary"></span><span class="font-label-code text-[9px] text-on-surface-variant ml-auto">Laravel • Tailwind</span></div>
            <div class="h-16 rounded-lg bg-surface-container-high flex flex-col justify-center px-3 mb-2"><span class="font-label-code text-[11px] text-primary font-bold">Portofolio Personal</span><span class="font-label-code text-[9px] text-on-surface-variant">Profil • Proyek • Kontak</span></div>
            <div class="h-5 rounded bg-surface-container flex items-center justify-between px-2 font-label-code text-[9px] text-secondary"><span>Dark UI</span><span>Responsive</span></div>
          </div>
          @break
        @endswitch
      </div>

      <div class="p-space-lg flex flex-col flex-1">
        <div class="flex items-center gap-2 mb-space-xs flex-wrap">
          <span class="py-1 px-2.5 rounded-full {{ $project['accent']['pill'] }} font-label-code text-[11px] font-semibold">{{ $project['meta'] }}</span>
          @foreach ($project['tags'] as $tag)
          <span class="py-1 px-2.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-code text-[11px]">{{ $tag }}</span>
          @endforeach
        </div>
        <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-xs">{{ $project['title'] }}</h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-space-md">{{ $project['description'] }}</p>
        <div class="mt-auto flex items-center gap-space-sm pt-space-xs">
          <a href="{{ $project['demo_url'] }}" class="flex-1 py-2.5 px-space-md rounded-full {{ $project['accent']['btn'] }} text-on-primary font-label-md text-label-md font-bold text-center active:scale-95 transition-all">{{ $project['demo_label'] }} ↗</a>
          <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer" class="py-2.5 px-4 rounded-full bg-surface-container text-on-surface font-label-md text-label-md font-semibold text-center hover:bg-surface-container-high transition-colors">Repository ↗</a>
        </div>
      </div>
    </article>
    @endforeach
  </div>
  <p class="mt-space-lg font-body-sm text-body-sm text-on-surface-variant">Penting: kartu ini menggunakan ilustrasi dan tautan contoh. Ganti dengan screenshot, demo, dan repository asli milikmu sebelum dikumpulkan.</p>
</section>

<!-- SKILLS -->
<section id="keahlian" class="py-space-xl lg:py-space-2xl">
  <x-section-heading kicker="02 / KEAHLIAN" title="Keahlian Teknis & Toolkit Pengembangan">Kategori skill di bawah ini dapat diperbarui seiring bertambahnya pengalaman.</x-section-heading>

  <div class="flex flex-col gap-space-md md:grid md:grid-cols-2 xl:grid-cols-4 md:gap-gutter">
    @foreach ($skills as $skill)
    <article class="p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 flex flex-col">
      <div class="flex items-center justify-between mb-space-sm">
        <div class="flex items-center gap-space-xs">
          <span class="material-symbols-outlined {{ $skill['color'] }} text-[24px]" aria-hidden="true">{{ $skill['icon'] }}</span>
          <h3 class="font-label-lg text-label-lg font-bold text-on-surface">{{ $skill['title'] }}</h3>
        </div>
        <span class="font-label-code text-[12px] font-bold {{ $skill['color'] }}">{{ $skill['level'] }}%</span>
      </div>
      <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">{{ $skill['description'] }}</p>
      <div class="flex flex-wrap gap-1.5 mb-space-md">
        @foreach ($skill['tags'] as $tag)
        <span class="py-1 px-2.5 rounded-full font-label-code text-[11px] {{ $tag['highlight'] ? 'bg-primary-container/20 text-primary font-semibold' : 'bg-surface-container-highest text-on-surface-variant' }}">{{ $tag['label'] }}</span>
        @endforeach
      </div>
      <div class="mt-auto">
        <div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden mb-space-sm" role="progressbar" aria-valuenow="{{ $skill['level'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Tingkat belajar {{ $skill['title'] }}">
          <div class="h-full bg-gradient-to-r {{ $skill['bar'] }} rounded-full" style="width:{{ $skill['level'] }}%"></div>
        </div>
        <div class="flex items-center justify-between text-on-surface-variant font-label-code text-[11px]">
          <span>Status penguasaan</span><span class="{{ $skill['color'] }} font-semibold">{{ $skill['caption'] }}</span>
        </div>
      </div>
    </article>
    @endforeach
  </div>
  <p class="mt-space-lg font-body-sm text-body-sm text-on-surface-variant">Catatan: indikator merupakan gambaran belajar pribadi, bukan hasil sertifikasi atau penilaian resmi.</p>
</section>

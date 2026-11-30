<!-- EXPERIENCE / EDUCATION -->
<section id="pendidikan" class="py-space-xl lg:py-space-2xl">
  <div class="lg:grid lg:grid-cols-12 lg:gap-16">
    <x-section-heading kicker="04 / PENDIDIKAN & PENGALAMAN" title="Jejak Langkah Akademik & Praktik" class="lg:col-span-5 lg:sticky lg:top-24 lg:self-start">Rangkaian proses belajar formal dan eksplorasi proyek dalam membangun fondasi rekayasa perangkat lunak.</x-section-heading>

    <div class="lg:col-span-7">
      <div class="relative pl-6 flex flex-col gap-space-lg">
        <div class="absolute left-[5px] top-3 bottom-3 w-0.5 bg-surface-container-highest" aria-hidden="true"></div>
        @foreach ($timeline as $item)
        <article class="relative flex flex-col">
          <div class="absolute -left-6 top-1.5 w-3 h-3 rounded-full bg-current dot-glow {{ $item['color'] }}" aria-hidden="true"></div>
          <div class="flex items-center gap-2 flex-wrap mb-1">
            <span class="font-label-code text-[11px] font-bold {{ $item['color'] }} uppercase tracking-wider">{{ $item['date'] }}</span>
            <span class="py-0.5 px-2 rounded-full bg-surface-container-high text-on-surface-variant font-label-code text-[10px] tracking-wider">{{ $item['type'] }}</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ $item['title'] }}</h3>
          <h4 class="font-label-md text-label-md text-on-surface-variant mt-0.5">{{ $item['subtitle'] }}</h4>
          <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $item['description'] }}</p>
        </article>
        @endforeach
      </div>
      <p class="mt-space-lg font-body-sm text-body-sm text-on-surface-variant">Silakan tambahkan nama SMA/SMK, tahun pendidikan, organisasi, magang, atau kepanitiaan yang benar-benar pernah diikuti.</p>
    </div>
  </div>
</section>

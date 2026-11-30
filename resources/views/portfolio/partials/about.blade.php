<!-- ABOUT -->
@php
  $techCount = collect($skills)->pluck('tags')->flatten(1)->pluck('label')->unique()->count();
@endphp
<section id="tentang" class="py-space-xl lg:py-space-2xl">
  <x-section-heading kicker="01 / TENTANG SAYA" title="Mengembangkan ide menjadi pengalaman digital." class="mb-space-md" />

  <div class="flex flex-col gap-space-md lg:grid lg:grid-cols-12 lg:gap-gutter">
    <div class="order-1 lg:col-span-7 p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30">
      <p class="font-body-lg text-body-lg text-on-surface mb-space-sm">Saya menempuh pendidikan S1 Informatika di <strong class="font-semibold">Universitas Teknokrat Indonesia</strong>, Lampung.</p>
      <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-sm">Saya tertarik mempelajari pengembangan web dari sisi tampilan maupun proses di baliknya. Saya ingin terus meningkatkan kemampuan dalam membangun website yang responsif, mudah digunakan, dan memiliki struktur kode yang rapi.</p>
      <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">Saat ini saya mengembangkan keterampilan HTML, CSS, Tailwind CSS, JavaScript, PHP, Laravel, dan MySQL melalui perkuliahan serta proyek latihan.</p>
      <a href="#proyek" class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:underline">Lihat proyek saya <span aria-hidden="true">→</span></a>
    </div>

    <div class="order-3 lg:order-2 lg:col-span-5 grid grid-cols-2 gap-space-sm content-start">
      <div class="p-space-md rounded-2xl bg-surface-container-high flex flex-col">
        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary to-tertiary">{{ count($projects) }}</span>
        <span class="font-label-code text-[11px] uppercase tracking-wider text-on-surface-variant mt-1">Proyek Pilihan</span>
      </div>
      <div class="p-space-md rounded-2xl bg-surface-container-high flex flex-col">
        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-transparent bg-clip-text bg-gradient-to-r from-tertiary to-secondary">{{ $techCount }}</span>
        <span class="font-label-code text-[11px] uppercase tracking-wider text-on-surface-variant mt-1">Teknologi &amp; Tools</span>
      </div>
      <div class="p-space-md rounded-2xl bg-surface-container-high flex flex-col">
        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-on-surface">S1</span>
        <span class="font-label-code text-[11px] uppercase tracking-wider text-on-surface-variant mt-1">Informatika UTI</span>
      </div>
      <div class="p-space-md rounded-2xl bg-surface-container-high flex flex-col">
        <span class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-primary">{{ count($skills) }}</span>
        <span class="font-label-code text-[11px] uppercase tracking-wider text-on-surface-variant mt-1">Kategori Keahlian</span>
      </div>
    </div>

    <div class="order-2 lg:order-3 lg:col-span-12 flex flex-col gap-space-sm md:grid md:grid-cols-3 md:gap-gutter">
      <div class="p-space-md rounded-2xl bg-surface-container flex items-start gap-space-md">
        <div class="w-10 h-10 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center shrink-0 font-headline-sm text-headline-sm font-bold">01</div>
        <div class="flex-1"><h3 class="font-label-lg text-label-lg font-bold text-on-surface mb-1">Web Development</h3><p class="font-body-sm text-body-sm text-on-surface-variant">Belajar membangun antarmuka responsif dan fungsional.</p></div>
      </div>
      <div class="p-space-md rounded-2xl bg-surface-container flex items-start gap-space-md">
        <div class="w-10 h-10 rounded-xl bg-tertiary/20 text-tertiary flex items-center justify-center shrink-0 font-headline-sm text-headline-sm font-bold">02</div>
        <div class="flex-1"><h3 class="font-label-lg text-label-lg font-bold text-on-surface mb-1">UI / UX Design</h3><p class="font-body-sm text-body-sm text-on-surface-variant">Memperhatikan struktur informasi dan kenyamanan pengguna.</p></div>
      </div>
      <div class="p-space-md rounded-2xl bg-surface-container flex items-start gap-space-md">
        <div class="w-10 h-10 rounded-xl bg-secondary-container/20 text-secondary flex items-center justify-center shrink-0 font-headline-sm text-headline-sm font-bold">03</div>
        <div class="flex-1"><h3 class="font-label-lg text-label-lg font-bold text-on-surface mb-1">Continuous Learning</h3><p class="font-body-sm text-body-sm text-on-surface-variant">Terbuka untuk masukan, tantangan, dan kolaborasi.</p></div>
      </div>
    </div>
  </div>
</section>

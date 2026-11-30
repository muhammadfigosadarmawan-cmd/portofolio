<!-- CERTIFICATES -->
<section id="sertifikat" class="py-space-xl lg:py-space-2xl">
  <x-section-heading kicker="05 / SERTIFIKAT & PENCAPAIAN" title="Belajar adalah proses yang terus berjalan.">Bagian ini disiapkan untuk mencantumkan bukti pelatihan, seminar, sertifikasi, atau lomba.</x-section-heading>

  <div class="flex flex-col gap-space-md md:grid md:grid-cols-2 md:gap-gutter">
    @foreach ($certificates as $cert)
    <article class="p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 flex flex-col">
      <div class="flex items-center justify-between gap-2 mb-space-sm">
        <div class="w-10 h-10 rounded-xl {{ $cert['color'] }} flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $cert['icon'] }}</span></div>
        <span class="px-2.5 py-1 rounded-full bg-surface-container-high text-tertiary font-label-code text-[11px] font-bold text-right">{{ $cert['year'] }}</span>
      </div>
      <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-1">{{ $cert['title'] }}</h3>
      <p class="font-body-sm text-body-sm text-on-surface mb-1"><strong class="font-semibold">Penerbit:</strong> {{ $cert['issuer'] }}</p>
      <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">{{ $cert['description'] }}</p>
      <div class="mt-auto pt-space-xs font-label-code text-[11px]"><a href="#kontak" class="text-primary font-bold hover:underline">Tambahkan detail ↗</a></div>
    </article>
    @endforeach
  </div>
  <p class="mt-space-lg font-body-sm text-body-sm text-on-surface-variant">Dua kartu di atas adalah placeholder, bukan klaim sertifikat yang sudah dimiliki. Isi dengan data yang benar atau hapus jika belum ada.</p>
</section>

<!-- HERO -->
<section id="beranda" class="relative pt-space-lg pb-space-xl lg:pt-space-2xl lg:pb-space-2xl flex flex-col items-center">
  <div class="absolute top-10 left-1/2 -translate-x-1/2 w-72 h-72 lg:w-[28rem] lg:h-[28rem] bg-primary-container/15 rounded-full blur-3xl pointer-events-none -z-10" aria-hidden="true"></div>
  <div class="absolute top-48 right-0 w-64 h-64 lg:w-96 lg:h-96 bg-tertiary/10 rounded-full blur-3xl pointer-events-none -z-10" aria-hidden="true"></div>

  <div class="w-full flex flex-col items-center lg:grid lg:grid-cols-2 lg:gap-16 lg:items-center">
    <!-- Teks -->
    <div class="flex flex-col items-center lg:items-start text-center lg:text-left">
      <div class="inline-flex items-center gap-2 py-1.5 px-3.5 rounded-full bg-surface-container-high/90 backdrop-blur-md mb-space-md shadow-sm">
        <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-tertiary"></span></span>
        <span class="font-label-code text-[11px] font-semibold text-tertiary uppercase tracking-wider">Portofolio Mahasiswa Informatika</span>
      </div>

      <div class="w-full max-w-lg lg:max-w-none mb-space-lg">
        <p class="font-label-lg text-label-lg text-on-surface-variant mb-1">Halo, perkenalkan saya</p>
        <h1 class="font-display-hero text-headline-lg-mobile sm:text-display-hero-mobile lg:text-display-hero font-extrabold tracking-tight text-on-surface mb-space-sm">
          Muhammad Figo <span class="bg-gradient-to-r from-primary via-tertiary to-secondary bg-clip-text text-transparent">Darmawan.</span>
        </h1>
        <div class="inline-block py-1 px-3 rounded-full bg-surface-container-high/70 text-primary font-label-code text-[12px] font-semibold tracking-wide mb-space-md">
          Informatics Student • <span id="typing-text">Aspiring Web Developer</span><span class="typing-cursor" aria-hidden="true">|</span>
        </div>
        <p class="font-body-md lg:font-body-lg text-body-md lg:text-body-lg text-on-surface-variant leading-relaxed text-balance">
          Mahasiswa S1 Informatika <strong class="text-on-surface font-semibold">Universitas Teknokrat Indonesia</strong> yang tertarik pada pengembangan web, desain antarmuka, dan teknologi yang dapat membantu menyelesaikan masalah sehari-hari.
        </p>
      </div>

      <div class="flex items-center gap-space-sm w-full max-w-xs lg:max-w-sm justify-center lg:justify-start mb-space-lg">
        <a href="{{ asset('cv-figo.pdf') }}" download class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-space-md rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-lg shadow-primary-container/20 active:scale-95 transition-all text-center">
          <span>Unduh CV</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
        </a>
        <a href="#kontak" class="flex-1 inline-flex items-center justify-center gap-1.5 py-3 px-space-md rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold active:scale-95 transition-all text-center hover:bg-surface-container-highest">
          <span>Kontak Saya</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span>
        </a>
      </div>

      <div class="flex items-center justify-center lg:justify-start gap-2 flex-wrap">
        <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1.5 py-1.5 px-3 rounded-full bg-surface-container-low text-on-surface-variant hover:text-primary transition-colors font-label-code text-[12px]"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">code</span><span>GitHub</span></a>
        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1.5 py-1.5 px-3 rounded-full bg-surface-container-low text-on-surface-variant hover:text-primary transition-colors font-label-code text-[12px]"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">person_pin</span><span>LinkedIn</span></a>
        <a href="mailto:{{ $profile['email'] }}" class="flex items-center gap-1.5 py-1.5 px-3 rounded-full bg-surface-container-low text-on-surface-variant hover:text-primary transition-colors font-label-code text-[12px]"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span><span>Email</span></a>
      </div>

      <!-- Statistik GitHub (diisi dari api.github.com oleh portfolio.js) -->
      <div id="github-stats-container" class="mt-space-md flex justify-center lg:justify-start" aria-live="polite"></div>
    </div>

    <!-- Jendela profil -->
    <div class="w-full max-w-md mt-space-xl lg:mt-0 lg:justify-self-end">
      <div class="w-full rounded-2xl bg-surface-container-low border border-outline-variant/30 overflow-hidden shadow-2xl relative">
        <div class="h-10 px-4 bg-surface-container-high/80 flex items-center justify-between">
          <div class="flex items-center gap-1.5" aria-hidden="true">
            <div class="w-3 h-3 rounded-full bg-error"></div><div class="w-3 h-3 rounded-full bg-tertiary-container"></div><div class="w-3 h-3 rounded-full bg-primary-container"></div>
          </div>
          <div class="font-label-code text-[11px] font-semibold text-on-surface-variant flex items-center gap-1"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">terminal</span><span>FIGO_PROFILE.EXE</span></div>
          <div class="w-8"></div>
        </div>
        <div class="p-space-md flex flex-col items-center">
          <div class="w-full flex items-center justify-between flex-wrap gap-2 mb-space-sm">
            <span class="inline-flex items-center gap-1 py-1 px-2.5 rounded-full bg-surface-container-highest text-primary font-label-code text-[11px] font-semibold shadow-sm">✨ Creative Problem Solver</span>
            <span class="inline-flex items-center gap-1 py-1 px-2.5 rounded-full bg-surface-container-highest text-tertiary font-label-code text-[11px] font-semibold shadow-sm">⚡ Code &amp; Design</span>
          </div>
          <div class="relative w-full aspect-square max-w-[280px] lg:max-w-[320px] rounded-xl overflow-hidden bg-surface-container-highest flex items-center justify-center group">
            @if (file_exists(public_path('images/foto-figo.jpg')))
            <img id="profile-photo" width="640" height="640" src="{{ asset('images/foto-figo.jpg') }}" alt="Foto profil {{ $profile['name'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            @endif
            <div id="profile-placeholder" class="{{ file_exists(public_path('images/foto-figo.jpg')) ? 'hidden' : 'flex' }} absolute inset-0 flex-col items-center justify-center gap-2 bg-gradient-to-br from-primary-container/30 to-tertiary-container/20">
              <span class="font-display-hero text-[56px] leading-none font-extrabold bg-gradient-to-br from-primary to-tertiary bg-clip-text text-transparent">FD</span>
              <span class="font-label-code text-[11px] tracking-widest uppercase text-on-surface-variant">Informatics Student</span>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest/70 via-transparent to-transparent pointer-events-none"></div>
            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2">
              <span class="px-2 py-0.5 rounded bg-surface-container-lowest/90 font-label-code text-[10px] text-tertiary font-semibold uppercase tracking-wider">Teknokrat Indonesia</span>
              <span class="px-2 py-0.5 rounded bg-primary-container text-on-primary font-label-code text-[10px] font-bold">S1 INFORMATIKA</span>
            </div>
          </div>
          <div class="flex items-center justify-center gap-2 mt-space-md w-full">
            <span class="flex-1 text-center py-1.5 px-2 rounded-lg bg-surface-container font-label-code text-[11px] text-on-surface font-semibold">TAILWIND CSS</span>
            <span class="flex-1 text-center py-1.5 px-2 rounded-lg bg-surface-container font-label-code text-[11px] text-on-surface font-semibold">LARAVEL • PHP</span>
            <span class="flex-1 text-center py-1.5 px-2 rounded-lg bg-surface-container font-label-code text-[11px] text-on-surface font-semibold">FLUTTER • DART</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <a href="#tentang" class="mt-space-xl flex flex-col items-center gap-1 text-on-surface-variant hover:text-primary transition-colors">
    <span class="font-label-code text-[11px] tracking-widest uppercase">Eksplorasi Detail</span>
    <div class="w-5 h-8 rounded-full bg-surface-container-high flex items-start justify-center p-1"><div class="w-1.5 h-2 rounded-full bg-primary animate-bounce"></div></div>
  </a>
</section>

<!-- Loading screen -->
<div id="intro-loader" role="status" aria-label="Memuat website" class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-surface-container-lowest px-gutter-mobile">
  <div class="relative flex flex-col items-center justify-center p-space-xl rounded-2xl bg-surface-container-low max-w-sm w-full text-center shadow-2xl">
    <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-primary-container/20 to-tertiary-container/20 blur-xl" aria-hidden="true"></div>
    <div class="relative flex flex-col items-center w-full">
      <div class="relative w-24 h-24 flex items-center justify-center mb-space-md">
        <div class="absolute inset-0 rounded-full bg-gradient-to-tr from-primary via-tertiary to-secondary animate-spin opacity-80" style="padding:2.5px" aria-hidden="true">
          <div class="w-full h-full bg-surface-container-low rounded-full"></div>
        </div>
        <span class="relative z-10 w-14 h-14 rounded-xl bg-gradient-to-br from-primary-container to-tertiary-container text-on-primary font-headline-sm text-[22px] font-extrabold flex items-center justify-center shadow-md">FD</span>
      </div>
      <span class="font-label-code text-label-code text-primary uppercase tracking-widest mb-space-xs">Portfolio Environment</span>
      <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-xs">{{ $profile['name'] }}</h2>
      <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">Informatika • Universitas Teknokrat Indonesia</p>
      <div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden mb-space-sm">
        <div id="loader-bar" class="h-full bg-gradient-to-r from-primary via-tertiary to-secondary rounded-full transition-all duration-300" style="width:0%"></div>
      </div>
      <div class="flex items-center justify-between w-full font-label-code text-[11px] text-on-surface-variant mb-space-lg">
        <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span><span id="loader-status">Memuat portofolio</span></span>
        <span id="loader-percent" class="text-primary font-bold">0%</span>
      </div>
      <button id="dismiss-loader" type="button" class="w-full py-3 px-space-lg rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold tracking-wide shadow-lg active:scale-95 transition-all">Masuk ke Portofolio →</button>
    </div>
  </div>
</div>

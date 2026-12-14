<!-- CONTACT -->
<section id="kontak" class="py-space-xl lg:py-space-2xl">
  <div class="lg:grid lg:grid-cols-2 lg:gap-16 lg:items-start">
    <div>
      <x-section-heading kicker="06 / KONTAK" title="Mari terhubung dan berkolaborasi.">Isi formulir berikut untuk mengirim pesan. Pesanmu dikirim langsung tanpa memuat ulang halaman dan tersimpan di database.</x-section-heading>
      <div class="flex flex-col gap-space-sm mb-space-lg lg:mb-0">
        <a href="mailto:{{ $profile['email'] }}" class="p-space-md rounded-2xl bg-surface-container flex items-center gap-space-md hover:bg-surface-container-high transition-colors">
          <div class="w-10 h-10 rounded-xl bg-surface-container-high text-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">alternate_email</span></div>
          <div class="flex-1 min-w-0"><span class="font-label-code text-[11px] text-on-surface-variant uppercase tracking-wider block">Email</span><p class="font-label-md text-label-md font-semibold text-on-surface truncate">{{ $profile['email'] }}</p></div>
        </a>
        <div class="p-space-md rounded-2xl bg-surface-container flex items-center gap-space-md">
          <div class="w-10 h-10 rounded-xl bg-surface-container-high text-tertiary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span></div>
          <div class="flex-1 min-w-0"><span class="font-label-code text-[11px] text-on-surface-variant uppercase tracking-wider block">Lokasi</span><p class="font-label-md text-label-md font-semibold text-on-surface">{{ $profile['location'] }}</p></div>
        </div>
        <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer" class="p-space-md rounded-2xl bg-surface-container flex items-center gap-space-md hover:bg-surface-container-high transition-colors">
          <div class="w-10 h-10 rounded-xl bg-surface-container-high text-secondary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">code</span></div>
          <div class="flex-1 min-w-0"><span class="font-label-code text-[11px] text-on-surface-variant uppercase tracking-wider block">GitHub</span><p class="font-label-md text-label-md font-semibold text-on-surface truncate">{{ $profile['github_label'] }}</p></div>
        </a>
      </div>
    </div>

    <div class="p-space-lg rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-xl">
      <!-- Dikirim via fetch() ke POST /api/portfolio/messages oleh public/js/portfolio.js -->
      <form id="contact-form" class="flex flex-col gap-space-md" novalidate>
        <div id="toast-notification" role="status" aria-live="polite" class="hidden"></div>

        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="sender_name">Nama Lengkap</label>
          <input id="sender_name" name="sender_name" type="text" placeholder="Masukkan nama lengkap" autocomplete="name" required class="w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="error-sender_name" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="sender_email">Alamat Email</label>
          <input id="sender_email" name="sender_email" type="email" placeholder="nama@email.com" autocomplete="email" required class="w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="error-sender_email" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="subject">Subjek</label>
          <input id="subject" name="subject" type="text" placeholder="Subjek pesan" required class="w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="error-subject" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="body">Isi Pesan</label>
          <textarea id="body" name="body" rows="4" placeholder="Tulis pesan yang ingin disampaikan..." required class="w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all resize-none"></textarea>
          <p id="error-body" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <button id="btn-submit-message" type="submit" class="w-full py-3.5 px-space-lg rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-lg shadow-primary-container/20 active:scale-95 transition-all flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:active:scale-100">
          <span id="btn-text">Kirim Pesan</span>
          <svg id="btn-spinner" class="hidden animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
          <span id="btn-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
        </button>
      </form>
    </div>
  </div>
</section>

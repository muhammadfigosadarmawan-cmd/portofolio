<!-- CONTACT -->
@php
  $inputBase = 'w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all';
  $ok  = 'border-outline-variant/50';
  $bad = 'border-error';
@endphp
<section id="kontak" class="py-space-xl lg:py-space-2xl">
  <div class="lg:grid lg:grid-cols-2 lg:gap-16 lg:items-start">
    <div>
      <x-section-heading kicker="06 / KONTAK" title="Mari terhubung dan berkolaborasi.">Isi formulir berikut untuk mengirim pesan. Pesanmu akan tersimpan di database dan dibaca oleh pemilik portofolio.</x-section-heading>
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
      <form id="portfolio-contact-form" class="flex flex-col gap-space-md" method="POST" action="{{ route('contact.store') }}" novalidate>
        @csrf
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="contact-name">Nama Lengkap</label>
          <input id="contact-name" name="name" type="text" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autocomplete="name" required class="{{ $inputBase }} {{ $errors->has('name') ? $bad : $ok }}">
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="contact-email">Alamat Email</label>
          <input id="contact-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required class="{{ $inputBase }} {{ $errors->has('email') ? $bad : $ok }}">
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="contact-subject">Subjek</label>
          <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="Subjek pesan" required class="{{ $inputBase }} {{ $errors->has('subject') ? $bad : $ok }}">
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="font-label-md text-label-md font-semibold text-on-surface" for="contact-message">Isi Pesan</label>
          <textarea id="contact-message" name="message" rows="4" placeholder="Tulis pesan yang ingin disampaikan..." required class="{{ $inputBase }} resize-none {{ $errors->has('message') ? $bad : $ok }}">{{ old('message') }}</textarea>
        </div>
        <button id="form-submit-btn" type="submit" class="w-full py-3.5 px-space-lg rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-lg shadow-primary-container/20 active:scale-95 transition-all flex items-center justify-center gap-2">
          <span>Kirim Pesan</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
        </button>
        @if (session('status'))
        <div id="form-feedback" role="status" class="p-3 rounded-xl bg-surface-container font-body-sm text-body-sm text-tertiary text-center">{{ session('status') }}</div>
        @elseif ($errors->any())
        <div id="form-feedback" role="alert" class="p-3 rounded-xl bg-surface-container font-body-sm text-body-sm text-error text-center">{{ $errors->first() }}</div>
        @endif
      </form>
    </div>
  </div>
</section>

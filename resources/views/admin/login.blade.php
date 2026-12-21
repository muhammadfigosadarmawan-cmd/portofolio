@extends('layouts.admin')

@section('title', 'Login Administrator | Panel Portofolio')

@section('content')
<main class="min-h-screen flex items-center justify-center px-gutter-mobile py-space-xl">
  <div class="relative w-full max-w-md">
    <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-primary-container/20 to-tertiary-container/20 blur-xl" aria-hidden="true"></div>
    <div class="relative rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-2xl p-space-xl">
      <div class="text-center mb-space-lg">
        <span class="mx-auto mb-space-sm w-12 h-12 rounded-xl bg-gradient-to-br from-primary-container to-tertiary-container text-on-primary font-headline-sm text-[18px] font-extrabold flex items-center justify-center shadow-md">FD</span>
        <h1 class="font-headline-md text-headline-md font-bold text-on-surface">Login Administrator</h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Masukkan kredensial admin untuk mengelola portofolio.</p>
      </div>

      <div id="login-already" class="hidden mb-space-md p-3 rounded-xl bg-tertiary/10 border border-tertiary/30 text-tertiary font-body-sm text-body-sm text-center">
        Anda sudah login. <a href="{{ route('admin.dashboard') }}" class="font-bold underline">Lanjut ke Dashboard →</a>
      </div>

      <div id="login-error" role="alert" class="hidden mb-space-md p-3 rounded-xl bg-error/10 border border-error/30 text-error font-body-sm text-body-sm text-center"></div>

      <form id="form-login" class="flex flex-col gap-space-md" novalidate>
        <div class="flex flex-col gap-1.5">
          <label for="email" class="font-label-md text-label-md font-semibold text-on-surface">Email Administrator</label>
          <input id="email" name="email" type="email" autocomplete="username" required placeholder="admin@demo.com" class="w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="login-error-email" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="password" class="font-label-md text-label-md font-semibold text-on-surface">Kata Sandi</label>
          <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="••••••••" class="w-full px-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-md text-body-md transition-all">
          <p id="login-error-password" class="hidden font-body-sm text-[12px] text-error"></p>
        </div>
        <button id="btn-login" type="submit" class="w-full py-3.5 px-space-lg rounded-full bg-gradient-to-r from-primary-container to-tertiary-container text-on-primary font-label-md text-label-md font-bold shadow-lg shadow-primary-container/20 active:scale-95 transition-all flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:active:scale-100">
          <span id="btn-login-text">Masuk ke Dashboard</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
        </button>
      </form>

      @if (config('app.debug'))
      <p class="mt-space-md text-center font-label-code text-[11px] text-on-surface-variant">Mode debug: akun demo <strong class="text-on-surface">admin@demo.com</strong> / <strong class="text-on-surface">password123</strong></p>
      @endif

      <div class="mt-space-lg text-center">
        <a href="{{ route('home') }}" class="font-label-code text-[12px] text-on-surface-variant hover:text-primary transition-colors">← Kembali ke Halaman Utama Portofolio</a>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
  window.ADMIN_CONFIG = {
    apiBase: @json(url('/api')),
    dashboardUrl: @json(route('admin.dashboard'))
  };
</script>
<script src="{{ asset('js/admin-login.js') }}" defer></script>
@endpush

/**
 * Halaman Login Admin — Latihan 7.
 * Mengirim kredensial ke POST /api/login, menyimpan Bearer Token Sanctum di localStorage,
 * lalu mengarahkan ke dashboard.
 */
(function () {
  'use strict';

  const CFG = (typeof window !== 'undefined' && window.ADMIN_CONFIG) || {};
  const API = String(CFG.apiBase || '/api').replace(/\/$/, '');
  const DASHBOARD_URL = CFG.dashboardUrl || '/admin/dashboard';
  const TOKEN_KEY = 'admin_token';
  const NAME_KEY = 'admin_name';

  /** Pesan kesalahan ramah pengguna dari status HTTP + isi respons API. */
  function loginErrorMessage(status, data) {
    data = data || {};
    if (status === 422 && data.errors) {
      const first = Object.keys(data.errors).map(function (k) { return data.errors[k]; })[0];
      return (Array.isArray(first) ? first[0] : first) || 'Data yang dimasukkan tidak valid.';
    }
    if (status === 401) return data.message || 'Email atau kata sandi salah.';
    if (status === 429) return 'Terlalu banyak percobaan login. Mohon tunggu 1 menit sebelum mencoba lagi.';
    return data.message || 'Terjadi kesalahan pada server. Silakan coba lagi.';
  }

  if (typeof module !== 'undefined' && module.exports) {
    module.exports = { loginErrorMessage: loginErrorMessage };
    return;
  }

  const $ = function (id) { return document.getElementById(id); };
  const store = {
    get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) { /* abaikan */ } }
  };

  function setLoading(isLoading) {
    const btn = $('btn-login');
    const text = $('btn-login-text');
    if (btn) { btn.disabled = isLoading; btn.setAttribute('aria-busy', isLoading ? 'true' : 'false'); }
    if (text) text.textContent = isLoading ? 'Memverifikasi...' : 'Masuk ke Dashboard';
  }

  function clearErrors() {
    const banner = $('login-error');
    if (banner) { banner.textContent = ''; banner.classList.add('hidden'); }
    ['email', 'password'].forEach(function (f) {
      const el = $('login-error-' + f);
      if (el) { el.textContent = ''; el.classList.add('hidden'); }
    });
  }

  function showBanner(message) {
    const banner = $('login-error');
    if (!banner) return;
    banner.textContent = message;
    banner.classList.remove('hidden');
  }

  function init() {
    // Sudah punya token: tampilkan pemberitahuan + tautan ke dashboard (bukan redirect otomatis),
    // sehingga halaman login tetap bisa dilihat. Token kadaluarsa akan ditolak di dashboard & dibersihkan.
    const already = $('login-already');
    if (store.get(TOKEN_KEY) && already) already.classList.remove('hidden');

    const form = $('form-login');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      clearErrors();
      setLoading(true);
      let redirecting = false;

      try {
        const response = await fetch(API + '/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({ email: ($('email').value || '').trim(), password: $('password').value || '' })
        });

        let result = {};
        try { result = await response.json(); } catch (parseError) { /* bukan JSON */ }

        if (response.status === 200 && result.data && result.data.token) {
          store.set(TOKEN_KEY, result.data.token);
          store.set(NAME_KEY, (result.data.user && result.data.user.name) || 'Admin');
          redirecting = true;
          window.location.href = DASHBOARD_URL;
          return;
        }

        if (response.status === 422 && result.errors) {
          Object.keys(result.errors).forEach(function (field) {
            const el = $('login-error-' + field);
            if (el) { el.textContent = result.errors[field][0]; el.classList.remove('hidden'); }
          });
        }
        showBanner(loginErrorMessage(response.status, result));
      } catch (error) {
        console.error('Login error:', error);
        showBanner('Gagal terhubung ke server. Periksa koneksi atau pastikan backend aktif.');
      } finally {
        if (!redirecting) setLoading(false);
      }
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

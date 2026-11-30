<!-- Panel Status API — bukti pengerjaan Latihan 5a -->
<style>
  .api-status{position:fixed;bottom:20px;right:20px;z-index:45;width:340px;max-width:calc(100vw - 24px);
    background:#0f172a;color:#f1f5f9;padding:16px 20px;border-radius:12px;font-family:ui-monospace,monospace;
    font-size:13px;line-height:1.7;box-shadow:0 4px 24px rgba(0,0,0,.4)}
  .api-status summary{cursor:pointer;color:#38bdf8;font-weight:bold;font-size:14px}
  .api-status a{color:#93c5fd;text-decoration:none}
  .api-status a:hover{text-decoration:underline}
  .api-status hr{border:0;border-top:1px solid #334155;margin:10px 0}
  @media (max-width:767px){.api-status{bottom:80px;right:12px}}
</style>
<details class="api-status" open>
  <summary>🚀 API Status — Latihan 5a</summary>
  <div style="margin-top:8px">
    <div>🎓 <strong>{{ config('portfolio.profile.name') }}</strong></div>
    <div>🆔 NPM: <strong>{{ config('portfolio.profile.npm') }}</strong></div>
    <div>📦 Laravel: <strong>{{ app()->version() }}</strong></div>
    <hr>
    <div style="color:#86efac;font-size:12px;font-weight:bold;margin-bottom:4px">ENDPOINT AKTIF:</div>
    @foreach ([
        '/api/portfolio/profile',
        '/api/portfolio/skills',
        '/api/portfolio/projects',
        '/api/portfolio/experiences',
        '/api/portfolio/certificates',
    ] as $endpoint)
    <div><span style="color:#fbbf24">GET</span> <a href="{{ url($endpoint) }}" target="_blank" rel="noopener">{{ $endpoint }}</a></div>
    @endforeach
  </div>
</details>

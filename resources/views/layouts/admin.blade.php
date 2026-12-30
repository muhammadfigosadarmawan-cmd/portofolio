@php
  // true bila aset sudah dibangun (npm run build) atau `npm run dev` sedang berjalan.
  $viteReady = file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#121220">
  <title>@yield('title', 'Panel Admin | Portofolio')</title>
  @include('layouts.partials.head-assets')
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md min-h-screen relative selection:bg-primary-container selection:text-on-primary-container">
  <div class="fixed inset-0 -z-10 bg-grid pointer-events-none" aria-hidden="true"></div>
@yield('content')
@stack('scripts')
</body>
</html>

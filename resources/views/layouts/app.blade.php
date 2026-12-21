<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Portofolio Muhammad Figo Darmawan, mahasiswa S1 Informatika.">
  <meta name="theme-color" content="#121220">
  <title>@yield('title', 'Muhammad Figo Darmawan | Portfolio')</title>

  @include('layouts.partials.head-assets')
  <script src="{{ asset('js/app.js') }}" defer></script>
  <noscript><style>#intro-loader{display:none!important}</style></noscript>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md flex flex-col min-h-screen relative selection:bg-primary-container selection:text-on-primary-container">
  <div class="fixed inset-0 -z-10 bg-grid pointer-events-none" aria-hidden="true"></div>
@yield('content')
</body>
</html>

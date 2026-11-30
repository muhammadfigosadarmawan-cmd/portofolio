<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Portofolio Muhammad Figo Darmawan, mahasiswa S1 Informatika.">
  <meta name="theme-color" content="#121220">
  <title>@yield('title', 'Muhammad Figo Darmawan | Portfolio')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script>
    /* Terapkan tema tersimpan sebelum halaman tampil (hindari kedip). */
    try { if (localStorage.getItem('figo-theme') === 'light') document.documentElement.classList.add('light'); } catch (e) {}
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    const v = (name) => `rgb(var(--${name}) / <alpha-value>)`;
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            /* berubah mengikuti tema (lihat public/css/app.css) */
            'surface': v('surface'), 'background': v('surface'), 'surface-dim': v('surface'),
            'surface-container-lowest': v('surface-container-lowest'),
            'surface-container-low': v('surface-container-low'),
            'surface-container': v('surface-container'),
            'surface-container-high': v('surface-container-high'),
            'surface-container-highest': v('surface-container-highest'),
            'on-surface': v('on-surface'), 'on-background': v('on-surface'),
            'on-surface-variant': v('on-surface-variant'),
            'outline-variant': v('outline-variant'),
            'primary': v('primary'), 'surface-tint': v('primary'),
            'secondary': v('secondary'),
            'tertiary': v('tertiary'),
            'error': v('error'),
            /* tetap sama di kedua tema */
            'primary-container': '#a78bfa',
            'on-primary': '#381385',
            'on-primary-container': '#3c1989',
            'secondary-container': '#0267b8',
            'on-secondary-container': '#d6e5ff',
            'tertiary-container': '#00a8e2',
            'on-tertiary-container': '#00394f'
          },
          borderRadius: { DEFAULT: '0.25rem', lg: '0.5rem', xl: '0.75rem', full: '9999px' },
          spacing: {
            'space-xs': '0.25rem', 'space-sm': '0.5rem', 'space-md': '1rem', 'space-lg': '1.5rem',
            'space-xl': '2.5rem', 'space-2xl': '4rem',
            'gutter': '1.5rem', 'gutter-mobile': '1rem', 'margin': '2.5rem', 'margin-mobile': '1.25rem'
          },
          fontFamily: {
            'display-hero': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'display-hero-mobile': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'headline-lg': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'headline-lg-mobile': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'headline-md': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'headline-sm': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'label-lg': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'label-md': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            'body-lg': ['Inter', 'system-ui', 'sans-serif'],
            'body-md': ['Inter', 'system-ui', 'sans-serif'],
            'body-sm': ['Inter', 'system-ui', 'sans-serif'],
            'label-code': ['Inter', 'system-ui', 'sans-serif']
          },
          fontSize: {
            'display-hero': ['64px', { lineHeight: '72px', letterSpacing: '-0.03em', fontWeight: '800' }],
            'display-hero-mobile': ['40px', { lineHeight: '48px', letterSpacing: '-0.02em', fontWeight: '800' }],
            'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.02em', fontWeight: '700' }],
            'headline-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.01em', fontWeight: '700' }],
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.01em', fontWeight: '600' }],
            'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.01em', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.02em', fontWeight: '600' }],
            'label-code': ['12px', { lineHeight: '16px', letterSpacing: '0.04em', fontWeight: '500' }],
            'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
            'body-md': ['15px', { lineHeight: '24px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '20px', fontWeight: '400' }]
          }
        }
      }
    };
  </script>
  <script src="{{ asset('js/app.js') }}" defer></script>
  <noscript><style>#intro-loader{display:none!important}</style></noscript>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md flex flex-col min-h-screen relative selection:bg-primary-container selection:text-on-primary-container">
  <div class="fixed inset-0 -z-10 bg-grid pointer-events-none" aria-hidden="true"></div>
@yield('content')
</body>
</html>

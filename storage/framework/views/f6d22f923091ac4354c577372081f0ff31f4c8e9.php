<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <meta name="description" content="Portofolio Muhammad Figo Darmawan, mahasiswa S1 Informatika.">
  <meta name="theme-color" content="#080816">
  <title><?php echo $__env->yieldContent('title', 'Muhammad Figo Darmawan | Portfolio'); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            night: '#080816',
            panel: '#111127',
            violetglow: '#a78bfa',
            blueglow: '#60a5fa'
          },
          boxShadow: {
            glow: '0 0 35px rgba(139, 92, 246, .18)'
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/loader.css')); ?>">
  <script src="<?php echo e(asset('js/loader.js')); ?>" defer></script>
  <script src="<?php echo e(asset('js/main.js')); ?>" defer></script>
</head>
<body class="bg-night text-slate-100 antialiased">
<?php echo $__env->yieldContent('content'); ?>
</body>
</html>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/layouts/app.blade.php ENDPATH**/ ?>
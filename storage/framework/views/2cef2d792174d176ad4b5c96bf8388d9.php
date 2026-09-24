<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $__env->yieldContent('title', 'Aplikasi Ticketing'); ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          ink: '#1A2233',
          inksub: '#5B6472',
          surface: '#FFFFFF',
          base: '#F3F5F8',
          line: '#E4E7EC',
          navy: '#141B2B',
          navy2: '#212B41',
          brand: '#2D5DAA',
          brandsoft: '#EAF0FB',
          success: '#1E8A5F',
          successsoft: '#E8F5EF',
          warn: '#B8791C',
          warnsoft: '#FBF1E1',
          crit: '#C1382E',
          critsoft: '#FBEAE8',
        },
        fontFamily: {
          display: ['"Space Grotesk"', 'sans-serif'],
          body: ['"IBM Plex Sans"', 'sans-serif'],
          mono: ['"IBM Plex Mono"', 'monospace'],
        },
      }
    }
  }
</script>
</head>
<body class="bg-base text-ink font-body">

<div class="flex h-screen overflow-hidden">

  <!-- SIDEBAR NAVIGATION FIXED -->
  <?php echo $__env->make('partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <!-- MAIN CONTENT AREA WITH STABLE SCROLLBAR TO PREVENT LAYOUT SHIFT -->
  <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-scroll">

    <!-- TOPBAR HEADER STICKY -->
    <?php echo $__env->make('partials.topbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- FLASH ALERTS -->
    <?php echo $__env->make('partials.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- MAIN PAGE CONTENT -->
    <main class="flex-1 p-7">
      <?php echo $__env->yieldContent('content'); ?>
    </main>

  </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/layouts/app.blade.php ENDPATH**/ ?>
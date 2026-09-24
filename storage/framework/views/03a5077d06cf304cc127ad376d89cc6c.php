<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Aplikasi Ticketing</title>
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
<body class="bg-base text-ink font-body min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

  <!-- BACKGROUND DECORATION BLURS -->
  <div class="absolute -top-24 -left-24 w-96 h-96 bg-brand/10 rounded-full blur-3xl pointer-events-none"></div>
  <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-navy/15 rounded-full blur-3xl pointer-events-none"></div>

  <!-- LOGIN CARD CONTAINER -->
  <div class="w-full max-w-md bg-surface border border-line rounded-2xl shadow-xl overflow-hidden z-10">

      <!-- HEADER LOGO & TITLE -->
      <div class="p-8 pb-6 border-b border-line bg-gradient-to-b from-navy to-navy2 text-white">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-9 h-9 rounded-xl bg-brand flex items-center justify-center font-display font-bold text-base text-white shadow-md">T</div>
          <span class="font-display font-semibold tracking-tight text-[17px]">Aplikasi Ticketing</span>
        </div>
        <h1 class="font-display font-bold text-[22px] tracking-tight">Selamat Datang Admin</h1>
        <p class="text-[13px] text-white/70 mt-1">Masuk dengan akun admin/supervisi untuk mengelola tiket dan data master.</p>
      </div>

      <!-- FORM SECTION -->
      <div class="p-8 space-y-5" x-data="{ showPassword: false }">

        <!-- ALERT ERROR BANNER -->
        <?php if(session('error')): ?>
        <div class="p-3.5 bg-critsoft text-crit border border-crit/30 rounded-xl text-[12.5px] flex items-start gap-2.5 shadow-sm">
          <svg class="shrink-0 mt-0.5" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          <span><?php echo e(session('error')); ?></span>
        </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
        <div class="p-3.5 bg-successsoft text-success border border-success/30 rounded-xl text-[12.5px] flex items-start gap-2.5 shadow-sm">
          <svg class="shrink-0 mt-0.5" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          <span><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
        <div class="p-3.5 bg-critsoft text-crit border border-crit/30 rounded-xl text-[12.5px] space-y-1 shadow-sm">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <p class="flex items-center gap-1.5">• <?php echo e($err); ?></p>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form action="<?php echo e(route('login.post')); ?>" method="POST" class="space-y-4 text-[13px]">
          <?php echo csrf_field(); ?>

          <!-- EMAIL INPUT -->
          <div>
            <label class="block text-inksub font-medium mb-1">Email <span class="text-crit">*</span></label>
            <div class="relative">
              <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="nama@company.com"
                class="w-full pl-10 pr-3 py-2.5 border border-line rounded-lg bg-base focus:bg-surface focus:ring-2 focus:ring-brand/30 outline-none text-ink font-medium">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
          </div>

          <!-- PASSWORD INPUT -->
          <div>
            <label class="block text-inksub font-medium mb-1">Password <span class="text-crit">*</span></label>
            <div class="relative">
              <input :type="showPassword ? 'text' : 'password'" name="password" required placeholder="••••••••"
                class="w-full pl-10 pr-10 py-2.5 border border-line rounded-lg bg-base focus:bg-surface focus:ring-2 focus:ring-brand/30 outline-none text-ink font-medium">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-inksub hover:text-ink">
                <svg x-show="!showPassword" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg x-show="showPassword" x-cloak width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
          </div>

          <!-- REMEMBER ME -->
          <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 text-inksub cursor-pointer">
              <input type="checkbox" name="remember" class="w-4 h-4 rounded border-line text-brand focus:ring-brand/30">
              <span>Ingat Saya</span>
            </label>
          </div>

          <!-- SUBMIT BUTTON -->
          <button type="submit" class="w-full py-2.5 bg-brand text-white font-display font-semibold rounded-lg hover:bg-brand/90 transition shadow-md flex items-center justify-center gap-2 text-[14px] mt-2">
            <span>Masuk Ke Sistem</span>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
        </form>

        <div class="pt-3 border-t border-line text-center">
          <a href="<?php echo e(route('public.ticket.index')); ?>" class="inline-flex items-center gap-1.5 text-brand hover:underline font-medium text-[12.5px]">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Kembali ke Halaman Beranda Pelapor</span>
          </a>
        </div>

      </div>

      <!-- FOOTER COPYRIGHT -->
      <div class="px-8 py-3.5 bg-base border-t border-line text-center text-[11.5px] text-inksub">
        &copy; <?php echo e(date('Y')); ?> Aplikasi Ticketing System — Management
      </div>

    </div>

</body>
</html>
<?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/auth/login.blade.php ENDPATH**/ ?>
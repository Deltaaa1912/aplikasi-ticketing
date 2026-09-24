<!-- TOPBAR STICKY -->
<header class="h-16 shrink-0 bg-surface border-b border-line flex items-center justify-between px-7 sticky top-0 z-10">
  <form action="<?php echo e(route('tickets.index')); ?>" method="GET" class="relative w-80">
    <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nomor tiket..." class="w-full pl-9 pr-3 py-2 text-[13px] bg-base rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30">
  </form>
  <div class="flex items-center gap-4">
    <?php if(auth()->check() && auth()->user()->role === 'pic'): ?>
    <!-- STATUS TOGGLE DROPDOWN KHUSUS PETUGAS PIC -->
    <div x-data="{
        online: <?php echo e(auth()->user()->is_online ? 'true' : 'false'); ?>,
        open: false,
        async toggle(val) {
            this.online = val;
            this.open = false;
            try {
                const res = await fetch('<?php echo e(route('profile.toggle-online')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ is_online: val })
                });
                const data = await res.json();
                if(data.success) {
                    window.dispatchEvent(new CustomEvent('pic-online-status-changed', { detail: { is_online: val } }));
                }
            } catch(e) { console.error(e); }
        }
    }" class="relative">
      <button @click="open = !open" type="button" class="flex items-center gap-2 text-[12.5px] bg-surface border border-line rounded-lg px-3 py-1.5 hover:border-brand/40 transition shadow-sm">
        <span class="w-2.5 h-2.5 rounded-full" :class="online ? 'bg-success animate-pulse' : 'bg-inksub'"></span>
        <span class="font-medium text-ink" x-text="online ? 'Online' : 'Offline'"></span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-inksub"><path d="m6 9 6 6 6-6"/></svg>
      </button>

      <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-1.5 w-56 bg-surface border border-line rounded-xl shadow-lg text-[12.5px] py-1.5 z-30">
        <button @click="toggle(true)" type="button" class="w-full text-left px-3.5 py-2 hover:bg-base flex items-center gap-2.5 transition" :class="online ? 'text-success font-semibold bg-successsoft/40' : 'text-ink'">
          <span class="w-2.5 h-2.5 rounded-full bg-success"></span>
          <span>Online</span>
        </button>
        <button @click="toggle(false)" type="button" class="w-full text-left px-3.5 py-2 hover:bg-base flex items-center gap-2.5 transition" :class="!online ? 'text-crit font-semibold bg-critsoft/40' : 'text-ink'">
          <span class="w-2.5 h-2.5 rounded-full bg-inksub"></span>
          <span>Offline</span>
        </button>
      </div>
    </div>
    <?php endif; ?>

    <div class="w-px h-6 bg-line"></div>
    <span class="text-[13px] text-inksub font-medium"><?php echo e(\Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY')); ?></span>
  </div>
</header>
<?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/partials/topbar.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Perlu Direview — Knowledge Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{
    openRejectModal: false,
    rejectArticleId: '',
    rejectArticleTitle: '',
    rejectNote: '',
    openReject(id, title) {
        this.rejectArticleId = id;
        this.rejectArticleTitle = title;
        this.rejectNote = '';
        this.openRejectModal = true;
    }
}">

  <!-- HEADER TITLE & BREADCRUMB -->
  <div class="flex items-center justify-between">
    <div>
      <div class="flex items-center gap-2 text-[12.5px] text-inksub mb-1">
        <a href="<?php echo e(route('knowledge.index')); ?>" class="hover:text-brand font-medium">Knowledge Base</a>
        <span>/</span>
        <span>Perlu Direview</span>
      </div>
      <h1 class="font-display text-[22px] font-semibold text-ink">Antrean Verifikasi Artikel KB</h1>
      <p class="text-[13px] text-inksub mt-0.5">Peninjauan dan persetujuan artikel solusi teknis dari PIC sebelum dipublikasikan ke tim</p>
    </div>

    <a href="<?php echo e(route('knowledge.index')); ?>" class="flex items-center gap-2 text-[13px] font-medium bg-surface border border-line rounded-xl px-4 py-2.5 hover:border-brand/40 transition shadow-sm text-ink">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
      <span>Kembali ke Knowledge Base</span>
    </a>
  </div>

  <!-- PENDING ARTICLES LIST -->
  <div class="space-y-4">
    <?php $__empty_1 = true; $__currentLoopData = $pendingArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="bg-surface border border-line rounded-2xl p-6 shadow-sm hover:border-brand/40 transition space-y-4">
      
      <!-- TOP ROW: PIC AUTHOR INFO & SUBMISSION DATE -->
      <div class="flex items-center justify-between border-b border-line/60 pb-3">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-full bg-brand/15 text-brand flex items-center justify-center font-semibold text-[13px]">
            <?php echo e(strtoupper(substr($article->user->nama ?? 'P', 0, 2))); ?>

          </div>
          <div>
            <div class="font-medium text-[13.5px] text-ink"><?php echo e($article->user->nama ?? 'PIC Teknisi'); ?></div>
            <div class="text-[11.5px] text-inksub font-mono"><?php echo e($article->user->email ?? ''); ?></div>
          </div>
        </div>

        <div class="text-right">
          <span class="px-2.5 py-1 bg-warnsoft text-warn font-semibold text-[11.5px] rounded-full uppercase block w-fit ml-auto mb-1">
            Menunggu Verifikasi
          </span>
          <span class="text-[11.5px] text-inksub font-mono block">
            Dikirim <?php echo e($article->updated_at ? $article->updated_at->diffForHumans() : ($article->created_at ? $article->created_at->diffForHumans() : '-')); ?>

          </span>
        </div>
      </div>

      <!-- MAIN ARTICLE CONTENT -->
      <div>
        <h3 class="font-display font-semibold text-[16px] text-ink mb-2"><?php echo e($article->title); ?></h3>
        
        <?php if($article->summary): ?>
          <div class="p-3 bg-base/60 rounded-xl text-[13px] text-inksub italic mb-3 border border-line/60">
            "<?php echo e($article->summary); ?>"
          </div>
        <?php endif; ?>

        <div class="text-[13.5px] text-ink leading-relaxed whitespace-pre-line bg-base/30 p-4 rounded-xl border border-line/40 max-h-48 overflow-y-auto mb-4">
          <?php echo e($article->content); ?>

        </div>

        <!-- TAGS & APP/CATEGORY -->
        <div class="flex items-center gap-2 flex-wrap text-[12px]">
          <?php if($article->app): ?>
            <span class="px-2.5 py-1 bg-base text-inksub font-medium rounded-lg border border-line/60">
              App: <?php echo e($article->app->nama); ?>

            </span>
          <?php endif; ?>
          <?php if($article->category): ?>
            <span class="px-2.5 py-1 bg-brandsoft text-brand font-medium rounded-lg">
              Kategori: <?php echo e($article->category->nama); ?>

            </span>
          <?php endif; ?>
          <?php $__currentLoopData = $article->tags_array; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="px-2.5 py-1 bg-base text-inksub rounded-lg font-medium">#<?php echo e($t); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <!-- ACTION BUTTONS: APPROVE / REJECT -->
      <div class="pt-4 border-t border-line/60 flex items-center justify-between">
        <span class="text-[12px] text-inksub italic">
          Supervisi/Admin perlu memverifikasi keakuratan solusi teknis sebelum diterbitkan.
        </span>

        <div class="flex items-center gap-3">
          <button type="button" @click="openReject('<?php echo e($article->id); ?>', '<?php echo e(addslashes($article->title)); ?>')" class="px-4 py-2 text-[13px] font-medium border border-critsoft text-crit rounded-xl hover:bg-critsoft/50 transition">
            Tolak / Minta Perbaikan
          </button>

          <form action="<?php echo e(route('knowledge.approve', $article->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="px-5 py-2 text-[13px] font-medium bg-success text-white rounded-xl hover:bg-success/90 transition shadow-sm flex items-center gap-2">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
              <span>Setujui & Publikasikan</span>
            </button>
          </form>
        </div>
      </div>

    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="bg-surface border border-line rounded-2xl p-12 text-center text-inksub">
      <svg class="mx-auto text-success/60 mb-3" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      <div class="font-display font-semibold text-[16px] text-ink">Tidak ada artikel dalam antrean review</div>
      <p class="text-[13px] mt-1 text-inksub">Semua draf dari PIC telah selesai diverifikasi atau diterbitkan.</p>
    </div>
    <?php endif; ?>
  </div>

  <!-- MODAL: REJECT NOTE -->
  <div x-show="openRejectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-navy/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div @click.outside="openRejectModal = false" class="bg-surface border border-line rounded-2xl max-w-lg w-full shadow-2xl overflow-hidden p-6 space-y-4">
      <h3 class="font-display font-semibold text-[16px] text-ink">Tolak / Catatan Perbaikan Artikel</h3>
      <p class="text-[12.5px] text-inksub">Berikan penjelasan kepada PIC alasan penolakan atau poin perbaikan yang diperlukan.</p>

      <form :action="'/knowledge/' + rejectArticleId + '/reject'" method="POST" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div>
          <label class="block text-[12.5px] font-medium text-ink mb-1">Catatan Perbaikan <span class="text-crit">*</span></label>
          <textarea name="rejection_note" x-model="rejectNote" rows="4" required placeholder="Jelaskan bagian solusi yang kurang tepat atau perlu dilengkapi oleh PIC..." class="w-full text-[13px] bg-base rounded-xl border border-line p-3 focus:outline-none focus:ring-2 focus:ring-brand/30"></textarea>
        </div>

        <div class="flex items-center justify-between pt-2">
          <button type="button" @click="openRejectModal = false" class="px-4 py-2 text-[13px] border border-line rounded-xl text-inksub hover:bg-base transition">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 text-[13px] font-medium bg-crit text-white rounded-xl hover:bg-crit/90 transition shadow-sm">
            Kirim Penolakan
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/knowledge/review.blade.php ENDPATH**/ ?>
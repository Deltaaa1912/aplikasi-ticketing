<!-- ALERT NOTIFICATIONS -->
<?php if(session('success')): ?>
<div class="mx-7 mt-4 p-3.5 bg-successsoft text-success border border-success/30 rounded-xl text-sm flex justify-between items-center shadow-sm" x-data="{ show: true }" x-show="show">
    <div class="flex items-center gap-2">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span><?php echo e(session('success')); ?></span>
    </div>
    <button @click="show = false" class="text-success hover:text-success/80 font-bold ml-3">✕</button>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div class="mx-7 mt-4 p-3.5 bg-critsoft text-crit border border-crit/30 rounded-xl text-sm flex justify-between items-center shadow-sm" x-data="{ show: true }" x-show="show">
    <div class="flex items-center gap-2">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span class="font-medium"><?php echo e(session('error')); ?></span>
    </div>
    <button @click="show = false" class="text-crit hover:text-crit/80 font-bold ml-3">✕</button>
</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="mx-7 mt-4 p-3.5 bg-critsoft text-crit border border-crit/30 rounded-xl text-sm flex justify-between items-center shadow-sm" x-data="{ show: true }" x-show="show">
    <div class="flex items-center gap-2">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <button @click="show = false" class="text-crit hover:text-crit/80 font-bold ml-3">✕</button>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/partials/alerts.blade.php ENDPATH**/ ?>
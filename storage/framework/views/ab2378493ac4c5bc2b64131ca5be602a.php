<?php $__env->startSection('title', 'Manajemen Tiket — Aplikasi Ticketing'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-5" x-data="ticketManagement">

  <!-- FLOATING CUSTOM TOAST NOTIFICATION -->
  <div x-show="toast.show" 
       x-transition:enter="transition ease-out duration-300 transform"
       x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
       x-transition:enter-end="opacity-100 translate-y-0 scale-100"
       x-transition:leave="transition ease-in duration-200 transform"
       x-transition:leave-start="opacity-100 translate-y-0 scale-100"
       x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
       x-cloak
       class="fixed top-6 right-6 z-50 max-w-md w-full px-4 py-3.5 rounded-2xl shadow-2xl border flex items-center justify-between gap-3 backdrop-blur-md transition-all"
       :class="{
         'bg-surface/95 border-emerald-500/30 text-emerald-950 shadow-emerald-500/10': toast.type === 'success',
         'bg-surface/95 border-rose-500/30 text-rose-950 shadow-rose-500/10': toast.type === 'error',
         'bg-surface/95 border-amber-500/30 text-amber-950 shadow-amber-500/10': toast.type === 'warning',
         'bg-surface/95 border-brand/30 text-ink shadow-brand/10': toast.type === 'info'
       }">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 font-bold text-base shadow-sm"
           :class="{
             'bg-emerald-100 text-emerald-600': toast.type === 'success',
             'bg-rose-100 text-rose-600': toast.type === 'error',
             'bg-amber-100 text-amber-600': toast.type === 'warning',
             'bg-brandsoft text-brand': toast.type === 'info'
           }">
        <template x-if="toast.type === 'success'"><span>✓</span></template>
        <template x-if="toast.type === 'error'"><span>✕</span></template>
        <template x-if="toast.type === 'warning'"><span>⚠</span></template>
        <template x-if="toast.type === 'info'"><span>ℹ</span></template>
      </div>
      <div class="text-[13px] font-semibold leading-snug" x-text="toast.message"></div>
    </div>
    <button type="button" @click="toast.show = false" class="text-inksub hover:text-ink text-xs font-bold p-1 rounded-lg hover:bg-black/5 transition shrink-0">✕</button>
  </div>

  <!-- TITLE & BUAT TIKET BUTTON -->
  <div class="flex flex-wrap items-center justify-between gap-4 pb-2">
    <div>
      <h1 class="font-display text-[22px] font-semibold text-ink flex items-center gap-2">
        <span>Manajemen Tiket</span>
        <template x-if="viewMode === 'zammad' && selectedTicket">
          <span class="text-xs px-3 py-1 bg-amber-500 text-white rounded-full font-mono font-bold shadow-sm">Workspace</span>
        </template>
      </h1>
      <p class="text-[13px] text-inksub mt-0.5" x-show="viewMode === 'table'"><?php echo e($tickets->total()); ?> tiket ditemukan</p>
      <p class="text-[13px] text-inksub mt-0.5" x-show="viewMode === 'zammad' && selectedTicket" x-text="`Menampilkan Workspace Tiket #${selectedTicket.ticket_number}`"></p>
    </div>

    <div class="flex items-center gap-3">
      <?php if(auth()->user()?->role !== 'supervisi'): ?>
      <!-- MODE SWITCHER TOGGLE BUTTONS -->
      <div class="bg-base border border-line p-1 rounded-xl flex items-center gap-1 text-[12.5px] font-medium shadow-inner">
        <button type="button" @click="viewMode = 'table'" class="px-3.5 py-1.5 rounded-lg transition flex items-center gap-1.5" :class="viewMode === 'table' ? 'bg-surface text-ink font-bold shadow-sm' : 'text-inksub hover:text-ink'">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
          <span>Tabel Tiket</span>
        </button>
        <button type="button" @click="if (selectedTicket) { viewMode = 'zammad'; } else { showToast('Silakan pilih salah satu tiket dari tabel terlebih dahulu!', 'warning'); }" class="px-3.5 py-1.5 rounded-lg transition flex items-center gap-1.5" :class="viewMode === 'zammad' ? 'bg-brand text-white font-bold shadow-sm' : 'text-inksub hover:text-ink'">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Workspace</span>
        </button>
      </div>
      <?php endif; ?>

      <?php if(auth()->user()?->role === 'admin'): ?>
      <button @click="activeModal = 'create'" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-xl hover:bg-brand/90 transition shadow-sm">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        Buat Tiket
      </button>
      <?php endif; ?>
    </div>
  </div>

  <!-- TABLE VIEW CONTAINER -->
  <div x-show="viewMode === 'table'" class="space-y-4">
    
    <?php if(auth()->user()?->role === 'supervisi'): ?>
    <!-- QUICK FILTER SUPERVISI: TIKET RESOLVED PERLU DIREVIEW -->
    <div class="flex items-center justify-between bg-amber-500/10 border border-amber-500/30 rounded-xl p-3.5 shadow-sm">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-base shadow-sm shrink-0">
          ✓
        </div>
        <div>
          <div class="font-display font-bold text-[13.5px] text-ink flex items-center gap-2">
            <span>Tiket Perlu Direview Supervisi</span>
            <span class="px-2 py-0.5 text-[11px] bg-amber-500 text-white font-mono font-bold rounded-full"><?php echo e($resolvedCount); ?> Tiket</span>
          </div>
          <div class="text-[12px] text-inksub">Tiket berstatus <strong>Resolved</strong> yang diselesaikan oleh PIC dan membutuhkan verifikasi penutupan/buka kembali oleh Supervisi.</div>
        </div>
      </div>
      <a href="<?php echo e(route('tickets.index', ['status' => 'Resolved'])); ?>" 
         class="px-4 py-2 text-[12.5px] font-bold rounded-xl transition shadow-sm flex items-center gap-2 shrink-0 <?php echo e(strtolower(request('status')) === 'resolved' ? 'bg-amber-600 text-white shadow-amber-600/20' : 'bg-amber-500 text-white hover:bg-amber-600'); ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span><?php echo e(strtolower(request('status')) === 'resolved' ? 'Menampilkan Tiket Perlu Direview' : 'Filter Tiket Perlu Direview'); ?></span>
      </a>
    </div>
    <?php endif; ?>

    <!-- FILTER & SEARCH BAR -->
    <form action="<?php echo e(route('tickets.index')); ?>" method="GET" class="bg-surface border border-line rounded-xl p-4 flex flex-wrap items-center gap-3 shadow-sm">
      
      <!-- SEARCH INPUT SERBAGUNA -->
      <div class="relative w-72">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari No. Tiket, Apps, PIC, Pelapor..." class="w-full pl-9 pr-3 py-2 text-[13px] bg-base rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30">
      </div>

      <!-- STATUS FILTER -->
      <select name="status" onchange="this.form.submit()" class="text-[13px] border border-line rounded-lg px-3 py-2 bg-surface hover:border-inksub/40 min-w-[140px] text-ink">
        <option value="Semua status" <?php echo e(request('status') == 'Semua status' ? 'selected' : ''); ?>>Semua status</option>
        <option value="Open" <?php echo e(request('status') == 'Open' ? 'selected' : ''); ?>>Open</option>
        <option value="Pending" <?php echo e(request('status') == 'Pending' ? 'selected' : ''); ?>>Pending</option>
        <option value="Resolved" <?php echo e(request('status') == 'Resolved' ? 'selected' : ''); ?>>Resolved</option>
        <option value="Unresolved" <?php echo e(request('status') == 'Unresolved' ? 'selected' : ''); ?>>Unresolved</option>
        <option value="Escalated" <?php echo e(request('status') == 'Escalated' ? 'selected' : ''); ?>>Escalated</option>
        <option value="Closed" <?php echo e(request('status') == 'Closed' ? 'selected' : ''); ?>>Closed</option>
        <option value="Reopen" <?php echo e(request('status') == 'Reopen' ? 'selected' : ''); ?>>Reopen</option>
      </select>

      <!-- PRIORITY FILTER -->
      <select name="priority" onchange="this.form.submit()" class="text-[13px] border border-line rounded-lg px-3 py-2 bg-surface hover:border-inksub/40 min-w-[150px] text-ink">
        <option value="Semua prioritas" <?php echo e(request('priority') == 'Semua prioritas' ? 'selected' : ''); ?>>Semua prioritas</option>
        <option value="Urgent" <?php echo e(request('priority') == 'Urgent' ? 'selected' : ''); ?>>Urgent</option>
        <option value="High" <?php echo e(request('priority') == 'High' ? 'selected' : ''); ?>>High</option>
        <option value="Medium" <?php echo e(request('priority') == 'Medium' ? 'selected' : ''); ?>>Medium</option>
        <option value="Low" <?php echo e(request('priority') == 'Low' ? 'selected' : ''); ?>>Low</option>
      </select>

      <!-- APP FILTER -->
      <select name="app_id" onchange="this.form.submit()" class="text-[13px] border border-line rounded-lg px-3 py-2 bg-surface hover:border-inksub/40 min-w-[140px] text-ink">
        <option value="">Semua apps</option>
        <?php $__currentLoopData = $apps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($app->id); ?>" <?php echo e(request('app_id') == $app->id ? 'selected' : ''); ?>><?php echo e($app->nama); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>

      <button type="submit" class="bg-navy text-white text-[13px] px-3.5 py-2 rounded-lg hover:bg-navy2 transition">Cari</button>

      <?php if(request()->hasAny(['status', 'priority', 'app_id', 'search', 'sort'])): ?>
      <a href="<?php echo e(route('tickets.index')); ?>" class="text-[12.5px] text-brand font-medium hover:underline px-1">Reset Filter</a>
      <?php endif; ?>

      <div class="ml-auto flex items-center gap-2 text-[13px]">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-inksub"><path d="M3 6h18M6 12h12M9 18h6"/></svg>
        <select name="sort" onchange="this.form.submit()" class="text-[13px] border border-line rounded-lg px-3 py-2 bg-surface hover:border-inksub/40 text-ink font-medium cursor-pointer">
          <option value="latest" <?php echo e(request('sort', 'latest') == 'latest' ? 'selected' : ''); ?>>Urutkan: Terbaru</option>
          <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Urutkan: Terlama</option>
          <option value="priority_desc" <?php echo e(request('sort') == 'priority_desc' ? 'selected' : ''); ?>>Urutkan: Prioritas Tertinggi</option>
        </select>
      </div>
    </form>

    <!-- TABLE -->
    <div class="bg-surface border border-line rounded-xl overflow-x-auto shadow-sm">
      <table class="w-full text-[13px] text-left">
        <thead class="bg-base border-b border-line">
          <tr class="text-inksub text-[11.5px] uppercase tracking-wide whitespace-nowrap">
            <th class="px-4 py-3 font-medium">No. Tiket</th>
            <th class="px-4 py-3 font-medium min-w-[150px] max-w-[240px]">Deskripsi</th>
            <th class="px-4 py-3 font-medium">Apps</th>
            <th class="px-4 py-3 font-medium">Prioritas</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-4 py-3 font-medium">PIC</th>
            <th class="px-4 py-3 font-medium">SLA</th>
            <th class="px-4 py-3 font-medium">Dibuat</th>
            <th class="px-4 py-3 font-medium text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">

          <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="hover:bg-base/60 transition cursor-pointer" @click="<?php echo e(auth()->user()?->role === 'supervisi' ? 'openStatusModal('.json_encode($ticket).')' : "openWorkspaceByNumber('{$ticket->ticket_number}')"); ?>">
            <td class="px-4 py-3.5 font-mono text-[12px] font-semibold text-brand whitespace-nowrap"><?php echo e($ticket->ticket_number); ?></td>
            <td class="px-4 py-3.5 max-w-[220px] truncate" title="<?php echo e($ticket->description); ?>"><?php echo e($ticket->description); ?></td>
            <td class="px-4 py-3.5 text-inksub whitespace-nowrap"><?php echo e($ticket->app->nama ?? '-'); ?></td>
            <td class="px-4 py-3.5 whitespace-nowrap">
              <?php
                $priClass = match(strtolower($ticket->priority)) {
                  'urgent' => 'bg-critsoft text-crit',
                  'high' => 'bg-warnsoft text-warn',
                  'medium' => 'bg-brandsoft text-brand',
                  default => 'bg-successsoft text-success',
                };
              ?>
              <span class="px-2.5 py-0.5 text-[11.5px] font-medium rounded-full capitalize whitespace-nowrap <?php echo e($priClass); ?>"><?php echo e($ticket->priority); ?></span>
            </td>
            <td class="px-4 py-3.5 whitespace-nowrap">
              <?php
                $statusClass = match(strtolower($ticket->status)) {
                  'open' => 'bg-brandsoft text-brand',
                  'pending' => 'bg-warnsoft text-warn',
                  'resolved' => 'bg-successsoft text-success',
                  'unresolved' => 'bg-rose-100 text-rose-700 border border-rose-200',
                  'escalated' => 'bg-critsoft text-crit',
                  'closed' => 'bg-base text-inksub border border-line',
                  default => 'bg-navy/10 text-navy',
                };
              ?>
              <span class="px-2.5 py-0.5 text-[11.5px] font-medium rounded-full capitalize whitespace-nowrap <?php echo e($statusClass); ?>"><?php echo e($ticket->status); ?></span>
            </td>
            <td class="px-4 py-3.5 text-inksub font-medium whitespace-nowrap"><?php echo e($ticket->pic->user->nama ?? '-'); ?></td>
            <td class="px-4 py-3.5 font-mono text-[12px] whitespace-nowrap">
              <?php
                $start = $ticket->waktu_awal ?? $ticket->created_at;
                $slaMins = $ticket->slaPolicy?->response_time_minutes 
                    ?? $ticket->category?->target_sla_minutes 
                    ?? match(strtolower($ticket->priority)) {
                        'urgent' => 60,
                        'high' => 240,
                        'medium' => 480,
                        'low' => 1440,
                        default => 480,
                    };
                $deadline = $start ? $start->copy()->addMinutes($slaMins) : null;
                $isFinished = in_array($ticket->status, ['resolved', 'closed']);
                $end = $ticket->waktu_selesai;
              ?>
              <?php if($isFinished): ?>
                <?php if($end && $deadline && $end->lte($deadline)): ?>
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium whitespace-nowrap bg-successsoft text-success">✓ Terpenuhi</span>
                <?php else: ?>
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium whitespace-nowrap bg-critsoft text-crit">⚠ Melewati SLA</span>
                <?php endif; ?>
              <?php else: ?>
                <?php if($deadline && now()->gt($deadline)): ?>
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium whitespace-nowrap bg-critsoft text-crit">⚠ Overdue</span>
                <?php else: ?>
                  <span class="text-brand font-mono text-[11.5px] font-medium whitespace-nowrap" title="Deadline Target SLA"><?php echo e($deadline ? $deadline->format('d M, H:i') : '-'); ?></span>
                <?php endif; ?>
              <?php endif; ?>
            </td>
            <td class="px-4 py-3.5 text-inksub text-[12px] whitespace-nowrap"><?php echo e($ticket->created_at->format('d M Y, H:i')); ?></td>
            <td class="px-4 py-3.5 text-center whitespace-nowrap" @click.stop>
              <div class="inline-flex items-center justify-center gap-1.5">
                <?php if(auth()->user()?->role === 'supervisi'): ?>
                  <?php if(strtolower($ticket->status) === 'resolved'): ?>
                    <button @click="openStatusModal(<?php echo e(json_encode($ticket)); ?>)" class="px-3 py-1.5 text-[12px] bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg transition shadow-sm flex items-center gap-1.5">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                      <span>Perlu Direview</span>
                    </button>
                    <button @click="openDetail(<?php echo e(json_encode($ticket)); ?>)" class="px-2.5 py-1.5 text-[12px] bg-base text-ink font-medium border border-line rounded-lg hover:bg-line transition">
                      Detail
                    </button>
                  <?php else: ?>
                    <button @click="openDetail(<?php echo e(json_encode($ticket)); ?>)" class="px-3.5 py-1.5 text-[12px] bg-brand text-white font-semibold rounded-lg hover:bg-brand/90 transition shadow-sm flex items-center gap-1">
                      Detail
                    </button>
                  <?php endif; ?>
                <?php else: ?>
                  <div class="flex items-center gap-1.5">
                    <?php if(auth()->user()?->role === 'pic' && strtolower($ticket->status) === 'open' && $ticket->pic && (string)$ticket->pic->user_id === (string)auth()->id()): ?>
                      <button @click="acceptTask('<?php echo e($ticket->id); ?>')" class="px-3 py-1.5 text-[12px] bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg transition shadow-sm flex items-center gap-1">
                        ✓ Terima Task
                      </button>
                    <?php endif; ?>
                    <button @click="openWorkspaceByNumber('<?php echo e($ticket->ticket_number); ?>')" class="px-3.5 py-1.5 text-[12px] bg-brand text-white font-semibold rounded-lg hover:bg-brand/90 transition shadow-sm flex items-center gap-1">
                      <svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h357l-80 80H200v560h560v-278l80-80v358q0 33-23.5 56.5T760-120H200Zm280-360ZM360-360v-170l367-367q12-12 27-18t30-6q16 0 30.5 6t26.5 18l56 57q11 12 17 26.5t6 29.5q0 15-5.5 29.5T897-728L530-360H360Zm481-424-56-56 56 56ZM440-440h56l232-232-28-28-29-28-231 231v57Zm260-260-29-28 29 28 28 28-28-28Z"/></svg> Workspace
                    </button>
                  </div>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="9" class="px-5 py-8 text-center text-inksub">Tidak ada tiket ditemukan.</td>
          </tr>
          <?php endif; ?>

        </tbody>
      </table>
      
      <!-- PAGINATION -->
      <div class="px-5 py-3 border-t border-line bg-base/30">
        <?php echo e($tickets->links()); ?>

      </div>
    </div>
  </div>

  <!-- ZAMMAD WORKSPACE VIEW CONTAINER (ENTERPRISE DASHBOARD STYLE) -->
  <div x-show="viewMode === 'zammad' && selectedTicket" x-cloak class="space-y-5">
    
    <!-- TOP WORKSPACE BAR -->
    <div class="bg-surface border border-line rounded-2xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <button type="button" @click="closeZammadWorkspace()" class="px-3.5 py-2 text-[12.5px] bg-base border border-line rounded-xl hover:bg-line transition font-semibold flex items-center gap-1.5 text-ink shadow-sm">
          ← Daftar Tiket
        </button>
        <div class="h-5 w-px bg-line"></div>
        <div>
          <span class="font-mono text-base font-bold text-brand tracking-wider" x-text="selectedTicket?.ticket_number"></span>
        </div>
      </div>

      <div class="flex items-center gap-2.5 flex-wrap">
        <!-- STATUS BADGE -->
        <span class="px-3 py-1 rounded-full text-[11.5px] font-bold uppercase tracking-wider flex items-center gap-1.5"
              :class="{
                'bg-brandsoft text-brand': selectedTicket?.status === 'open',
                'bg-warnsoft text-warn': selectedTicket?.status === 'pending',
                'bg-successsoft text-success': selectedTicket?.status === 'resolved',
                'bg-rose-100 text-rose-700': selectedTicket?.status === 'unresolved',
                'bg-critsoft text-crit': selectedTicket?.status === 'escalated',
                'bg-base text-inksub border border-line': selectedTicket?.status === 'closed',
                'bg-blue-100 text-blue-700': selectedTicket?.status === 'reopen'
              }">
          <span class="w-2 h-2 rounded-full"
                :class="{
                  'bg-brand': selectedTicket?.status === 'open',
                  'bg-warn': selectedTicket?.status === 'pending',
                  'bg-success': selectedTicket?.status === 'resolved',
                  'bg-rose-600': selectedTicket?.status === 'unresolved',
                  'bg-crit': selectedTicket?.status === 'escalated',
                  'bg-inksub': selectedTicket?.status === 'closed',
                  'bg-blue-600': selectedTicket?.status === 'reopen'
                }"></span>
          <span x-text="selectedTicket?.status"></span>
        </span>

        <!-- PRIORITY BADGE -->
        <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase flex items-center gap-1.5"
              :class="{
                'bg-critsoft text-crit border border-crit/30': selectedTicket?.priority === 'urgent',
                'bg-warnsoft text-warn border border-warn/30': selectedTicket?.priority === 'high',
                'bg-brandsoft text-brand border border-brand/30': selectedTicket?.priority === 'medium',
                'bg-successsoft text-success border border-success/30': selectedTicket?.priority === 'low'
              }">
          <span class="w-2 h-2 rounded-full"
                :class="{
                  'bg-crit': selectedTicket?.priority === 'urgent',
                  'bg-warn': selectedTicket?.priority === 'high',
                  'bg-brand': selectedTicket?.priority === 'medium',
                  'bg-success': selectedTicket?.priority === 'low'
                }"></span>
          <span x-text="`Prioritas: ${selectedTicket?.priority}`"></span>
        </span>

        <!-- SLA TARGET BADGE -->
        <span class="px-3 py-1 rounded-full text-[11.5px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 flex items-center gap-1">
          ⏱ <span>Target SLA: <strong x-text="`${selectedTicket?.sla_policy?.resolution_time_minutes || 120} Mins`"></strong></span>
        </span>
      </div>
    </div>

    <!-- BANNER KONFIRMASI ACCEPT TASK KHUSUS PIC -->
    <template x-if="selectedTicket?.status === 'open' && !isPicReadOnly()">
      <div class="p-4 bg-amber-50 border border-amber-300 rounded-2xl flex flex-wrap items-center justify-between gap-4 text-amber-950 shadow-sm">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-lg shrink-0 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-200v-80h80v-280q0-83 50-147.5T420-792v-28q0-25 17.5-42.5T480-880q25 0 42.5 17.5T540-820v28q80 20 130 84.5T720-560v280h80v80H160Zm320-300Zm0 420q-33 0-56.5-23.5T400-160h160q0 33-23.5 56.5T480-80ZM320-280h320v-280q0-66-47-113t-113-47q-66 0-113 47t-47 113v280Z"/></svg>
          </div>
          <div>
            <div class="font-bold text-[14px]">Konfirmasi Penanganan Task</div>
            <div class="text-[12.5px] text-amber-800">Tiket ini di-assign ke Anda via Auto-Routing Chatbot. Silakan konfirmasi untuk mulai menangani dan mengaktifkan SLA.</div>
          </div>
        </div>
        <button type="button" @click="acceptTask()" :disabled="isAcceptingTask" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-[13px] rounded-xl transition shrink-0 flex items-center gap-2">
          <span x-show="!isAcceptingTask">✓ Terima & Tangani Task Ini</span>
          <span x-show="isAcceptingTask">Mengonfirmasi...</span>
        </button>
      </div>
    </template>

    <!-- MAIN WORKSPACE GRID (2 COLS LEFT + 1 COL RIGHT) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      <!-- LEFT & CENTER PANEL (2 COLS) -->
      <div class="lg:col-span-2 space-y-5">
        
        <!-- CARD 1: PELAPOR & ISSUE METADATA -->
        <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm space-y-4">
          
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-line/70">
            <div class="flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-2xl bg-brand text-white flex items-center justify-center font-display font-bold text-lg shadow-md shrink-0">
                <span x-text="selectedTicket?.user?.nama ? selectedTicket.user.nama.charAt(0).toUpperCase() : 'U'"></span>
              </div>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <h3 class="font-bold text-ink text-[15px]" x-text="selectedTicket?.user?.nama || 'Pelapor Utama'"></h3>
                  <span class="px-2 py-0.5 text-[10.5px] font-bold rounded bg-base text-inksub border border-line">Pelapor Utama</span>
                </div>
                <div class="text-[12px] text-inksub mt-0.5" x-text="`${selectedTicket?.user?.email ? (selectedTicket.user.email + ' • ') : ''}${selectedTicket?.gedung || 'Gedung Utama'} (${selectedTicket?.lantai || 'Lantai 1'})`"></div>
              </div>
            </div>

            <div class="sm:text-right border-t sm:border-t-0 sm:border-l sm:border-line sm:pl-4 pt-3 sm:pt-0">
              <div class="text-[10.5px] uppercase tracking-wider text-inksub font-semibold">Aplikasi & Kategori</div>
              <div class="font-bold text-ink text-[13px]" x-text="selectedTicket?.app?.nama || '-'"></div>
              <div class="text-[11.5px] text-inksub mt-0.5" x-text="`Kategori: ${selectedTicket?.category?.nama || '-'}`"></div>
            </div>
          </div>

          <!-- RINCIAN DESKRIPSI PELAPOR -->
          <div class="space-y-2">
            <div class="text-[11.5px] font-bold uppercase tracking-wider text-inksub">Rincian Deskripsi Pelapor</div>
            <div class="p-4 bg-base/60 border border-line rounded-2xl text-[13px] text-ink font-medium leading-relaxed italic relative">
              <span x-text="`&ldquo;${selectedTicket?.description}&rdquo;`"></span>
            </div>
            <div class="flex items-center justify-between text-[11.5px] text-inksub pt-1 px-1">
              <span x-text="`Diajukan pada: ${selectedTicket?.created_at ? new Date(selectedTicket.created_at).toLocaleString('id-ID') : '-'}`"></span>
              <span class="text-emerald-600 font-semibold flex items-center gap-1">✓ Terverifikasi via Active Directory</span>
            </div>
          </div>

        </div>

        <!-- CARD 2: DISKUSI LIVE & CATATAN INTERNAL (ZAMMAD THREAD) -->
        <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm space-y-4">
          
          <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-line">
            <div class="flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-success animate-pulse"></span>
              <h3 class="font-display font-bold text-[15px] text-ink">Diskusi Live & Catatan Internal</h3>
            </div>

            <div class="flex items-center gap-1.5 text-[11.5px]">
              <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 font-mono rounded-lg border border-emerald-200 font-semibold mr-1">Auto-sync (3s)</span>
              
              <!-- FILTER BUTTONS -->
              <div class="bg-base p-1 rounded-xl border border-line flex items-center gap-1 font-medium">
                <button type="button" @click="chatFilter = 'all'" class="px-2.5 py-1 rounded-lg transition" :class="chatFilter === 'all' ? 'bg-surface font-bold text-ink shadow-sm' : 'text-inksub hover:text-ink'">
                  Semua (<span x-text="chatMessages.length + 1"></span>)
                </button>
                <button type="button" @click="chatFilter = 'public'" class="px-2.5 py-1 rounded-lg transition" :class="chatFilter === 'public' ? 'bg-surface font-bold text-ink shadow-sm' : 'text-inksub hover:text-ink'">
                  Publik
                </button>
                <button type="button" @click="chatFilter = 'internal'" class="px-2.5 py-1 rounded-lg transition flex items-center gap-1" :class="chatFilter === 'internal' ? 'bg-amber-100 font-bold text-amber-900 shadow-sm' : 'text-inksub hover:text-ink'">
                  <span>Catatan IT</span>
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                </button>
              </div>
            </div>
          </div>

          <!-- MESSAGES THREAD SCROLLABLE AREA -->
          <template x-if="!isPicReadOnly()">
            <div class="space-y-4">
              
              <div class="chat-scroll-container bg-base/40 border border-line rounded-2xl p-4 space-y-4 max-h-[500px] overflow-y-auto text-[13px]">
                
                <!-- INITIAL TICKET DESCRIPTION MESSAGE -->
                <div x-show="chatFilter === 'all' || chatFilter === 'public'" class="p-4 rounded-2xl bg-surface border border-line text-ink mr-8 shadow-sm space-y-2">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                      <div class="w-7 h-7 rounded-full bg-brand text-white flex items-center justify-center font-bold text-xs shrink-0">
                        <span x-text="selectedTicket?.user?.nama ? selectedTicket.user.nama.charAt(0).toUpperCase() : 'U'"></span>
                      </div>
                      <span class="font-bold text-[13.5px]" x-text="selectedTicket?.user?.nama || 'Pelapor'"></span>
                      <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-base text-inksub border border-line">PELAPOR</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <span class="text-[11px] text-inksub font-mono" x-text="selectedTicket?.created_at ? new Date(selectedTicket.created_at).toLocaleString('id-ID') : ''"></span>
                      <button type="button" x-show="!isPicReadOnly() && selectedTicket?.status !== 'closed'" @click="setReply({ sender_name: selectedTicket?.user?.nama || 'Pelapor', message: selectedTicket?.description })" class="text-[11.5px] text-brand hover:underline font-semibold flex items-center gap-1 transition opacity-90 hover:opacity-100">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                        <span>Balas</span>
                      </button>
                    </div>
                  </div>
                  <div class="text-[13px] whitespace-pre-wrap leading-relaxed text-ink font-medium pt-1" x-text="selectedTicket?.description"></div>
                </div>

                <!-- DYNAMIC CHAT MESSAGES & INTERNAL NOTES -->
                <template x-for="msg in chatMessages" :key="msg.id">
                  <div x-show="chatFilter === 'all' || (chatFilter === 'internal' && msg.is_internal) || (chatFilter === 'public' && !msg.is_internal)">
                    
                    <!-- INTERNAL NOTE (YELLOW CARD ZAMMAD STYLE) -->
                    <template x-if="msg.is_internal">
                      <div class="p-4 rounded-2xl bg-amber-50/90 border border-amber-300 text-amber-950 shadow-sm space-y-2">
                        <div class="flex items-center justify-between border-b border-amber-200/80 pb-2">
                          <div class="flex items-center gap-2">
                            <span class="text-sm"><svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="24px" fill="#c9a700"><path d="M240-80q-33 0-56.5-23.5T160-160v-400q0-33 23.5-56.5T240-640h40v-80q0-83 58.5-141.5T480-920q83 0 141.5 58.5T680-720v80h40q33 0 56.5 23.5T800-560v400q0 33-23.5 56.5T720-80H240Zm0-80h480v-400H240v400Zm296.5-143.5Q560-327 560-360t-23.5-56.5Q513-440 480-440t-56.5 23.5Q400-393 400-360t23.5 56.5Q447-280 480-280t56.5-23.5ZM360-640h240v-80q0-50-35-85t-85-35q-50 0-85 35t-35 85v80ZM240-160v-400 400Z"/></svg></span>
                            <span class="font-bold text-[12px] uppercase tracking-wider text-amber-900">CATATAN INTERNAL (HANYA TIM IT)</span>
                          </div>
                          <span class="text-[11.5px] font-semibold text-amber-900" x-text="`${msg.sender_name} • ${msg.created_at}`"></span>
                        </div>
                        <div class="text-[13px] whitespace-pre-wrap leading-relaxed pt-1 font-mono text-amber-950" x-text="msg.message"></div>
                      </div>
                    </template>

                    <!-- STAFF/PIC MESSAGE (RIGHT ALIGNED SOFT BLUE BUBBLE) -->
                    <template x-if="!msg.is_internal && msg.sender_type === 'staff'">
                      <div class="p-4 rounded-2xl bg-blue-50/90 border border-blue-200/80 text-ink ml-8 shadow-sm space-y-2">
                        <div class="flex items-center justify-between border-b border-blue-200/60 pb-2">
                          <span class="text-[11px] text-inksub font-mono" x-text="msg.created_at"></span>
                          <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-brand text-white">IT STAFF / PIC</span>
                            <span class="font-bold text-[13px] text-ink" x-text="msg.sender_name"></span>
                            <div class="w-6 h-6 rounded-full bg-navy text-white flex items-center justify-center font-bold text-[10px] shrink-0">
                              <span x-text="msg.sender_name ? msg.sender_name.charAt(0).toUpperCase() : 'IT'"></span>
                            </div>
                          </div>
                        </div>

                        <!-- QUOTED REPLY PREVIEW -->
                        <template x-if="msg.reply_to">
                          <div class="p-2.5 bg-black/5 rounded-xl border-l-4 border-brand text-[12px] text-inksub mb-1 space-y-0.5">
                            <div class="font-bold text-ink flex items-center gap-1 text-[11.5px]">
                              <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                              <span x-text="`Membalas ${msg.reply_to.sender_name}`"></span>
                            </div>
                            <div class="italic text-[12px] truncate" x-text="`&ldquo;${msg.reply_to.message}&rdquo;`"></div>
                          </div>
                        </template>

                        <div class="text-[13px] whitespace-pre-wrap leading-relaxed pt-1" x-text="msg.message"></div>
                      </div>
                    </template>

                    <!-- PELAPOR REPLIES (LEFT ALIGNED SURFACE BUBBLE) -->
                    <template x-if="!msg.is_internal && msg.sender_type === 'user'">
                      <div class="p-4 rounded-2xl bg-surface border border-line text-ink mr-8 shadow-sm space-y-2">
                        <div class="flex items-center justify-between border-b border-line pb-2">
                          <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-brand text-white flex items-center justify-center font-bold text-[10px] shrink-0">
                              <span x-text="msg.sender_name ? msg.sender_name.charAt(0).toUpperCase() : 'U'"></span>
                            </div>
                            <span class="font-bold text-[13px]" x-text="msg.sender_name"></span>
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-base text-inksub border border-line">PELAPOR</span>
                          </div>
                          <div class="flex items-center gap-2">
                            <span class="text-[11px] text-inksub font-mono" x-text="msg.created_at"></span>
                            <button type="button" x-show="!isPicReadOnly() && selectedTicket?.status !== 'closed'" @click="setReply(msg)" class="text-[11.5px] text-brand hover:underline font-semibold flex items-center gap-1 transition">
                              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                              <span>Balas</span>
                            </button>
                          </div>
                        </div>

                        <!-- QUOTED REPLY PREVIEW -->
                        <template x-if="msg.reply_to">
                          <div class="p-2.5 bg-black/5 rounded-xl border-l-4 border-brand text-[12px] text-inksub mb-1 space-y-0.5">
                            <div class="font-bold text-ink flex items-center gap-1 text-[11.5px]">
                              <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                              <span x-text="`Membalas ${msg.reply_to.sender_name}`"></span>
                            </div>
                            <div class="italic text-[12px] truncate" x-text="`&ldquo;${msg.reply_to.message}&rdquo;`"></div>
                          </div>
                        </template>

                        <div class="text-[13px] whitespace-pre-wrap leading-relaxed pt-1" x-text="msg.message"></div>
                      </div>
                    </template>

                  </div>
                </template>

                <!-- SCROLL ANCHOR -->
                <div id="chat-bottom-anchor"></div>
              </div>

              <!-- CHAT COMPOSER WITH ENTERPRISE BUTTONS -->
              <template x-if="selectedTicket?.status !== 'closed'">
                <form @submit.prevent="sendMessage()" class="bg-surface border border-line rounded-2xl p-4 shadow-sm space-y-3">
                  
                  <!-- MODE SWITCH TABS & QUICK TEMPLATES BAR -->
                  <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-line">
                    
                    <div class="flex items-center gap-2">
                      <button type="button" @click="setChatTab('public')" class="px-3 py-1.5 rounded-xl text-[12px] font-bold transition flex items-center gap-1.5" :class="chatTab === 'public' ? 'bg-brand text-white shadow-sm' : 'bg-base text-inksub hover:text-ink border border-line'">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <span>Kirim Pesan ke Pelapor</span>
                      </button>

                      <button type="button" @click="setChatTab('internal')" class="px-3 py-1.5 rounded-xl text-[12px] font-bold transition flex items-center gap-1.5" :class="chatTab === 'internal' ? 'bg-amber-400 text-amber-950 shadow-sm' : 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100'">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Tambah Catatan Internal</span>
                      </button>
                    </div>

                    <!-- QUICK TEMPLATES -->
                    <div class="flex items-center gap-1.5 text-[11.5px]">
                      <span class="text-inksub font-semibold">Template Cepat:</span>
                      <button type="button" @click="insertQuickTemplate('screenshot')" class="px-2.5 py-1 bg-base hover:bg-line rounded-lg border border-line text-ink font-medium transition">
                        + Minta Screenshot
                      </button>
                      <button type="button" @click="insertQuickTemplate('clear_cache')" class="px-2.5 py-1 bg-base hover:bg-line rounded-lg border border-line text-ink font-medium transition">
                        + Solusi Clear Cache
                      </button>
                    </div>

                  </div>

                  <!-- FLOATING REPLY PREVIEW BAR -->
                  <div x-show="replyingToMessage" x-cloak class="flex items-center justify-between p-2.5 bg-brandsoft border border-brand/30 rounded-xl text-[12.5px] text-ink shadow-sm">
                    <div class="flex items-center gap-2 truncate">
                      <svg class="text-brand shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                      <div class="truncate">
                        <span class="font-bold text-brand" x-text="`Membalas ${replyingToMessage?.sender_name}:`"></span>
                        <span class="text-inksub italic ml-1" x-text="`&ldquo;${replyingToMessage?.message}&rdquo;`"></span>
                      </div>
                    </div>
                    <button type="button" @click="cancelReply()" class="text-inksub hover:text-crit text-xs font-bold px-2 py-0.5 rounded-lg hover:bg-surface transition">✕ Batal Balas</button>
                  </div>

                  <!-- TEXTAREA INPUT WITH RICH TOOLBAR -->
                  <div class="space-y-2">
                    <textarea x-model="newMessage" 
                              rows="3" 
                              @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); sendMessage(); }"
                              :placeholder="chatTab === 'internal' ? 'Tuliskan catatan internal rahasia untuk tim IT...' : 'Tulis tanggapan atau instruksi solusi untuk pelapor...'" 
                              class="w-full px-4 py-3 border rounded-xl text-[13px] focus:ring-2 outline-none font-medium transition"
                              :class="chatTab === 'internal' ? 'bg-amber-50/60 border-amber-300 focus:ring-amber-400 text-amber-950 placeholder-amber-700/60' : 'bg-base/50 border-line focus:ring-brand/30 text-ink'"></textarea>

                    <div class="flex items-center justify-between text-[11.5px] text-inksub px-1">
                      <div class="flex items-center gap-2 cursor-pointer hover:text-ink transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="16px" fill="currentColor">
                          <path d="M720-330q0 104-73 177T470-80q-104 0-177-73t-73-177v-370q0-75 52.5-127.5T400-880q75 0 127.5 52.5T580-700v350q0 46-32 78t-78 32q-46 0-78-32t-32-78v-370h80v370q0 13 8.5 21.5T470-320q13 0 21.5-8.5T500-350v-350q-1-42-29.5-71T400-800q-42 0-71 29t-29 71v370q-1 71 49 120.5T470-160q70 0 119-49.5T640-330v-390h80v390Z"/>
                        </svg>
                        <span class="font-mono">Upload File</span>
                      </div>
                      <span class="font-mono">Tekan <strong class="text-ink">Enter</strong> untuk kirim, <strong class="text-ink">Shift + Enter</strong> untuk baris baru</span>
                    </div>

                  <!-- ACTION BUTTONS ROW (ESKALASI, RESOLVED, KIRIM BALASAN) -->
                  <div class="flex items-center justify-between pt-2 border-t border-line">
                    <div class="flex items-center gap-2">
                      <button type="button" @click="quickUpdateStatus('resolved')" class="px-3.5 py-2 bg-successsoft text-success hover:bg-successsoft/80 border border-success/30 text-[12.5px] font-bold rounded-xl transition shadow-sm">
                        Tandai Resolved
                      </button>
                    </div>

                    <button type="submit" :disabled="isSendingMessage || !newMessage.trim()" 
                            class="px-6 py-2.5 text-white font-bold text-[13px] rounded-xl transition shadow-md disabled:opacity-50 flex items-center gap-2"
                            :class="chatTab === 'internal' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-brand hover:bg-brand/90'">
                      <span x-show="!isSendingMessage" x-text="chatTab === 'internal' ? 'Simpan Catatan' : 'Kirim Balasan ➔'"></span>
                      <span x-show="isSendingMessage">Mengirim...</span>
                    </button>
                  </div>

                </form>
              </template>

              <template x-if="selectedTicket?.status === 'closed'">
                <div class="p-4 bg-base border border-line rounded-2xl text-center text-inksub text-[12.5px] font-medium italic">
                  "Tiket ini telah ditutup (Closed). Percakapan telah selesai dan tidak dapat dikirimkan balasan baru."
                </div>
              </template>

            </div>
          </template>

          <template x-if="isPicReadOnly()">
            <div class="p-6 bg-base/50 border border-line rounded-2xl text-center space-y-2">
              <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-800 mx-auto flex items-center justify-center text-xl font-bold"><svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#d17e00"><path d="M263.72-96Q234-96 213-117.15T192-168v-384q0-29.7 21.15-50.85Q234.3-624 264-624h24v-96q0-79.68 56.23-135.84 56.22-56.16 136-56.16Q560-912 616-855.84q56 56.16 56 135.84v96h24q29.7 0 50.85 21.15Q768-581.7 768-552v384q0 29.7-21.16 50.85Q725.68-96 695.96-96H263.72Zm.28-72h432v-384H264v384Zm267-141.21q21-21.21 21-51T530.79-411q-21.21-21-51-21T429-410.79q-21 21.21-21 51T429.21-309q21.21 21 51 21T531-309.21ZM360-624h240v-96q0-50-35-85t-85-35q-50 0-85 35t-35 85v96Zm-96 456v-384 384Z"/></svg></div>
              <div class="font-bold text-ink text-[14px]">Percakapan & Catatan Internal Disembunyikan</div>
              <div class="text-[12.5px] text-inksub max-w-md mx-auto">Sebagai PIC, Anda hanya dapat melihat dan membalas percakapan pada tiket yang ditugaskan kepada Anda secara langsung.</div>
            </div>
          </template>

        </div>

      </div>

      <!-- RIGHT PANEL: ENTERPRISE METADATA CARDS (1 COL) -->
      <div class="lg:col-span-1 space-y-5">
        
        <!-- CARD 1: TARGET SLA RESOLUSI -->
        <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm space-y-3" x-data="{ get sla() { return getSlaInfo(selectedTicket); } }">
          <div class="flex items-center justify-between border-b border-line pb-2.5">
            <h4 class="font-display font-bold text-[12.5px] uppercase tracking-wider text-ink">TARGET SLA RESOLUSI</h4>
            <span class="px-2 py-0.5 text-[10.5px] font-bold rounded uppercase tracking-wide"
                  :class="{
                    'bg-critsoft text-crit border border-crit/30': selectedTicket?.priority === 'urgent',
                    'bg-warnsoft text-warn border border-warn/30': selectedTicket?.priority === 'high',
                    'bg-brandsoft text-brand border border-brand/30': selectedTicket?.priority === 'medium',
                    'bg-successsoft text-success border border-success/30': selectedTicket?.priority === 'low'
                  }"
                  x-text="`Prioritas: ${selectedTicket?.priority || 'Medium'}`">
            </span>
          </div>

          <div class="space-y-2">
            <div class="flex items-baseline justify-between">
              <div class="font-display font-bold text-lg"
                   :class="sla.isFinished ? 'text-success' : (sla.isOverdue ? 'text-crit' : 'text-ink')"
                   x-text="sla.remainingText">
              </div>
              <div class="text-[11.5px] text-inksub font-mono" x-text="`Total SLA: ${sla.totalFormatted}`"></div>
            </div>

            <!-- SLA PROGRESS FILL -->
            <div class="w-full h-2.5 bg-line rounded-full overflow-hidden">
              <div class="h-full rounded-full transition-all duration-500"
                   :class="sla.isFinished ? 'bg-success' : (sla.isOverdue ? 'bg-crit' : (sla.percent > 75 ? 'bg-amber-500' : 'bg-brand'))"
                   :style="`width: ${sla.percent}%`"></div>
            </div>

            <p class="text-[11.5px] text-inksub leading-relaxed pt-1">
              Batas waktu penyelesaian tiket diset hingga pukul <strong class="text-ink" x-text="sla.deadlineText"></strong>.
            </p>
          </div>
        </div>

        <!-- CARD 2: PENUGASAN & PENANGANAN -->
        <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm space-y-3">
          <h4 class="font-display font-bold text-[12.5px] uppercase tracking-wider text-ink border-b border-line pb-2.5">PENUGASAN & PENANGANAN</h4>

          <div class="space-y-3 text-[12.5px]">
            <div>
              <div class="text-[11px] text-inksub font-semibold mb-1">Penanggung Jawab (Assignee)</div>
              <div class="flex items-center justify-between p-2.5 bg-base rounded-xl border border-line">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-full bg-navy text-white flex items-center justify-center font-bold text-xs shrink-0">
                    <span x-text="selectedTicket?.pic?.user?.nama ? selectedTicket.pic.user.nama.charAt(0).toUpperCase() : '?'"></span>
                  </div>
                  <div>
                    <div class="font-bold text-ink text-[13px]" x-text="selectedTicket?.pic?.user?.nama || 'Belum ditugaskan'"></div>
                    <div class="text-[11px] text-inksub" x-text="getAssigneeSubtitle(selectedTicket)"></div>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <div class="text-[11px] text-inksub font-semibold">Queue / Departemen</div>
              <div class="font-semibold text-ink text-[12.5px] mt-0.5" x-text="getQueueDepartemen(selectedTicket)"></div>
            </div>

            <div>
              <div class="text-[11px] text-inksub font-semibold">Kanal Pelaporan</div>
              <div class="font-semibold text-ink text-[12.5px] mt-0.5 flex items-center gap-1">
                <span x-text="getKanalPelaporan(selectedTicket)"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- CARD 3: PANEL FAST UPDATE ATTRIBUTE & RIWAYAT AUDIT -->
        <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm space-y-4 sticky top-4">
          <div class="flex items-center justify-between border-b border-line pb-2.5">
            <h4 class="font-display font-bold text-[12.5px] uppercase tracking-wider text-ink">FAST UPDATE ATTRIBUTE</h4>
            <span class="px-2 py-0.5 text-[10px] uppercase font-bold rounded bg-brandsoft text-brand">Panel Instan</span>
          </div>

          <form @submit.prevent="saveFastUpdate()" class="space-y-3.5 text-[13px]">
            
            <template x-if="isPicReadOnly()">
              <div class="p-3 bg-amber-50 border border-amber-200 text-amber-900 text-[12px] rounded-xl font-medium">
                <strong>Akses Read-Only:</strong> Tiket ini milik PIC lain. Anda tidak dapat mengubah status/atribut tiket.
              </div>
            </template>

            <template x-if="!isPicReadOnly() && (selectedTicket?.status || '').toLowerCase() === 'closed' && window.currentUser?.role === 'pic'">
              <div class="p-3 bg-base border border-line text-inksub text-[12px] rounded-xl font-medium">
                <strong>Tiket Closed:</strong> Tiket ini telah ditutup. PIC tidak dapat mengubah status atau atribut tiket lagi.
              </div>
            </template>

            <!-- STATUS SELECTOR -->
            <div>
              <label class="block text-inksub font-semibold mb-1 text-[12px]">State / Status Tiket <span class="text-crit">*</span></label>
              <select x-model="fastForm.status" :disabled="isFastUpdateDisabled()" class="w-full px-3 py-2 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-semibold text-[12.5px] disabled:opacity-60 disabled:cursor-not-allowed">
                <?php if(in_array(auth()->user()?->role, ['admin', 'pic'])): ?>
                <option value="open">Open (Terbuka / Baru)</option>
                <option value="pending">Pending (Dalam Penanganan)</option>
                <option value="resolved">Resolved (Terselesaikan)</option>
                <option value="unresolved">Unresolved (Gagal Perbaikan)</option>
                <option value="escalated">Escalated (Eskalasi Penanganan)</option>
                <?php endif; ?>
                <?php if(in_array(auth()->user()?->role, ['admin', 'supervisi'])): ?>
                <option value="closed">Closed (Tutup Tiket)</option>
                <option value="reopen">Reopen (Buka Kembali)</option>
                <?php endif; ?>
              </select>
            </div>

            <!-- PIC OWNER SELECTOR -->
            <?php if(in_array(auth()->user()?->role, ['admin', 'supervisi'])): ?>
            <div>
              <label class="block text-inksub font-semibold mb-1 text-[12px]">Owner / PIC Penanggung Jawab</label>
              <select x-model="fastForm.pic_id" :disabled="isFastUpdateDisabled()" class="w-full px-3 py-2 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none text-[12.5px] disabled:opacity-60 disabled:cursor-not-allowed">
                <option value="">-- Belum ada PIC --</option>
                <?php $__currentLoopData = $pics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($pic->id); ?>" x-show="!selectedTicket?.apps_id || '<?php echo e($pic->apps_id); ?>' == selectedTicket?.apps_id || !'<?php echo e($pic->apps_id); ?>'">
                  <?php echo e($pic->user->nama ?? 'PIC'); ?> <?php echo e($pic->app ? '('.$pic->app->nama.')' : '(Semua Apps)'); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
            <?php endif; ?>

            <!-- PRIORITY SELECTOR -->
            <div>
              <label class="block text-inksub font-semibold mb-1 text-[12px]">Priority / Prioritas Tiket</label>
              <select x-model="fastForm.priority" :disabled="isFastUpdateDisabled()" class="w-full px-3 py-2 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-semibold text-[12.5px] disabled:opacity-60 disabled:cursor-not-allowed">
                <option value="low">Low (Rendah)</option>
                <option value="medium">Medium (Sedang)</option>
                <option value="high">High (Tinggi)</option>
                <option value="urgent">Urgent (Sangat Penting)</option>
              </select>
            </div>

            <!-- UPDATE NOTE -->
            <div>
              <label class="block text-inksub font-semibold mb-1 text-[12px]">Catatan Perubahan / Log Perbaikan</label>
              <textarea x-model="fastForm.note" :disabled="isFastUpdateDisabled()" rows="2" placeholder="Tuliskan catatan..." class="w-full px-3 py-2 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none text-[12.5px] disabled:opacity-60 disabled:cursor-not-allowed"></textarea>
            </div>

            <!-- SAVE BUTTON -->
            <button type="submit" :disabled="isSavingFastUpdate || isFastUpdateDisabled()" class="w-full py-2.5 bg-brand hover:bg-brand/90 text-white font-bold rounded-xl transition shadow-sm disabled:opacity-50 text-[13px] flex items-center justify-center gap-2">
              <span x-show="!isSavingFastUpdate">Simpan Atribut Tiket</span>
              <span x-show="isSavingFastUpdate">Menyimpan...</span>
            </button>

          </form>

          <!-- RIWAYAT AUDIT SINGKAT -->
          <div class="pt-3 border-t border-line space-y-2">
            <div class="text-[11.5px] font-bold uppercase tracking-wider text-inksub mb-2">RIWAYAT AUDIT SINGKAT</div>
            <div class="space-y-2 text-[11.5px]">
              <div class="flex items-start gap-2">
                <span class="w-2 h-2 rounded-full bg-brand mt-1 shrink-0"></span>
                <div>
                  <div class="font-semibold text-ink" x-text="`Tiket dibuat oleh ${selectedTicket?.user?.nama || 'Pelapor'}`"></div>
                  <div class="text-[10.5px] text-inksub" x-text="selectedTicket?.created_at ? new Date(selectedTicket.created_at).toLocaleString('id-ID') : '-'"></div>
                </div>
              </div>
              <div class="flex items-start gap-2" x-show="selectedTicket?.pic">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1 shrink-0"></span>
                <div>
                  <div class="font-semibold text-ink" x-text="`Penugasan ke ${selectedTicket?.pic?.user?.nama || 'PIC'}`"></div>
                  <div class="text-[10.5px] text-inksub">Routing Engine • Otomatis</div>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- MODAL BUAT TIKET BARU -->
  <div x-show="activeModal === 'create'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-lg overflow-hidden" @click.outside="closeModal()">
      <div class="px-6 py-4 border-b border-line flex items-center justify-between">
        <h3 class="font-display font-semibold text-[16px] text-ink">Buat Tiket Baru</h3>
        <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
      </div>

      <form action="<?php echo e(route('tickets.store')); ?>" method="POST" class="p-6 space-y-4 text-[13px]">
        <?php echo csrf_field(); ?>
        <div>
          <label class="block text-inksub font-medium mb-1">Pelapor / User <span class="text-crit">*</span></label>
          <select name="user_id" x-model="createForm.user_id" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            <option value="">-- Pilih Pelapor --</option>
            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($user->id); ?>"><?php echo e($user->nama); ?> (<?php echo e($user->department->nama ?? 'Tanpa Divisi'); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-inksub font-medium mb-1">Gedung / Lokasi <span class="text-crit">*</span></label>
            <select name="gedung" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium">
              <option value="">-- Pilih Gedung --</option>
              <option value="Gedung Utama (Kantor Pusat)">Gedung Utama (Kantor Pusat)</option>
              <option value="Gedung A (Operasional)">Gedung 2 (Tangerang)</option>
            </select>
          </div>
          <div>
            <label class="block text-inksub font-medium mb-1">Lantai <span class="text-crit">*</span></label>
            <select name="lantai" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium">
              <option value="">-- Pilih Lantai --</option>
              <option value="Lantai 1">Lantai 1</option>
              <option value="Lantai 2">Lantai 2</option>
              <option value="Lantai 3">Lantai 3</option>
              <option value="Lantai 4">Lantai 4</option>
              <option value="Lantai 5">Lantai 5</option>
              <option value="Lantai 6">Lantai 6</option>
              <option value="Lantai 7">Lantai 7</option>
              <option value="Lantai 8">Lantai 8</option>
              <option value="Lantai 9">Lantai 9</option>
              <option value="Lantai 10">Lantai 10</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-inksub font-medium mb-1">Aplikasi <span class="text-crit">*</span></label>
            <select name="apps_id" x-model="createForm.apps_id" @change="createForm.feature_id = ''; createForm.pic_id = ''" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
              <option value="">-- Pilih Aplikasi --</option>
              <?php $__currentLoopData = $apps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($app->id); ?>"><?php echo e($app->nama); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

          <div>
            <label class="block text-inksub font-medium mb-1">Fitur Aplikasi</label>
            <select name="feature_id" x-model="createForm.feature_id" :disabled="!createForm.apps_id" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none disabled:opacity-50">
              <option value="">-- Opsional --</option>
              <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($feat->id); ?>" x-show="!createForm.apps_id || '<?php echo e($feat->apps_id); ?>' == createForm.apps_id"><?php echo e($feat->feature); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>

        <!-- PIC FILTER DINAMIS BERDASARKAN APLIKASI YANG DIPILIH -->
        <div>
          <label class="block text-inksub font-medium mb-1">PIC Penanggung Jawab (Sesuai Aplikasi)</label>
          <select name="pic_id" x-model="createForm.pic_id" :disabled="!createForm.apps_id" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none disabled:opacity-50">
            <option value="">-- Otomatis Pilih PIC Aplikasi --</option>
            <?php $__currentLoopData = $pics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($pic->id); ?>" x-show="!createForm.apps_id || '<?php echo e($pic->apps_id); ?>' == createForm.apps_id || !'<?php echo e($pic->apps_id); ?>'">
              <?php echo e($pic->user->nama ?? 'PIC'); ?> <?php echo e($pic->app ? '('.$pic->app->nama.')' : '(Semua Apps)'); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <p class="text-[11.5px] text-inksub mt-1" x-show="createForm.apps_id">
            Pilih PIC spesifik atau biarkan kosong untuk penugasan otomatis PIC aplikasi tersebut.
          </p>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-inksub font-medium mb-1">Kategori Trouble <span class="text-crit">*</span></label>
            <select name="trouble_category_id" x-model="createForm.trouble_category_id" @change="
              const opt = $event.target.options[$event.target.selectedIndex];
              if (opt && opt.dataset.priority) { createForm.priority = opt.dataset.priority; }
            " required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
              <option value="">-- Pilih Kategori --</option>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($cat->id); ?>" data-priority="<?php echo e($cat->default_priority ?? 'medium'); ?>"><?php echo e($cat->nama); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

          <div>
            <label class="block text-inksub font-medium mb-1">Prioritas Tiket <span class="text-crit">*</span></label>
            <select name="priority" x-model="createForm.priority" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
              <option value="low">Low (Prioritas Rendah)</option>
              <option value="medium">Medium (Prioritas Sedang)</option>
              <option value="high">High (Prioritas Tinggi)</option>
              <option value="urgent">Urgent (Prioritas Sangat Penting)</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-inksub font-medium mb-1">Deskripsi Kendala <span class="text-crit">*</span></label>
          <textarea name="description" x-model="createForm.description" rows="3" required placeholder="Jelaskan rincian kendala yang dialami..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none"></textarea>
        </div>

        <div class="pt-3 border-t border-line flex justify-end gap-2">
          <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base text-ink">Batal</button>
          <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90">Simpan Tiket</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL DETAIL TIKET -->
  <div x-show="activeModal === 'detail'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
      <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0">
        <div>
          <span class="font-mono text-xs font-semibold text-brand" x-text="selectedTicket?.ticket_number"></span>
          <h3 class="font-display font-semibold text-[16px] text-ink">Detail Informasi Tiket</h3>
        </div>
        <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
      </div>

      <div class="p-6 space-y-5 overflow-y-auto text-[13px] flex-1">
        <?php if(auth()->user()?->role === 'supervisi'): ?>
        <template x-if="(selectedTicket?.status || '').toLowerCase() === 'resolved'">
          <div class="p-3.5 bg-amber-50 border border-amber-300 rounded-xl flex items-center justify-between gap-3 text-amber-950 shadow-sm">
            <div class="flex items-center gap-2.5">
              <div class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center font-bold shrink-0">
                ✓
              </div>
              <div>
                <div class="font-bold text-[13px]">Tiket Perlu Direview Supervisi</div>
                <div class="text-[11.5px] text-amber-800">PIC telah menyelesaikan tiket ini (Resolved). Silakan tinjau dan lakukan Close atau Reopen.</div>
              </div>
            </div>
            <button type="button" @click="openStatusModal(selectedTicket)" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-[12px] rounded-lg shadow-sm shrink-0 flex items-center gap-1">
              <span>Review Tiket</span> ➔
            </button>
          </div>
        </template>
        <?php endif; ?>

        <div class="grid grid-cols-2 gap-4 bg-base p-4 rounded-xl border border-line">
          <div>
            <div class="text-[11.5px] text-inksub">Pelapor</div>
            <div class="font-semibold text-ink" x-text="selectedTicket?.user?.nama || '-'"></div>
            <div class="text-[11.5px] text-inksub" x-text="selectedTicket?.user?.email"></div>
          </div>
          <div>
            <div class="text-[11.5px] text-inksub">PIC Penanggung Jawab</div>
            <div class="font-semibold text-ink" x-text="selectedTicket?.pic?.user?.nama || 'Belum ditugaskan'"></div>
          </div>
          <div>
            <div class="text-[11.5px] text-inksub">Lokasi (Gedung & Lantai)</div>
            <div class="font-medium text-ink" x-text="`${selectedTicket?.gedung || '-'} ${selectedTicket?.lantai ? '— ' + selectedTicket.lantai : ''}`"></div>
          </div>
          <div>
            <div class="text-[11.5px] text-inksub">Aplikasi / Fitur</div>
            <div class="font-medium text-ink" x-text="`${selectedTicket?.app?.nama || '-'} (${selectedTicket?.feature?.feature || 'Umum'})`"></div>
          </div>
          <div>
            <div class="text-[11.5px] text-inksub">Queue / Departemen</div>
            <div class="font-medium text-ink" x-text="getQueueDepartemen(selectedTicket)"></div>
          </div>
          <div>
            <div class="text-[11.5px] text-inksub">Kanal Pelaporan</div>
            <div class="font-medium text-ink" x-text="getKanalPelaporan(selectedTicket)"></div>
          </div>
          <div class="col-span-2">
            <div class="text-[11.5px] text-inksub">Kategori Trouble & SLA</div>
            <div class="font-medium text-ink" x-text="selectedTicket?.category?.nama || '-'"></div>
            <div class="text-[11.5px] font-mono text-brand font-semibold" x-text="`Target SLA: ${selectedTicket?.sla_policy?.response_time_minutes || selectedTicket?.category?.target_sla_minutes || 120} Menit`"></div>
          </div>
        </div>

        <!-- TRACKING WAKTU START & END -->
        <div class="grid grid-cols-2 gap-3 p-3.5 bg-brandsoft/40 border border-brand/20 rounded-xl">
          <div>
            <div class="text-[11px] uppercase tracking-wide text-inksub font-semibold">Start (Waktu Mulai)</div>
            <div class="font-mono text-[12.5px] font-semibold text-ink mt-0.5" x-text="selectedTicket?.waktu_awal ? new Date(selectedTicket.waktu_awal).toLocaleString('id-ID') : new Date(selectedTicket?.created_at).toLocaleString('id-ID')"></div>
          </div>
          <div>
            <div class="text-[11px] uppercase tracking-wide text-inksub font-semibold">End (Waktu Selesai)</div>
            <div class="font-mono text-[12.5px] font-semibold text-ink mt-0.5" x-text="selectedTicket?.waktu_selesai ? new Date(selectedTicket.waktu_selesai).toLocaleString('id-ID') : 'Masih dalam penanganan (Active)'"></div>
          </div>
        </div>

        <div>
          <div class="text-[12px] font-semibold text-inksub uppercase mb-1">Deskripsi Masalah</div>
          <div class="p-3 bg-base/60 border border-line rounded-lg text-ink" x-text="selectedTicket?.description"></div>
        </div>

        <!-- RATING & FEEDBACK FROM PELAPOR -->
        <template x-if="selectedTicket?.feedback">
          <div class="p-4 bg-warnsoft/40 border border-warn/20 rounded-xl space-y-1">
            <div class="text-[11px] font-semibold text-warn uppercase tracking-wider">Rating & Ulasan Pelapor</div>
            <div class="flex items-center gap-1 text-amber-500 font-bold">
              <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                <span x-text="star <= selectedTicket.feedback.rating ? '★' : '☆'" :class="star <= selectedTicket.feedback.rating ? 'text-amber-500' : 'text-gray-300'"></span>
              </template>
              <span class="text-[12.5px] text-ink ml-1 font-mono" x-text="`(${selectedTicket.feedback.rating} / 5)`"></span>
            </div>
            <p x-show="selectedTicket.feedback.comment" class="text-[12.5px] text-ink italic pt-1" x-text="`&ldquo;${selectedTicket.feedback.comment}&rdquo;`"></p>
          </div>
        </template>

        <!-- RIWAYAT STATUS -->
        <div>
          <div class="text-[12px] font-semibold text-inksub uppercase mb-2">Riwayat Perubahan Status</div>
          <div class="space-y-2 max-h-40 overflow-y-auto">
            <template x-for="history in selectedTicket?.status_histories || []" :key="history.id">
              <div class="p-2.5 bg-base rounded-lg border border-line flex justify-between items-center text-[12px]">
                <div>
                  <span class="font-medium text-ink" x-text="history.note"></span>
                  <span class="text-inksub text-[11px] block" x-text="history.user?.nama ? `Oleh: ${history.user.nama}` : ''"></span>
                </div>
                <div class="text-right">
                  <span class="px-2 py-0.5 rounded text-[10.5px] font-semibold uppercase bg-navy/10 text-navy" x-text="history.new_status"></span>
                  <span class="text-[11px] text-inksub block" x-text="new Date(history.created_at).toLocaleString('id-ID')"></span>
                </div>
              </div>
            </template>
          </div>
        </div>

        <?php if(auth()->user()?->role !== 'supervisi'): ?>
        <!-- LIVE CHAT & CATATAN INTERNAL -->
        <template x-if="!isPicReadOnly()">
          <div class="border-t border-line pt-4 space-y-3">
            <div class="flex items-center justify-between">
              <div class="text-[12px] font-semibold text-inksub uppercase flex items-center gap-1.5">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span>Diskusi & Catatan Tiket</span>
              </div>
              <span class="text-[11px] text-inksub font-mono">Live Sync (Polling)</span>
            </div>

            <!-- MESSAGES CONTAINER -->
            <div class="bg-base border border-line rounded-xl p-3.5 space-y-2.5 max-h-56 overflow-y-auto text-[12.5px]">
              <template x-if="chatMessages.length === 0">
                <div class="text-center text-inksub py-4">Belum ada percakapan atau catatan pada tiket ini.</div>
              </template>
              <template x-for="msg in chatMessages" :key="msg.id">
                <div class="p-3 rounded-xl space-y-1 transition"
                     :class="msg.is_internal ? 'bg-amber-50 border border-amber-200 text-amber-900' : (msg.sender_type === 'staff' ? 'bg-brandsoft/50 border border-brand/20 text-ink' : 'bg-surface border border-line text-ink')">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                      <span class="font-bold text-[12px]" x-text="msg.sender_name"></span>
                      <span x-show="msg.is_internal" class="px-2 py-0.5 text-[10px] font-semibold uppercase rounded bg-amber-200 text-amber-800">Catatan Internal (Khusus IT)</span>
                      <span x-show="!msg.is_internal && msg.sender_type === 'staff'" class="px-2 py-0.5 text-[10px] font-semibold uppercase rounded bg-brandsoft text-brand">IT Staff</span>
                    </div>
                    <span class="text-[10.5px] text-inksub font-mono" x-text="msg.created_at"></span>
                  </div>
                  <div class="text-[12.5px] whitespace-pre-wrap" x-text="msg.message"></div>
                </div>
              </template>
            </div>

            <!-- CHAT INPUT FORM -->
            <template x-if="selectedTicket?.status !== 'closed'">
              <form @submit.prevent="sendMessage()" class="space-y-2">
                <div class="flex items-center gap-2">
                  <input type="text" x-model="newMessage" placeholder="Tuliskan balasan atau catatan internal..." class="flex-1 px-3 py-2 border border-line rounded-lg bg-surface text-[12.5px] focus:outline-none focus:ring-2 focus:ring-brand/30">
                  <button type="submit" :disabled="isSendingMessage || !newMessage.trim()" class="px-3.5 py-2 bg-brand text-white font-medium text-[12.5px] rounded-lg hover:bg-brand/90 transition disabled:opacity-50">
                    <span x-show="!isSendingMessage">Kirim</span>
                    <span x-show="isSendingMessage">...</span>
                  </button>
                </div>
                <div class="flex items-center justify-between text-[11.5px]">
                  <label class="flex items-center gap-1.5 text-amber-700 font-medium cursor-pointer">
                    <input type="checkbox" x-model="isInternalNote" class="rounded border-amber-400 text-amber-600 focus:ring-amber-500">
                    <span>Catatan Internal (Hanya terlihat oleh Admin, PIC, Supervisi)</span>
                  </label>
                </div>
              </form>
            </template>
            <template x-if="selectedTicket?.status === 'closed'">
              <div class="p-3 bg-base border border-line rounded-xl text-center text-inksub text-[12px] font-medium italic">
                🔒 Tiket telah ditutup (Closed). Percakapan telah selesai.
              </div>
            </template>
          </div>
        </template>
        <template x-if="isPicReadOnly()">
          <div class="border-t border-line pt-4 text-center text-inksub text-[12.5px] italic p-4 bg-base/50 rounded-xl space-y-1">
            <div class="font-bold text-ink text-[12.5px]">🔒 Percakapan Disembunyikan</div>
            <div>Sebagai PIC, Anda hanya dapat melihat percakapan pada tiket yang ditugaskan kepada Anda.</div>
          </div>
        </template>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- MODAL UPDATE STATUS -->
  <div x-show="activeModal === 'status'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md overflow-hidden" @click.outside="closeModal()">
      <div class="px-6 py-4 border-b border-line flex items-center justify-between">
        <h3 class="font-display font-semibold text-[16px] text-ink" x-text="`Update Status — ${selectedTicket?.ticket_number}`"></h3>
        <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
      </div>

      <form :action="`/tickets/${selectedTicket?.id}/status`" method="POST" class="p-6 space-y-4 text-[13px]">
        <?php echo csrf_field(); ?>
        <?php if(auth()->user()?->role === 'supervisi'): ?>
        <div class="p-3 bg-brandsoft/60 border border-brand/20 text-brand text-[12.5px] rounded-lg flex items-center gap-2">
          <svg class="shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          <span><strong>Role Supervisi</strong>: Verifikasi solusi PIC/teknisi, konfirmasi pemecahan masalah pelapor, serta lakukan tindak lanjut <strong>Close</strong> atau <strong>Reopen</strong> tiket.</span>
        </div>
        <?php endif; ?>
        <div>
          <label class="block text-inksub font-medium mb-1">Status Baru <span class="text-crit">*</span></label>
          <select name="status" x-model="statusForm.status" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            <?php if(in_array(auth()->user()?->role, ['admin', 'pic'])): ?>
            <option value="open">Open</option>
            <option value="pending">Pending</option>
            <option value="resolved">Resolved (Terselesaikan)</option>
            <option value="unresolved">Unresolved (Gagal / Belum Terselesaikan)</option>
            <option value="escalated">Escalated (Eskalasi Penanganan)</option>
            <?php endif; ?>
            <?php if(in_array(auth()->user()?->role, ['admin', 'supervisi'])): ?>
            <option value="closed">Closed (Tutup Tiket)</option>
            <option value="reopen">Reopen (Buka Kembali)</option>
            <?php endif; ?>
          </select>
        </div>

        <?php if(in_array(auth()->user()?->role, ['admin', 'supervisi'])): ?>
        <div>
          <label class="block text-inksub font-medium mb-1">Pilih PIC Penanggung Jawab (Filter Sesuai Apps Tiket)</label>
          <select name="pic_id" x-model="statusForm.pic_id" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            <option value="">-- Tidak diubah / Belum ada PIC --</option>
            <?php $__currentLoopData = $pics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($pic->id); ?>" x-show="!selectedTicket?.apps_id || '<?php echo e($pic->apps_id); ?>' == selectedTicket?.apps_id || !'<?php echo e($pic->apps_id); ?>'">
              <?php echo e($pic->user->nama ?? 'PIC'); ?> <?php echo e($pic->app ? '('.$pic->app->nama.')' : '(Semua Apps)'); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <?php endif; ?>

        <div>
          <label class="block text-inksub font-medium mb-1">Catatan Perubahan</label>
          <textarea name="note" x-model="statusForm.note" rows="2" placeholder="Tuliskan catatan perbaikan atau penanganan..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none"></textarea>
        </div>

        <div class="pt-3 border-t border-line flex items-center justify-end gap-2">
          <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base text-ink">Batal</button>
          <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90">Update Status</button>
        </div>
      </form>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  window.allTicketsData = <?php echo json_encode($tickets->items(), 15, 512) ?>;
  window.currentUser = <?php echo json_encode([
    'id' => auth()->id(), 'role' => auth()->user()?->role, ]) ?>;
</script>
<script src="<?php echo e(asset('assets/js/tickets.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/tickets/index.blade.php ENDPATH**/ ?>
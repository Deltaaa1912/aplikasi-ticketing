<!-- SIDEBAR FIXED -->
<aside class="w-60 shrink-0 bg-navy text-white flex flex-col h-full border-r border-white/10 z-20">
  <div class="h-16 shrink-0 flex items-center gap-2 px-5 border-b border-white/10">
    <div class="w-7 h-7 rounded-md bg-brand flex items-center justify-center font-display font-bold text-sm">T</div>
    <span class="font-display font-semibold tracking-tight text-[15px]">Aplikasi Ticketing</span>
  </div>

  <nav class="flex-1 px-3 py-5 space-y-1 text-[13.5px] overflow-y-auto">
    <div class="px-3 pb-2 text-[11px] uppercase tracking-wide text-white/35">Menu</div>

    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo e(request()->routeIs('dashboard') ? 'bg-navy2 text-white font-medium' : 'text-white/65 hover:bg-navy2 hover:text-white transition'); ?>">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
      <?php echo e(auth()->user()?->role === 'pic' ? 'Dashboard Saya' : 'Dashboard Tiket'); ?>

    </a>

    <a href="<?php echo e(route('tickets.index')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo e(request()->routeIs('tickets.*') ? 'bg-navy2 text-white font-medium' : 'text-white/65 hover:bg-navy2 hover:text-white transition'); ?>">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6l1 3H8l1-3Z"/><rect x="4" y="6" width="16" height="15" rx="2"/><path d="M9 12h6M9 16h6"/></svg>
      <?php echo e(auth()->user()?->role === 'pic' ? 'Tiket Saya' : 'Manajemen Tiket'); ?>

    </a>

    <?php if(auth()->user()?->role === 'admin'): ?>
    <a href="<?php echo e(route('master-data.index')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo e(request()->routeIs('master-data.*') ? 'bg-navy2 text-white font-medium' : 'text-white/65 hover:bg-navy2 hover:text-white transition'); ?>">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6"/><path d="M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg>
      Master Data
    </a>
    <?php endif; ?>

    <a href="<?php echo e(route('knowledge.index')); ?>" class="flex items-center justify-between px-3 py-2.5 rounded-lg <?php echo e(request()->routeIs('knowledge.*') ? 'bg-navy2 text-white font-medium' : 'text-white/65 hover:bg-navy2 hover:text-white transition'); ?>">
      <div class="flex items-center gap-3">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <span>Knowledge Base</span>
      </div>
      <?php if(in_array(auth()->user()?->role, ['admin', 'supervisi'])): ?>
        <?php
          $pendingKbCount = \App\Models\KnowledgeArticle::where('status', 'pending_review')->count();
        ?>
        <?php if($pendingKbCount > 0): ?>
          <span class="px-2 py-0.5 text-[10.5px] font-bold bg-amber-500 text-white rounded-full font-mono"><?php echo e($pendingKbCount); ?></span>
        <?php endif; ?>
      <?php endif; ?>
    </a>

    <a href="<?php echo e(route('profile.index')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo e(request()->routeIs('profile.*') ? 'bg-navy2 text-white font-medium' : 'text-white/65 hover:bg-navy2 hover:text-white transition'); ?>">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
      Profil
    </a>

    <?php if(auth()->user()?->role !== 'supervisi'): ?>
    <!-- PELAPOR CHAT TOGGLE & ACTIVE TICKETS (ZAMMAD STYLE) -->
    <div class="pt-4 border-t border-white/10 space-y-2" x-data="{
        chatEnabled: localStorage.getItem('sidebar_chat_enabled') === 'true',
        activeTickets: [],
        currentTicketNumber: new URLSearchParams(window.location.search).get('open_workspace') || '',
        toggleChat() {
            this.chatEnabled = !this.chatEnabled;
            localStorage.setItem('sidebar_chat_enabled', this.chatEnabled);
            if (this.chatEnabled) { this.fetchActiveTickets(); }
        },
        async fetchActiveTickets() {
            try {
                const res = await fetch('<?php echo e(route('tickets.activeList')); ?>');
                const data = await res.json();
                if (data.success) { this.activeTickets = data.tickets; }
            } catch(e) { console.error(e); }
        },
        init() {
            if (this.chatEnabled) { this.fetchActiveTickets(); }
            setInterval(() => { if (this.chatEnabled) this.fetchActiveTickets(); }, 5000);
            
            window.addEventListener('ticket-opened', (e) => {
                if (e.detail && e.detail.ticket_number) {
                    this.currentTicketNumber = e.detail.ticket_number;
                    const isMyHandledTicket = e.detail.pic && String(e.detail.pic.user_id) === '<?php echo e(auth()->id()); ?>';
                    if (isMyHandledTicket) {
                        this.chatEnabled = true;
                        localStorage.setItem('sidebar_chat_enabled', 'true');
                        const exists = this.activeTickets.some(t => t.ticket_number === e.detail.ticket_number);
                        if (!exists) {
                            this.activeTickets.unshift(e.detail);
                        }
                    }
                }
            });

            window.addEventListener('ticket-closed', () => {
                this.currentTicketNumber = '';
            });
        }
    }">
      <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-[12.5px]">
        <div class="flex items-center gap-2 text-white/80 font-medium">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Pelapor Chat</span>
        </div>
        <button type="button" @click="toggleChat()" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none" :class="chatEnabled ? 'bg-amber-500' : 'bg-white/20'">
          <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="chatEnabled ? 'translate-x-4' : 'translate-x-0'"></span>
        </button>
      </div>

      <!-- ACTIVE TICKETS CHAT LIST IN SIDEBAR -->
      <div x-show="chatEnabled" x-cloak class="space-y-1.5 max-h-56 overflow-y-auto pr-1">
        <div x-show="activeTickets.length === 0" class="text-[11.5px] text-white/40 italic px-3 py-1">Tidak ada chat aktif.</div>
        <template x-for="t in activeTickets" :key="t.id">
          <button type="button"
                  @click="
                    if (window.location.pathname.endsWith('/tickets')) {
                        window.dispatchEvent(new CustomEvent('open-ticket-number', { detail: t.ticket_number }));
                    } else {
                        window.location.href = '<?php echo e(route('tickets.index')); ?>?open_workspace=' + t.ticket_number;
                    }
                  "
                  class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[12px] transition text-left border"
                  :class="currentTicketNumber === t.ticket_number ? 'bg-amber-500 text-white font-bold border-amber-400 shadow-lg ring-2 ring-amber-300/40' : 'text-white/70 hover:bg-white/10 hover:text-white border-transparent'">
            <div class="flex items-center gap-2 truncate">
              <span class="w-2.5 h-2.5 rounded-full shrink-0" 
                    :class="{
                      'bg-white animate-pulse': currentTicketNumber === t.ticket_number,
                      'bg-amber-400 animate-pulse': currentTicketNumber !== t.ticket_number && (t.status === 'open' || t.status === 'pending'),
                      'bg-rose-500 animate-bounce': currentTicketNumber !== t.ticket_number && (t.status === 'escalated' || t.priority === 'urgent'),
                      'bg-emerald-400': currentTicketNumber !== t.ticket_number && t.status === 'resolved',
                      'bg-blue-400': currentTicketNumber !== t.ticket_number && t.status === 'reopen'
                    }"></span>
              <div class="truncate leading-tight">
                <div class="font-mono text-[11.5px] font-bold truncate" :class="currentTicketNumber === t.ticket_number ? 'text-white' : 'text-white group-hover:text-amber-300'" x-text="t.ticket_number"></div>
                <div class="text-[10.5px] truncate" :class="currentTicketNumber === t.ticket_number ? 'text-white/90' : 'text-white/50'" x-text="t.user?.nama || 'Pelapor'"></div>
              </div>
            </div>
            <span class="text-[9.5px] font-bold uppercase px-1.5 py-0.5 rounded shrink-0"
                  :class="currentTicketNumber === t.ticket_number ? 'bg-black/30 text-white' : {
                    'bg-amber-500/20 text-amber-300': t.status === 'open' || t.status === 'pending',
                    'bg-rose-500/20 text-rose-300': t.status === 'escalated',
                    'bg-emerald-500/20 text-emerald-300': t.status === 'resolved'
                  }" x-text="t.status"></span>
          </button>
        </template>
      </div>
    </div>
    <?php endif; ?>
  </nav>

  <div class="p-4 border-t border-white/10 shrink-0" x-data="{ online: <?php echo e(auth()->user()?->is_online ? 'true' : 'false'); ?> }" @pic-online-status-changed.window="online = $event.detail.is_online">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2.5 min-w-0">
        <div class="relative shrink-0">
          <div class="w-8 h-8 rounded-full bg-brand/30 flex items-center justify-center text-xs font-semibold uppercase text-white">
            <?php echo e(strtoupper(substr(auth()->user()->nama ?? 'A', 0, 2))); ?>

          </div>
          <?php if(auth()->user()?->role === 'pic'): ?>
            <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border border-navy" :class="online ? 'bg-emerald-400' : 'bg-gray-400'"></span>
          <?php endif; ?>
        </div>
        <div class="leading-tight truncate">
          <div class="text-[13px] font-medium truncate text-white"><?php echo e(auth()->user()->nama ?? 'User'); ?></div>
          <div class="text-[11px] text-white/50 capitalize truncate">
            <?php if(auth()->user()?->role === 'pic'): ?>
              PIC - <?php echo e(auth()->user()->department->nama ?? 'Portal Karyawan'); ?>

            <?php else: ?>
              <?php echo e(auth()->user()->role ?? 'user'); ?> <?php echo e(auth()->user()->department ? '('.auth()->user()->department->nama.')' : ''); ?>

            <?php endif; ?>
          </div>
        </div>
      </div>
      <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" title="Keluar / Logout" class="w-7 h-7 rounded-lg hover:bg-white/10 text-white/60 hover:text-white flex items-center justify-center transition">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </button>
      </form>
    </div>
  </div>
</aside>
<?php /**PATH C:\Users\fahmi\OneDrive\ドキュメント\Magang MBKM\AplikasiTicketing\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>
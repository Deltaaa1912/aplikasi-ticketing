@extends('layouts.app')

@section('title', auth()->user()?->role === 'pic' ? 'Dashboard Saya — Aplikasi Ticketing' : 'Dashboard Tiket — Aplikasi Ticketing')

@section('content')
@if(auth()->user()?->role === 'pic')
<!-- DASHBOARD TAMPILAN KHUSUS PETUGAS PIC -->
<div class="space-y-6" 
     x-data="{
        online: {{ auth()->user()?->is_online ? 'true' : 'false' }},
        broadcastList: {{ json_encode($broadcastTickets) }},
        broadcastPriorityFilter: 'all',
        get filteredBroadcastList() {
            if (this.broadcastPriorityFilter === 'all') return this.broadcastList;
            return this.broadcastList.filter(bt => (bt.priority || '').toLowerCase() === this.broadcastPriorityFilter);
        },
        countBroadcastByPriority(pri) {
            if (pri === 'all') return this.broadcastList.length;
            return this.broadcastList.filter(bt => (bt.priority || '').toLowerCase() === pri).length;
        },
        myTickets: {{ json_encode($picTickets) }},
        assignedCount: {{ $picAssignedCount }},
        handlingCount: {{ $picHandlingCount }},
        nearSlaCount: {{ $picNearSlaCount }},
        completedTodayCount: {{ $picCompletedTodayCount }},
        toast: { show: false, message: '', type: 'success' },
        showToast(msg, type = 'success') {
            this.toast = { show: true, message: msg, type: type };
            setTimeout(() => { this.toast.show = false; }, 4000);
        },
        isClaimingTask: false,
        async claimTask(ticketId, ticketNumber) {
            if (this.isClaimingTask) return;
            this.isClaimingTask = true;
            try {
                const csrfToken = document.querySelector('meta[name=&quot;csrf-token&quot;]')?.getAttribute('content') 
                    || '{{ csrf_token() }}';
                const res = await fetch(`/tickets/${ticketId}/claim-task`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (data.success && data.ticket) {
                    // Remove from broadcast pool instantly
                    this.broadcastList = this.broadcastList.filter(t => String(t.id) !== String(ticketId));
                    
                    // Format claimed ticket & push directly to top of 'Tiket Ditugaskan ke Saya'
                    const claimed = data.ticket;
                    claimed.sla_label = 'Sisa 60 mnt';
                    claimed.sla_color = 'text-crit font-semibold';
                    this.myTickets.unshift(claimed);
                    
                    // Update stat counters instantly
                    this.assignedCount++;
                    this.handlingCount++;

                    this.showToast(data.message || `Berhasil! Tiket #${ticketNumber} resmi diambil & masuk ke daftar tugas Anda!`, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showToast(data.message || 'Gagal meng-klaim task.', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan jaringan saat meng-klaim task.', 'error');
            } finally {
                this.isClaimingTask = false;
            }
        },
        getPriorityBadgeClass(priority) {
            switch((priority || '').toLowerCase()) {
                case 'urgent': return 'bg-red-50 text-red-700 font-semibold border border-red-200';
                case 'high': return 'bg-amber-50 text-amber-700 font-semibold border border-amber-200';
                case 'medium': return 'bg-blue-50 text-blue-700 font-semibold border border-blue-200';
                case 'low': return 'bg-gray-100 text-gray-700 font-semibold border border-gray-200';
                default: return 'bg-gray-100 text-gray-700 border border-gray-200';
            }
        },
        getPriorityDotClass(priority) {
            switch((priority || '').toLowerCase()) {
                case 'urgent': return 'bg-red-500';
                case 'high': return 'bg-amber-500';
                case 'medium': return 'bg-blue-500';
                case 'low': return 'bg-gray-400';
                default: return 'bg-gray-400';
            }
        },
        getBroadcastSlaMinutes(bt) {
            const direct = parseInt(bt?.sla_policy?.response_time_minutes || bt?.sla_policy?.resolution_time_minutes || bt?.category?.target_sla_minutes || 0);
            if (direct > 0) return direct;
            switch((bt?.priority || '').toLowerCase()) {
                case 'urgent': return 60;
                case 'high': return 240;
                case 'medium': return 480;
                case 'low': return 1440;
                default: return 120;
            }
        },
        getBroadcastTargetLabel(bt) {
            const mins = this.getBroadcastSlaMinutes(bt);
            const days = Math.floor(mins / 1440);
            const hours = Math.floor((mins % 1440) / 60);
            const remMins = mins % 60;
            const parts = [];
            if (days > 0) parts.push(`${days} Hari`);
            if (hours > 0) parts.push(`${hours} Jam`);
            if (remMins > 0 || parts.length === 0) parts.push(`${remMins} Menit`);
            return parts.join(' ');
        },
        getBroadcastDeadlineLabel(bt) {
            const base = bt?.waktu_awal || bt?.created_at;
            if (!base) return '-';
            const d = new Date(base);
            if (isNaN(d.getTime())) return '-';
            d.setMinutes(d.getMinutes() + this.getBroadcastSlaMinutes(bt));
            const hh = String(d.getHours()).padStart(2, '0');
            const mm = String(d.getMinutes()).padStart(2, '0');
            return `${hh}:${mm} WIB`;
        },
        getStatusBadgeClass(status) {
            switch((status || '').toLowerCase()) {
                case 'open': return 'bg-brandsoft text-brand font-medium';
                case 'pending': return 'bg-warnsoft text-warn font-medium';
                case 'in progress': return 'bg-brandsoft text-brand font-medium';
                case 'resolved': return 'bg-successsoft text-success font-medium';
                case 'escalated': return 'bg-critsoft text-crit font-semibold';
                case 'closed': return 'bg-base text-inksub';
                default: return 'bg-brandsoft text-brand';
            }
        }
     }" 
     @pic-online-status-changed.window="online = $event.detail.is_online">

  <!-- GREETING BANNER -->
  <div>
    @php
      $hour = (int) \Carbon\Carbon::now()->format('H');
      $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
      $userFirstName = explode(' ', auth()->user()?->nama ?? 'Petugas')[0];
    @endphp
    <h1 class="font-display text-[22px] font-semibold text-ink flex items-center gap-2">
      {{ $greeting }}, {{ $userFirstName }}
    </h1>
    <p class="text-[13.5px] text-inksub mt-1">
      Status kamu <span class="font-semibold" :class="online ? 'text-success' : 'text-crit'" x-text="online ? 'online' : 'offline'">{{ auth()->user()?->is_online ? 'online' : 'offline' }}</span> — 
      <span x-text="online ? 'sistem bisa menugaskan tiket baru ke kamu secara otomatis.' : 'sistem tidak menugaskan tiket baru ke kamu.'">
        {{ auth()->user()?->is_online ? 'sistem bisa menugaskan tiket baru ke kamu secara otomatis.' : 'sistem tidak menugaskan tiket baru ke kamu.' }}
      </span>
    </p>
  </div>

  <!-- BROADCAST ORDER POOL (TASK BARU UNTUK PIC) -->
  <div class="bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent border border-amber-500/30 rounded-2xl p-5 space-y-4 relative">

    <!-- FLOATING TOAST NOTIFICATION -->
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         x-cloak
         class="fixed top-6 right-6 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl text-[13px] font-medium border"
         :class="toast.type === 'error' ? 'bg-crit text-white border-crit' : 'bg-navy text-white border-navy2'">
      <span x-text="toast.type === 'error' ? '❌' : '🎉'"></span>
      <span x-text="toast.message"></span>
      <button @click="toast.show = false" class="ml-2 opacity-70 hover:opacity-100 font-bold">✕</button>
    </div>
    
    <div class="flex items-center justify-between flex-wrap gap-3">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-200v-80h80v-280q0-83 50-147.5T420-792v-28q0-25 17.5-42.5T480-880q25 0 42.5 17.5T540-820v28q80 20 130 84.5T720-560v280h80v80H160Zm320-300Zm0 420q-33 0-56.5-23.5T400-160h160q0 33-23.5 56.5T480-80ZM320-280h320v-280q0-66-47-113t-113-47q-66 0-113 47t-47 113v280Z"/></svg>
        </div>
        <div>
          <div class="font-display font-bold text-[15px] text-ink flex items-center gap-2">
            <span>Broadcast Task Baru</span>
            <span class="px-2.5 py-0.5 text-[11px] bg-amber-500 text-white font-mono font-bold rounded-full animate-pulse" x-text="`${broadcastList.length} Order Baru`"></span>
          </div>
          <p class="text-[12.5px] text-inksub mt-0.5">Tiket baru di-broadcast ke seluruh PIC yang sedang <strong>Online</strong> pada aplikasi ini. Klik <strong>Klaim Task</strong> untuk mengambil tiket ke tugas Anda!</p>
        </div>
      </div>

      <!-- FILTER PRIORITAS BROADCAST -->
      <div class="flex items-center gap-1.5 flex-wrap text-[11.5px]" x-show="broadcastList.length > 0">
        <button type="button" @click="broadcastPriorityFilter = 'all'"
                class="px-2.5 py-1 rounded-lg font-semibold transition border"
                :class="broadcastPriorityFilter === 'all' ? 'bg-navy text-white border-navy shadow-sm' : 'bg-surface text-inksub border-line hover:bg-base'">
          Semua (<span x-text="countBroadcastByPriority('all')"></span>)
        </button>
        <button type="button" @click="broadcastPriorityFilter = 'urgent'"
                class="px-2.5 py-1 rounded-lg font-semibold transition border inline-flex items-center gap-1.5"
                :class="broadcastPriorityFilter === 'urgent' ? 'bg-red-600 text-white border-red-600 shadow-sm' : 'bg-red-50 text-red-700 border-red-200 hover:bg-red-100'">
          <span class="w-1.5 h-1.5 rounded-full" :class="broadcastPriorityFilter === 'urgent' ? 'bg-white' : 'bg-red-500'"></span>
          <span>Urgent (<span x-text="countBroadcastByPriority('urgent')"></span>)</span>
        </button>
        <button type="button" @click="broadcastPriorityFilter = 'high'"
                class="px-2.5 py-1 rounded-lg font-semibold transition border inline-flex items-center gap-1.5"
                :class="broadcastPriorityFilter === 'high' ? 'bg-amber-500 text-white border-amber-500 shadow-sm' : 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100'">
          <span class="w-1.5 h-1.5 rounded-full" :class="broadcastPriorityFilter === 'high' ? 'bg-white' : 'bg-amber-500'"></span>
          <span>High (<span x-text="countBroadcastByPriority('high')"></span>)</span>
        </button>
        <button type="button" @click="broadcastPriorityFilter = 'medium'"
                class="px-2.5 py-1 rounded-lg font-semibold transition border inline-flex items-center gap-1.5"
                :class="broadcastPriorityFilter === 'medium' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100'">
          <span class="w-1.5 h-1.5 rounded-full" :class="broadcastPriorityFilter === 'medium' ? 'bg-white' : 'bg-blue-500'"></span>
          <span>Medium (<span x-text="countBroadcastByPriority('medium')"></span>)</span>
        </button>
        <button type="button" @click="broadcastPriorityFilter = 'low'"
                class="px-2.5 py-1 rounded-lg font-semibold transition border inline-flex items-center gap-1.5"
                :class="broadcastPriorityFilter === 'low' ? 'bg-gray-600 text-white border-gray-600 shadow-sm' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-200'">
          <span class="w-1.5 h-1.5 rounded-full" :class="broadcastPriorityFilter === 'low' ? 'bg-white' : 'bg-gray-400'"></span>
          <span>Low (<span x-text="countBroadcastByPriority('low')"></span>)</span>
        </button>
      </div>
    </div>

    <template x-if="filteredBroadcastList.length > 0">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-stretch gap-3.5 pt-1 max-h-[410px] overflow-y-auto pr-1.5 [scrollbar-width:thin] [scrollbar-color:#e2e8f0_transparent] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-gray-300">
        <template x-for="bt in filteredBroadcastList" :key="bt.id">
          <div class="bg-surface border border-amber-500/40 hover:border-amber-500 rounded-xl p-4 space-y-3 transition-colors duration-200 relative flex flex-col justify-between min-w-0">
            <div class="space-y-2 min-w-0">
              <div class="flex items-center justify-between gap-2 border-b border-line pb-2">
                <div class="flex items-center gap-2 min-w-0">
                  <span class="px-2 py-0.5 text-[10.5px] font-bold rounded bg-amber-500/20 text-amber-600 border border-amber-500/30 font-mono shrink-0" x-text="bt.ticket_number"></span>
                  <span class="text-[12px] font-bold text-ink truncate max-w-[120px]" x-text="bt.app ? bt.app.nama : 'Semua App'"></span>
                </div>
                <span class="text-[10.5px] px-2 py-0.5 rounded inline-flex items-center gap-1.5 shrink-0"
                      :class="getPriorityBadgeClass(bt.priority)">
                  <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="getPriorityDotClass(bt.priority)"></span>
                  <span x-text="(bt.priority || '').toUpperCase()"></span>
                </span>
              </div>

              <div class="space-y-1 min-w-0">
                <div class="text-[12.5px] font-medium text-ink line-clamp-2 leading-relaxed break-words [overflow-wrap:anywhere]" :title="bt.description" x-text="bt.description"></div>
                <div class="flex items-center gap-3 text-[11.5px] text-inksub pt-1 flex-wrap">
                  <span class="inline-flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-inksub">
                      <circle cx="12" cy="8" r="5"/>
                      <path d="M20 21a8 8 0 0 0-16 0"/>
                    </svg>
                    <span>Pelapor: <strong class="text-ink" x-text="bt.user ? bt.user.nama : 'Pelapor'"></strong></span>
                  </span>
                  <span class="inline-flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-inksub">
                      <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                      <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    <span><span x-text="bt.gedung || 'Gedung Pusat'"></span> (<span x-text="bt.lantai || 'Lantai 1'"></span>)</span>
                  </span>
                </div>
              </div>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-between gap-2 mt-2">
              <div class="flex items-start gap-1.5 text-[11px] text-inksub leading-tight">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-inksub mt-0.5">
                  <circle cx="12" cy="13" r="8"/>
                  <path d="M12 9v4l2.5 2.5M9 2h6M12 5V2"/>
                </svg>
                <div class="space-y-0.5">
                  <div>Target: <span class="text-ink font-medium" x-text="getBroadcastTargetLabel(bt)"></span></div>
                  <div>Batas SLA: <span class="text-ink font-mono font-medium" x-text="getBroadcastDeadlineLabel(bt)"></span></div>
                </div>
              </div>
              <button type="button" 
                      @click="claimTask(bt.id, bt.ticket_number)"
                      :disabled="isClaimingTask"
                      class="px-3.5 py-2 text-[12px] font-bold rounded-lg bg-amber-500 hover:bg-amber-600 text-white transition flex items-center gap-1.5 shrink-0 disabled:opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="24px" fill="#ffffff"><path d="m422-232 207-248H469l29-227-185 267h139l-30 208ZM320-80l40-280H160l360-520h80l-40 320h240L400-80h-80Zm151-390Z"/></svg>
                <span>KLAIM TASK</span>
              </button>
            </div>
          </div>
        </template>
      </div>
    </template>

    <template x-if="broadcastList.length > 0 && filteredBroadcastList.length === 0">
      <div class="p-4 text-center text-[12.5px] text-inksub bg-surface/80 rounded-xl border border-dashed border-amber-500/30">
        Tidak ada tiket broadcast dengan prioritas <strong class="uppercase" x-text="broadcastPriorityFilter"></strong>.
      </div>
    </template>

    <template x-if="broadcastList.length === 0">
      <div class="p-3.5 text-center text-[12.5px] text-inksub bg-surface/80 rounded-xl border border-dashed border-amber-500/30 flex items-center justify-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 -960 960 960" width="18px" fill="currentColor" class="text-amber-500 shrink-0"><path d="M480-520q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47Zm0-80q33 0 56.5-23.5T560-680q0-33-23.5-56.5T480-760q-33 0-56.5 23.5T400-680q0 33 23.5 56.5T480-600ZM280-120q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47Zm0-80q33 0 56.5-23.5T360-280q0-33-23.5-56.5T280-360q-33 0-56.5 23.5T200-280q0 33 23.5 56.5T280-200Zm400 80q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47Zm0-80q33 0 56.5-23.5T760-280q0-33-23.5-56.5T680-360q-33 0-56.5 23.5T600-280q0 33 23.5 56.5T680-200ZM480-680ZM280-280Zm400 0Z"/></svg>
        <span>Belum ada order broadcast tiket baru yang perlu diklaim di pool Anda saat ini.</span>
      </div>
    </template>
  </div>

  <!-- STAT CARDS (4 COLUMN GRID) -->
  <div class="grid grid-cols-4 gap-5">
    <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm hover:border-brand/30 transition">
      <div class="text-[13px] text-inksub font-medium">Ditugaskan ke Saya</div>
      <div class="font-display text-[32px] font-bold text-ink mt-2" x-text="assignedCount"></div>
    </div>

    <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm hover:border-brand/30 transition">
      <div class="text-[13px] text-inksub font-medium">Sedang Ditangani</div>
      <div class="font-display text-[32px] font-bold text-ink mt-2" x-text="handlingCount"></div>
    </div>

    <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm hover:border-warn/30 transition">
      <div class="text-[13px] text-inksub font-medium">Mendekati Batas SLA</div>
      <div class="font-display text-[32px] font-bold text-warn mt-2" x-text="nearSlaCount"></div>
    </div>

    <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm hover:border-success/30 transition">
      <div class="text-[13px] text-inksub font-medium">Selesai Hari Ini</div>
      <div class="font-display text-[32px] font-bold text-success mt-2" x-text="completedTodayCount"></div>
    </div>
  </div>

  <!-- TABLE CARD: TIKET DITUGASKAN KE SAYA -->
  <div class="bg-surface border border-line rounded-2xl p-6 shadow-sm">
    <div class="flex items-center justify-between pb-4 mb-4 border-b border-line/60">
      <h2 class="font-display text-[16px] font-semibold text-ink">Tiket Ditugaskan ke Saya</h2>
      <span class="text-[13px] font-mono text-inksub" x-text="`${myTickets.length} tiket`"></span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-[13px]">
        <thead>
          <tr class="text-left text-inksub text-[11.5px] uppercase tracking-wider border-b border-line">
            <th class="pb-3 font-semibold">NO. TIKET</th>
            <th class="pb-3 font-semibold">DESKRIPSI</th>
            <th class="pb-3 font-semibold">PRIORITAS</th>
            <th class="pb-3 font-semibold">STATUS</th>
            <th class="pb-3 font-semibold">SLA</th>
            <th class="pb-3 font-semibold text-right">ACTION</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line/60">
          <template x-for="ticket in myTickets" :key="ticket.id">
            <tr class="hover:bg-base/50 transition">
              <td class="py-3.5 font-mono text-[12.5px] font-bold text-brand" x-text="ticket.ticket_number"></td>
              <td class="py-3.5 text-ink max-w-[320px]">
                <div class="font-medium text-[13px] text-ink truncate" x-text="ticket.description"></div>
                <div class="text-[11.5px] text-inksub" x-text="ticket.app ? ticket.app.nama : ''"></div>
              </td>

              <td class="py-3.5">
                <span class="px-2.5 py-1 rounded-full text-[11.5px] capitalize"
                      :class="getPriorityBadgeClass(ticket.priority)"
                      x-text="ticket.priority"></span>
              </td>

              <td class="py-3.5">
                <span class="px-2.5 py-1 rounded-full text-[11.5px] capitalize"
                      :class="getStatusBadgeClass(ticket.status)"
                      x-text="ticket.status"></span>
              </td>

              <td class="py-3.5">
                <span :class="ticket.sla_color || 'text-inksub'" class="text-[12.5px]" x-text="ticket.sla_label || 'No SLA'"></span>
              </td>

              <td class="py-3.5 text-right">
                <a :href="`/tickets?open_workspace=${ticket.ticket_number}`" class="text-brand font-semibold text-[13px] hover:underline"
                   x-text="['open', 'pending'].includes((ticket.status || '').toLowerCase()) ? 'Tangani' : 'Buka'"></a>
              </td>
            </tr>
          </template>
          <tr x-show="myTickets.length === 0">
            <td colspan="6" class="py-10 text-center text-inksub text-[13px]">Belum ada tiket yang ditugaskan ke Anda.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</div>
@else
<!-- DASHBOARD ADMINISTRATOR & SUPERVISI (EXISTING) -->
<div class="space-y-6">

  <!-- HEADER TITLE & DATE FILTER -->
  <div class="flex items-end justify-between">
    <div>
      <h1 class="font-display text-[22px] font-semibold text-ink">Dashboard Tiket</h1>
      <p class="text-[13px] text-inksub mt-0.5">Ringkasan status tiket dan kepatuhan SLA hari ini</p>
    </div>

    <div x-data="{ open:false, val:'7 hari terakhir' }" class="relative">
      <button @click="open=!open" class="flex items-center gap-2 text-[13px] bg-surface border border-line rounded-lg px-3.5 py-2 hover:border-inksub/40">
        <span x-text="val"></span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
      </button>
      <div x-show="open" @click.outside="open=false" x-cloak class="absolute right-0 mt-1.5 w-40 bg-surface border border-line rounded-lg shadow-lg text-[13px] py-1 z-10">
        <div @click="val='Hari ini'; open=false" class="px-3.5 py-2 hover:bg-base cursor-pointer">Hari ini</div>
        <div @click="val='7 hari terakhir'; open=false" class="px-3.5 py-2 hover:bg-base cursor-pointer">7 hari terakhir</div>
        <div @click="val='30 hari terakhir'; open=false" class="px-3.5 py-2 hover:bg-base cursor-pointer">30 hari terakhir</div>
      </div>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="grid grid-cols-4 gap-5">
    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="text-[12.5px] text-inksub">Tiket Aktif</div>
      <div class="font-display text-[28px] font-semibold mt-1.5">{{ $totalActive }}</div>
      <div class="text-[12px] text-success mt-1.5 flex items-center gap-1">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m18 15-6-6-6 6"/></svg>
        4 tiket baru vs kemarin
      </div>
    </div>

    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="text-[12.5px] text-inksub">Status Open</div>
      <div class="font-display text-[28px] font-semibold mt-1.5">{{ $totalOpen }}</div>
      <div class="text-[12px] text-inksub mt-1.5">Menunggu penanganan PIC</div>
    </div>

    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="text-[12.5px] text-inksub">Melewati SLA</div>
      <div class="font-display text-[28px] font-semibold mt-1.5 text-crit">{{ $slaBreached }}</div>
      <div class="text-[12px] text-crit mt-1.5 flex items-center gap-1">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m18 9-6 6-6-6"/></svg>
        Butuh eskalasi segera
      </div>
    </div>

    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="text-[12.5px] text-inksub">Rata-rata Waktu Selesai</div>
      <div class="font-display text-[28px] font-semibold mt-1.5">{{ $avgCompletionHours }}<span class="text-[15px] text-inksub font-body font-normal"> jam</span></div>
      <div class="text-[12px] text-success mt-1.5">Lebih cepat 12% dari target</div>
    </div>
  </div>

  <div class="grid grid-cols-5 gap-5">

    <!-- SLA BREAKDOWN -->
    <div class="col-span-2 bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-display font-semibold text-[15px]">Status SLA per Prioritas</h2>
      </div>
      <div class="space-y-4">
        @foreach($slaBreakdown as $sla)
        <div>
          <div class="flex justify-between text-[12.5px] mb-1.5">
            <span class="font-medium">{{ $sla['priority'] }}</span>
            <span class="text-inksub">{{ $sla['compliant'] }} dari {{ $sla['total'] }} tiket dalam batas waktu</span>
          </div>
          <div class="h-2 rounded-full bg-base overflow-hidden">
            @php
              $bgColor = $sla['priority'] === 'Urgent' ? 'bg-crit' : ($sla['priority'] === 'High' ? 'bg-warn' : ($sla['priority'] === 'Medium' ? 'bg-brand' : 'bg-success'));
            @endphp
            <div class="h-full {{ $bgColor }} rounded-full" style="width: {{ $sla['percentage'] }}%"></div>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <!-- RECENT TICKETS TABLE -->
    <div class="col-span-3 bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-display font-semibold text-[15px]">Tiket Terbaru</h2>
        <a href="{{ route('tickets.index') }}" class="text-[12.5px] text-brand font-medium hover:underline">Lihat semua</a>
      </div>
      <table class="w-full text-[13px]">
        <thead>
          <tr class="text-left text-inksub text-[11.5px] uppercase tracking-wide border-b border-line">
            <th class="pb-2 font-medium">Tiket</th>
            <th class="pb-2 font-medium">Apps</th>
            <th class="pb-2 font-medium">Prioritas</th>
            <th class="pb-2 font-medium">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          @forelse($recentTickets as $ticket)
          <tr class="hover:bg-base/60 transition cursor-pointer" onclick="window.location.href='{{ route('tickets.index') }}'">
            <td class="py-2.5">
              <span class="font-mono text-[12px] font-semibold text-brand">{{ $ticket->ticket_number }}</span>
              <div class="text-inksub text-[12px] truncate max-w-[180px]">{{ $ticket->description }}</div>
            </td>
            <td class="py-2.5 text-inksub">{{ $ticket->app->nama ?? '-' }}</td>
            <td class="py-2.5">
              @php
                $priClass = match(strtolower($ticket->priority)) {
                  'urgent' => 'bg-critsoft text-crit',
                  'high' => 'bg-warnsoft text-warn',
                  'medium' => 'bg-brandsoft text-brand',
                  'low' => 'bg-successsoft text-success',
                  default => 'bg-base text-inksub',
                };
              @endphp
              <span class="px-2 py-0.5 rounded-full text-[11.5px] font-medium capitalize {{ $priClass }}">{{ $ticket->priority }}</span>
            </td>
            <td class="py-2.5">
              @php
                $statClass = match(strtolower($ticket->status)) {
                  'open' => 'bg-brandsoft text-brand',
                  'pending' => 'bg-warnsoft text-warn',
                  'resolved' => 'bg-successsoft text-success',
                  'escalated' => 'bg-critsoft text-crit',
                  'closed' => 'bg-base text-inksub',
                  'reopen' => 'bg-warnsoft text-warn',
                  default => 'bg-base text-inksub',
                };
              @endphp
              <span class="px-2 py-0.5 rounded-full text-[11.5px] capitalize {{ $statClass }}">{{ $ticket->status }}</span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="4" class="py-4 text-center text-inksub">Belum ada tiket terbaru.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="grid grid-cols-5 gap-5">
    <!-- TICKET PER CATEGORY BAR CHART -->
    <div class="col-span-3 bg-surface border border-line rounded-xl p-5 shadow-sm min-w-0 overflow-hidden">
      <div class="flex items-center justify-between mb-2">
        <div>
          <h2 class="font-display font-semibold text-[15px] text-ink">Tiket per Kategori (7 hari)</h2>
          <p class="text-[12px] text-inksub mt-0.5">Distribusi laporan kendala berdasarkan jenis kategori masalah (geser ke samping)</p>
        </div>
        <span class="text-[11.5px] font-medium text-brand bg-brandsoft px-2.5 py-1 rounded-full shrink-0">Grafik Batang</span>
      </div>

      <!-- VISUAL BAR CHART CONTAINER (HORIZONTAL SCROLLABLE) -->
      <div class="pt-8 pb-2 overflow-x-auto">
        <div class="flex items-end gap-4 h-44 px-2 border-b border-line pb-2 min-w-max">
          @foreach($categories as $cat)
          @php
            $count = $cat->tickets_count ?? 0;
            $percent = $maxCategoryCount > 0 ? max(round(($count / $maxCategoryCount) * 100), 10) : 10;
          @endphp
          <div class="flex flex-col items-center h-full justify-end w-24 shrink-0 group relative">
            <!-- TOOLTIP ON HOVER -->
            <div class="opacity-0 group-hover:opacity-100 transition-opacity absolute -top-7 bg-navy text-white text-[11px] font-medium px-2.5 py-1 rounded-md shadow-lg pointer-events-none whitespace-nowrap z-20">
              {{ $cat->nama }}: <strong>{{ $count }} tiket</strong>
            </div>

            <!-- NUMBER BADGE ABOVE BAR -->
            <span class="text-[12px] font-bold text-brand mb-1.5 font-mono transition-transform group-hover:-translate-y-0.5">{{ $count }}</span>

            <!-- BAR TRACK CONTAINER & FILL -->
            <div class="w-11 h-32 bg-base rounded-t-lg relative overflow-hidden flex items-end border border-line/60">
              <div class="w-full bg-gradient-to-t from-brand via-brand/90 to-navy group-hover:from-brand group-hover:to-brand transition-all duration-500 rounded-t-lg shadow-sm"
                   style="height: {{ $percent }}%;"></div>
            </div>

            <!-- CATEGORY NAME LABEL -->
            <span class="text-[11.5px] font-medium text-inksub text-center truncate w-full mt-2.5 px-1 group-hover:text-brand transition-colors" title="{{ $cat->nama }}">
              {{ $cat->nama }}
            </span>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- PIC WORKLOAD -->
    <div class="col-span-2 bg-surface border border-line rounded-xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="font-display font-semibold text-[15px] text-ink">Beban Kerja PIC</h2>
          <p class="text-[12px] text-inksub mt-0.5">Jumlah tiket aktif & status keaktifan per teknisi</p>
        </div>
        <span class="text-[11.5px] font-medium text-inksub font-mono">{{ $picWorkload->count() }} PIC</span>
      </div>
      <div class="space-y-2.5 max-h-[220px] overflow-y-auto pr-1">
        @forelse($picWorkload as $pic)
        <div class="flex items-center justify-between p-2.5 bg-base/50 rounded-lg hover:bg-base transition border border-transparent hover:border-line">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="relative shrink-0">
              <div class="w-8 h-8 rounded-full bg-brand/15 text-brand flex items-center justify-center text-[12px] font-semibold">
                {{ strtoupper(substr($pic->user->nama ?? 'P', 0, 2)) }}
              </div>
              <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border border-surface {{ $pic->user?->is_online ? 'bg-success' : 'bg-inksub' }}" title="{{ $pic->user?->is_online ? 'Online — Siap Terima Tiket' : 'Offline / Istirahat' }}"></span>
            </div>
            <div class="min-w-0 leading-tight">
              <div class="text-[13px] font-medium text-ink truncate flex items-center gap-1.5">
                <span>{{ $pic->user->nama ?? 'PIC' }}</span>
                <span class="text-[9.5px] font-semibold px-1.5 py-0.2 rounded {{ $pic->user?->is_online ? 'bg-successsoft text-success' : 'bg-base text-inksub border border-line' }}">
                  {{ $pic->user?->is_online ? 'Online' : 'Offline' }}
                </span>
              </div>
              <div class="text-[11px] text-inksub truncate">{{ $pic->app->nama ?? 'Semua Apps' }}</div>
            </div>
          </div>
          <span class="text-[12px] font-semibold text-brand bg-brandsoft px-2.5 py-1 rounded-full shrink-0 font-mono">{{ $pic->tickets_count ?? 0 }} tiket</span>
        </div>
        @empty
        <div class="py-6 text-center text-inksub text-[13px]">Belum ada data beban kerja PIC.</div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- SECTION: DETAIL REPORT TIKET PER APLIKASI (OPEN & CLOSED) -->
  <div class="bg-surface border border-line rounded-xl p-5 shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
      <div>
        <h2 class="font-display font-semibold text-[15px] text-ink">Detail Report Tiket per Aplikasi</h2>
        <p class="text-[12px] text-inksub mt-0.5">Jumlah tiket berstatus Open dan Closed pada masing-masing aplikasi</p>
      </div>
      <div class="flex items-center gap-2 text-[11.5px] font-semibold">
        <span class="px-2.5 py-1 rounded-full bg-brandsoft text-brand font-mono whitespace-nowrap">
          Open: {{ number_format($appTicketReports->sum('open_tickets_count'), 0, ',', '.') }}
        </span>
        <span class="px-2.5 py-1 rounded-full bg-successsoft text-success font-mono whitespace-nowrap">
          Closed: {{ number_format($appTicketReports->sum('closed_tickets_count'), 0, ',', '.') }}
        </span>
        <span class="px-2.5 py-1 rounded-full bg-base border border-line text-ink font-mono whitespace-nowrap">
          Total: {{ number_format($appTicketReports->sum('total_tickets_count'), 0, ',', '.') }}
        </span>
      </div>
    </div>

    <div class="overflow-x-auto max-h-[320px] overflow-y-auto pr-1 [scrollbar-width:thin] [scrollbar-color:#e2e8f0_transparent] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full">
      <table class="w-full text-[13px] text-left">
        <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub sticky top-0 z-10">
          <tr>
            <th class="px-4 py-2.5 font-medium text-center w-12">No.</th>
            <th class="px-4 py-2.5 font-medium">Nama Aplikasi</th>
            <th class="px-4 py-2.5 font-medium text-center">Open</th>
            <th class="px-4 py-2.5 font-medium text-center">Proses / Lainnya</th>
            <th class="px-4 py-2.5 font-medium text-center">Closed</th>
            <th class="px-4 py-2.5 font-medium text-center">Total Tiket</th>
            <th class="px-4 py-2.5 font-medium min-w-[150px]">Tingkat Selesai (Closed)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          @forelse($appTicketReports as $appRep)
          @php
            $tot = (int) $appRep->total_tickets_count;
            $opn = (int) $appRep->open_tickets_count;
            $prc = (int) $appRep->process_tickets_count;
            $cls = (int) $appRep->closed_tickets_count;
            $pct = $tot > 0 ? round(($cls / $tot) * 100) : 0;
          @endphp
          <tr class="hover:bg-base/50 transition">
            <td class="px-4 py-2.5 text-center text-inksub font-mono text-[12px]">{{ $loop->iteration }}</td>
            <td class="px-4 py-2.5">
              <a href="{{ route('tickets.index', ['app_id' => $appRep->id]) }}" class="font-semibold text-ink hover:text-brand transition">
                {{ $appRep->nama }}
              </a>
            </td>

            <td class="px-4 py-2.5 text-center whitespace-nowrap">
              <span class="inline-flex items-center justify-center min-w-[36px] px-2.5 py-0.5 rounded-full text-[12px] font-bold font-mono {{ $opn > 0 ? 'bg-brandsoft text-brand' : 'bg-base text-inksub' }}">
                {{ number_format($opn, 0, ',', '.') }}
              </span>
            </td>

            <td class="px-4 py-2.5 text-center whitespace-nowrap">
              <span class="inline-flex items-center justify-center min-w-[36px] px-2.5 py-0.5 rounded-full text-[12px] font-semibold font-mono {{ $prc > 0 ? 'bg-warnsoft text-warn' : 'bg-base text-inksub' }}">
                {{ number_format($prc, 0, ',', '.') }}
              </span>
            </td>

            <td class="px-4 py-2.5 text-center whitespace-nowrap">
              <span class="inline-flex items-center justify-center min-w-[36px] px-2.5 py-0.5 rounded-full text-[12px] font-bold font-mono {{ $cls > 0 ? 'bg-successsoft text-success' : 'bg-base text-inksub' }}">
                {{ number_format($cls, 0, ',', '.') }}
              </span>
            </td>
            
            <td class="px-4 py-2.5 text-center font-mono font-bold text-ink whitespace-nowrap">{{ number_format($tot, 0, ',', '.') }}</td>
            <td class="px-4 py-2.5">
              <div class="flex items-center gap-2">
                <div class="flex-1 h-2 bg-base rounded-full overflow-hidden">
                  <div class="h-full bg-success rounded-full transition-all" style="width: {{ $pct }}%"></div>
                </div>
                <span class="text-[11.5px] font-mono text-inksub w-9 text-right">{{ $pct }}%</span>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="px-4 py-6 text-center text-inksub">Belum ada data aplikasi.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- SECTION: RATING KEPUASAN PER APLIKASI & PER TIKET (ADMIN & SUPERVISI) -->
  <div class="space-y-5">
    <!-- PANEL 1: RATING PER APLIKASI (3 KOLOM) -->
    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm flex flex-col">
      <div class="flex items-center justify-between gap-3 mb-3.5">
        <div>
          <h2 class="font-display font-semibold text-[15px] text-ink">Rating per Aplikasi</h2>
          <p class="text-[12px] text-inksub mt-0.5">Rata-rata rating dari seluruh tiket yang ditangani</p>
        </div>
        @php
          $ratedAppsOnly = $appRatings->where('rated_count', '>', 0);
          $overallAppAvg = $ratedAppsOnly->count() > 0 ? round($ratedAppsOnly->avg('avg_rating'), 1) : null;
        @endphp
        @if($overallAppAvg !== null)
        <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[12px] font-bold flex items-center gap-1 shrink-0">
          <span>★</span>
          <span>{{ number_format($overallAppAvg, 1) }}</span>
        </span>
        @else
        <span class="px-2.5 py-1 rounded-full bg-base text-inksub text-[11.5px] font-medium shrink-0">Belum ada rating</span>
        @endif
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 max-h-[260px] overflow-y-auto pr-1.5 [scrollbar-width:thin] [scrollbar-color:#e2e8f0_transparent] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-gray-300">
        @forelse($appRatings as $appRate)
        <div class="h-full min-w-0 flex items-center justify-between p-3 bg-base/50 rounded-xl border border-line/60 hover:border-amber-300/80 transition gap-3">
          <div class="min-w-0">
            <div class="font-semibold text-[13px] text-ink line-clamp-2 leading-snug" title="{{ $appRate['nama'] }}">{{ $appRate['nama'] }}</div>
            <div class="text-[11.5px] text-inksub mt-1">
              {{ number_format($appRate['total_tickets'], 0, ',', '.') }} tiket ditangani • <strong class="text-ink">{{ number_format($appRate['rated_count'], 0, ',', '.') }}</strong> dirating
            </div>
          </div>

          <div class="text-right shrink-0">
            @if($appRate['avg_rating'] !== null)
              <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 font-bold text-[12.5px]">
                <span class="text-amber-500">★</span>
                <span>{{ number_format($appRate['avg_rating'], 1) }}</span>
                <span class="text-[10.5px] font-normal text-amber-600/80">/ 5</span>
              </div>
            @else
              <span class="text-[12px] text-gray-400 italic">Belum ada</span>
            @endif
          </div>
        </div>
        @empty
        <div class="col-span-3 py-8 text-center text-inksub text-[13px]">Belum ada data aplikasi.</div>
        @endforelse
      </div>
    </div>

    <!-- PANEL 2: RATING PER TIKET (3 KOLOM, HANYA TIKET YANG SUDAH DIRATING) -->
    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm flex flex-col">
      <div class="flex items-center justify-between gap-3 mb-3.5">
        <div>
          <h2 class="font-display font-semibold text-[15px] text-ink">Rating per Tiket</h2>
          <p class="text-[12px] text-inksub mt-0.5">Daftar tiket yang telah diberi rating & ulasan oleh pelapor (30 hari terakhir)</p>
        </div>
        <span class="text-[11.5px] font-semibold text-brand bg-brandsoft px-2.5 py-1 rounded-full shrink-0 font-mono">
          {{ $ratedTickets->count() }} Tiket Dirating
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-stretch gap-3 max-h-[280px] overflow-y-auto pr-1.5 [scrollbar-width:thin] [scrollbar-color:#e2e8f0_transparent] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-gray-300">
        @forelse($ratedTickets as $rt)
        <div class="h-full min-w-0 p-3 bg-base/50 rounded-xl border border-line/60 hover:border-brand/30 transition flex flex-col justify-between gap-2.5">
          <div class="space-y-2 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <a href="{{ route('tickets.index', ['search' => $rt->ticket_number]) }}" class="font-mono text-[12px] font-bold text-brand hover:underline block">
                  {{ $rt->ticket_number }}
                </a>
                <div class="flex items-center gap-1.5 text-[12px] text-inksub mt-0.5 min-w-0">
                  <span class="font-semibold text-ink truncate">{{ $rt->app->nama ?? '-' }}</span>
                  <span class="shrink-0">•</span>
                  <span class="truncate">{{ $rt->user->nama ?? 'Pelapor' }}</span>
                </div>
              </div>
              <div class="flex items-center gap-1 shrink-0 pt-0.5">
                <div class="flex items-center text-[12px] tracking-tight" title="Rating {{ $rt->feedback->rating }}/5">
                  @for($i = 1; $i <= 5; $i++)
                    <span class="{{ $i <= (int)$rt->feedback->rating ? 'text-amber-400' : 'text-gray-300' }}">★</span>
                  @endfor
                </div>
                <span class="text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded font-mono">
                  {{ $rt->feedback->rating }}/5
                </span>
              </div>
            </div>

            @if(!empty($rt->feedback->comment))
            <p class="text-[12px] text-ink bg-surface border border-line/70 rounded-lg px-2.5 py-1.5 italic leading-relaxed line-clamp-2 overflow-hidden break-words [overflow-wrap:anywhere]" title="{{ $rt->feedback->comment }}">
              "{{ $rt->feedback->comment }}"
            </p>
            @endif
          </div>

          <div class="mt-auto flex items-center justify-between gap-2 text-[11px] text-inksub pt-2 border-t border-line/50">
            <span class="truncate">PIC: <strong class="text-ink">{{ $rt->pic?->user?->nama ?? '-' }}</strong></span>
            <span class="font-mono shrink-0">{{ $rt->feedback->created_at ? $rt->feedback->created_at->format('d M Y, H:i') : '' }}</span>
          </div>
        </div>
        @empty
        <div class="col-span-3 py-10 text-center text-inksub text-[13px]">Belum ada tiket yang diberi rating oleh pelapor.</div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- SECTION: AKUN PETUGAS AKTIF & LOGIN TERAKHIR (HANYA DITAMPILKAN UNTUK ROLE ADMIN) -->
  @if(auth()->user()?->role === 'admin')
  <div class="bg-surface border border-line rounded-xl p-5 shadow-sm space-y-4">
    <div class="flex items-center justify-between border-b border-line pb-3">
      <div>
        <h2 class="font-display font-semibold text-[15px] text-ink">Monitoring Pengguna & Petugas Online</h2>
        <p class="text-[12px] text-inksub mt-0.5">Daftar Admin, Supervisi, PIC, dan User (Pelapor) yang sedang online saat ini</p>
      </div>
      @php
        $picOnlineCount = $activeOfficers->where('role', 'pic')->count();
        $totalOnlineCount = $activeOfficers->count();
      @endphp
      <span class="text-[11.5px] font-medium text-success bg-successsoft px-2.5 py-1 rounded-full flex items-center gap-1.5 font-semibold">
        <span class="w-1.5 h-1.5 rounded-full bg-success inline-block animate-pulse"></span> {{ $totalOnlineCount }} Online ({{ $picOnlineCount }} PIC)
      </span>
    </div>

    <div class="grid grid-cols-3 gap-3">
      @forelse($activeOfficers as $officer)
      <div class="p-3 bg-base/60 rounded-lg border border-line/60 flex items-center justify-between hover:border-brand/40 transition">
        <div class="flex items-center gap-3 min-w-0">
          <div class="relative shrink-0">
            <div class="w-9 h-9 rounded-full bg-brand/15 text-brand flex items-center justify-center font-semibold text-[12px]">
              {{ strtoupper(substr($officer->nama, 0, 2)) }}
            </div>
            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-success border-2 border-surface rounded-full" title="Online"></span>
          </div>
          <div class="min-w-0">
            <div class="font-medium text-[13px] text-ink truncate flex items-center gap-1.5">
              <span class="truncate">{{ $officer->nama }}</span>
              <span class="text-[9.5px] font-semibold px-1.5 py-0.2 rounded-full shrink-0 bg-successsoft text-success">
                Online
              </span>
            </div>
            <div class="text-[11.5px] text-inksub font-mono truncate">{{ $officer->email ?? 'No email' }}</div>
          </div>
        </div>
        <div class="text-right shrink-0">
          <span class="px-2 py-0.5 text-[10.5px] font-semibold rounded-full uppercase block w-fit ml-auto mb-1
            {{ $officer->role === 'admin' ? 'bg-critsoft text-crit' : '' }}
            {{ $officer->role === 'pic' ? 'bg-brandsoft text-brand' : '' }}
            {{ $officer->role === 'supervisi' ? 'bg-warnsoft text-warn' : '' }}
            {{ $officer->role === 'user' ? 'bg-navy/10 text-navy' : '' }}">
            {{ $officer->role }}
          </span>
          <span class="text-[11px] text-inksub font-mono block">
            {{ $officer->last_login_at ? $officer->last_login_at->format('d M, H:i') : 'Aktif' }}
          </span>
        </div>
      </div>
      @empty
      <div class="col-span-3 py-6 text-center text-inksub text-[13px]">Saat ini tidak ada pengguna atau petugas yang sedang online.</div>
      @endforelse
    </div>
  </div>
  @endif

</div>
@endif
@endsection

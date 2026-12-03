<!-- TOPBAR STICKY -->
<header class="h-16 shrink-0 bg-surface border-b border-line flex items-center justify-between px-7 sticky top-0 z-10">
  <form action="{{ route('tickets.index') }}" method="GET" class="relative w-80">
    <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor tiket..." class="w-full pl-9 pr-3 py-2 text-[13px] bg-base rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30">
  </form>
  <div class="flex items-center gap-4">
    @if(auth()->check() && auth()->user()->role === 'admin')
    @php
        $portalSetting = \App\Models\PortalSetting::current();
        $portalAvail = $portalSetting->evaluateAvailability();
    @endphp
    <!-- KONTROL PORTAL PUBLIK & JAM KERJA (KHUSUS ADMIN) -->
    <div x-data="{
        open: false,
        saving: false,
        errorMsg: '',
        portalEnabled: {{ $portalSetting->portal_enabled ? 'true' : 'false' }},
        workHoursEnabled: {{ $portalSetting->work_hours_enabled ? 'true' : 'false' }},
        workStart: '{{ $portalSetting->work_start_time }}',
        workEnd: '{{ $portalSetting->work_end_time }}',
        operationalDays: {{ json_encode($portalSetting->getResolvedSchedule()) }},
        closedMessage: {{ json_encode($portalSetting->closed_message ?? '') }},
        isCurrentlyOpen: {{ $portalAvail['is_open'] ? 'true' : 'false' }},
        statusTitle: {{ json_encode($portalAvail['title']) }},
        applyDefaultHoursToAll() {
            const s = this.operationalDays['1']?.start || this.workStart || '08:00';
            const e = this.operationalDays['1']?.end || this.workEnd || '17:00';
            Object.keys(this.operationalDays).forEach(k => {
                this.operationalDays[k].start = s;
                this.operationalDays[k].end = e;
            });
        },
        async saveSettings(toggleMaster = false, closeOnSuccess = false) {
            if (this.saving) return;
            this.errorMsg = '';
            if (toggleMaster) {
                this.portalEnabled = !this.portalEnabled;
            }
            this.saving = true;
            try {
                const res = await fetch('{{ route('admin.portal-setting.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        portal_enabled: this.portalEnabled,
                        work_hours_enabled: this.workHoursEnabled,
                        work_start_time: this.operationalDays['1']?.start || this.workStart,
                        work_end_time: this.operationalDays['1']?.end || this.workEnd,
                        operational_days: this.operationalDays,
                        closed_message: this.closedMessage
                    })
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    if (data.availability) {
                        this.isCurrentlyOpen = !!data.availability.is_open;
                        this.statusTitle = data.availability.title || '';
                    }
                    if (closeOnSuccess) this.open = false;
                } else {
                    this.errorMsg = data.message || 'Gagal menyimpan pengaturan.';
                }
            } catch (e) {
                console.error(e);
                this.errorMsg = 'Terjadi kesalahan koneksi saat menyimpan.';
            } finally {
                this.saving = false;
            }
        }
    }" class="relative flex items-center gap-1.5">
      <!-- BUTTON ON / OFF PORTAL PUBLIK -->
      <button type="button"
              @click="saveSettings(true)"
              :disabled="saving"
              :title="portalEnabled ? 'Klik untuk mematikan Portal Publik (Hari Libur)' : 'Klik untuk mengaktifkan Portal Publik'"
              class="flex items-center gap-2 text-[12px] font-semibold px-3 py-1.5 rounded-lg border transition shadow-sm"
              :class="portalEnabled
                ? (isCurrentlyOpen ? 'bg-successsoft/60 text-success border-success/30 hover:bg-successsoft' : 'bg-warnsoft/70 text-warn border-warn/30 hover:bg-warnsoft')
                : 'bg-critsoft text-crit border-crit/30 hover:bg-critsoft/80'">
        <span class="w-2 h-2 rounded-full"
              :class="portalEnabled ? (isCurrentlyOpen ? 'bg-success animate-pulse' : 'bg-warn') : 'bg-crit'"></span>
        <span x-text="portalEnabled ? 'Portal: ON' : 'Portal: OFF (Libur)'"></span>
      </button>

      <!-- TOMBOL PENGATURAN JAM KERJA & WEEKEND -->
      <button type="button"
              @click="open = !open"
              class="p-1.5 rounded-lg border border-line bg-surface hover:bg-base text-inksub hover:text-ink transition shadow-sm"
              title="Pengaturan Hari Kerja, Jam Kerja & Weekend">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
      </button>

      <!-- DROPDOWN PANEL PENGATURAN JAM KERJA -->
      <div x-show="open" @click.outside="open = false" x-cloak
           class="absolute right-0 top-full mt-2 w-[420px] max-w-[92vw] bg-surface border border-line rounded-2xl shadow-2xl p-4 space-y-3 z-40 text-[12.5px]">
        <div class="flex items-center justify-between border-b border-line pb-2.5">
          <div>
            <div class="font-display font-bold text-[13.5px] text-ink">Operasional Portal Publik</div>
            <div class="text-[11px] font-medium" :class="isCurrentlyOpen ? 'text-success' : 'text-crit'" x-text="statusTitle"></div>
          </div>
          <button type="button" @click="open = false" class="text-inksub hover:text-ink text-xs font-bold">✕</button>
        </div>

        <label class="flex items-center justify-between gap-2 cursor-pointer p-2 rounded-xl bg-base/70 border border-line">
          <div>
            <div class="font-semibold text-ink">Status Portal (ON / OFF)</div>
            <div class="text-[11px] text-inksub">Matikan saat hari libur nasional / cuti bersama</div>
          </div>
          <input type="checkbox" x-model="portalEnabled" class="w-4 h-4 rounded text-brand focus:ring-brand">
        </label>

        <div class="space-y-2 pt-1">
          <div class="flex items-center justify-between gap-2">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" x-model="workHoursEnabled" class="w-4 h-4 rounded text-brand focus:ring-brand">
              <span class="font-semibold text-ink">Jadwal Operasional (Senin–Minggu)</span>
            </label>
            <button type="button" x-show="workHoursEnabled" @click="applyDefaultHoursToAll()"
                    class="text-[11px] font-semibold text-brand hover:underline"
                    title="Salin jam kerja Senin ke semua hari">
              Samakan Jam
            </button>
          </div>

          <div x-show="workHoursEnabled" class="space-y-1.5 max-h-60 overflow-y-auto pr-0.5">
            <template x-for="iso in ['1','2','3','4','5','6','7']" :key="iso">
              <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg border border-line bg-base/50"
                   :class="operationalDays[iso].enabled ? '' : 'opacity-60'">
                <label class="flex items-center gap-2 cursor-pointer min-w-[95px]">
                  <input type="checkbox" x-model="operationalDays[iso].enabled" class="w-4 h-4 rounded text-brand focus:ring-brand">
                  <span class="font-medium text-ink text-[12px]" x-text="operationalDays[iso].label"></span>
                </label>
                <div class="flex items-center gap-1.5">
                  <input type="time" x-model="operationalDays[iso].start" :disabled="!operationalDays[iso].enabled"
                         class="px-2 py-1 text-[11.5px] bg-surface border border-line rounded-md disabled:bg-base">
                  <span class="text-inksub text-[11px]">–</span>
                  <input type="time" x-model="operationalDays[iso].end" :disabled="!operationalDays[iso].enabled"
                         class="px-2 py-1 text-[11.5px] bg-surface border border-line rounded-md disabled:bg-base">
                </div>
              </div>
            </template>
          </div>
        </div>

        <div>
          <label class="block text-[11px] text-inksub mb-1">Pesan Keterangan Libur (Opsional)</label>
          <textarea x-model="closedMessage" rows="2" placeholder="Contoh: Portal tutup sementara karena Hari Libur Nasional..." class="w-full px-2.5 py-1.5 text-[12px] bg-base border border-line rounded-lg resize-none"></textarea>
        </div>

        <div x-show="errorMsg" x-text="errorMsg" class="text-[11.5px] text-crit bg-critsoft/60 border border-crit/30 rounded-lg px-2.5 py-1.5"></div>

        <button type="button" @click="saveSettings(false, true)" :disabled="saving"
                class="w-full py-2 bg-brand hover:bg-brand/90 text-white font-semibold rounded-xl transition text-[12.5px]">
          <span x-text="saving ? 'Menyimpan...' : 'Simpan Pengaturan'"></span>
        </button>
      </div>
    </div>
    @endif

    @if(auth()->check() && auth()->user()->role === 'pic')
    <!-- STATUS TOGGLE DROPDOWN KHUSUS PETUGAS PIC -->
    <div x-data="{
        online: {{ auth()->user()->is_online ? 'true' : 'false' }},
        open: false,
        async toggle(val) {
            this.online = val;
            this.open = false;
            try {
                const res = await fetch('{{ route('profile.toggle-online') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
    @endif

    <div class="w-px h-6 bg-line"></div>
    <span class="text-[13px] text-inksub font-medium">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</span>
  </div>
</header>

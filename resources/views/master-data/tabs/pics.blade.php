<!-- TAB 7: PIC (TABLE LIST WITH SEQUENTIAL NUMBERS) -->
<div x-show="activeTab === 'pics'" x-cloak class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Person in Charge (PIC)</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Teknisi penanggung jawab per aplikasi</p>
        </div>
        <div class="flex items-center gap-2.5">
            <div class="relative">
                <input type="text" x-model="picSearch" placeholder="Cari PIC atau aplikasi..." class="pl-8 pr-3 py-2 text-[12.5px] bg-surface rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30 w-full sm:w-56">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 text-inksub" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <button @click="openAddModal('pic')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm whitespace-nowrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Tambah PIC
            </button>
        </div>
    </div>
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-4 py-3 font-medium text-center w-12">No.</th>
                        <th class="px-5 py-3 font-medium text-left">Nama PIC</th>
                        <th class="px-5 py-3 font-medium text-left">Aplikasi</th>
                        <th class="px-5 py-3 font-medium text-left">Skill</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($pics as $pic)
                    <tr x-show="matchesSearch(picSearch, {{ json_encode($pic->user->nama ?? '') }}, {{ json_encode($pic->user->email ?? '') }}, {{ json_encode($pic->user->nip ?? '') }}, {{ json_encode($pic->user->no_wa ?? '') }}, {{ json_encode($pic->app->nama ?? 'Semua Aplikasi') }}, {{ json_encode(implode(' ', $pic->skills ?? [])) }})"
                        class="hover:bg-base/50 transition">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-brand/15 text-brand flex items-center justify-center text-[12px] font-semibold shrink-0">
                                    {{ strtoupper(substr($pic->user->nama ?? 'P', 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-ink">{{ $pic->user->nama ?? '-' }}</div>
                                    <div class="text-[11.5px] text-inksub font-mono">{{ $pic->user->email ?? '' }}</div>
                                    @if(!empty($pic->user->nip) || !empty($pic->user->no_wa))
                                    <div class="text-[11px] text-inksub font-mono mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                        @if(!empty($pic->user->nip))
                                            <span>NIP: {{ $pic->user->nip }}</span>
                                        @endif
                                        @if(!empty($pic->user->no_wa))
                                            <span>WA: {{ $pic->user->no_wa }}</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 max-w-[200px]">
                            <span class="inline-block max-w-full truncate px-2.5 py-0.5 bg-brandsoft text-brand text-[12px] font-medium rounded-full align-middle" title="{{ $pic->app->nama ?? 'Semua Aplikasi' }}">{{ $pic->app->nama ?? 'Semua Aplikasi' }}</span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @php
                                $allSkills = is_array($pic->skills) ? array_values(array_filter($pic->skills)) : [];
                                $visibleSkills = array_slice($allSkills, 0, 2);
                                $extraCount = count($allSkills) - count($visibleSkills);
                            @endphp
                            @if(!empty($allSkills))
                                <div class="flex items-center gap-1"
                                     x-data="{
                                        showAll: false,
                                        pinned: false,
                                        top: 0,
                                        left: 0,
                                        positionPopover() {
                                            if (!this.$refs.plusBadge) return;
                                            const rect = this.$refs.plusBadge.getBoundingClientRect();
                                            const popH = 140;
                                            const openUp = (window.innerHeight - rect.bottom) < (popH + 12);
                                            this.top = openUp ? (rect.top - popH - 6) : (rect.bottom + 6);
                                            this.left = Math.min(window.innerWidth - 272, Math.max(8, rect.left));
                                        }
                                     }"
                                     @scroll.window="showAll = false; pinned = false">
                                    @foreach($visibleSkills as $sk)
                                        <span class="inline-block max-w-[115px] truncate px-2 py-0.5 bg-base border border-line text-ink text-[11px] font-medium rounded-full" title="{{ $sk }}">{{ $sk }}</span>
                                    @endforeach
                                    @if($extraCount > 0)
                                        <button type="button"
                                                x-ref="plusBadge"
                                                @mouseenter="positionPopover(); showAll = true"
                                                @mouseleave="if (!pinned) showAll = false"
                                                @click.stop="positionPopover(); pinned = !pinned; showAll = pinned"
                                                @click.outside="pinned = false; showAll = false"
                                                class="inline-flex items-center px-2 py-0.5 bg-brandsoft text-brand text-[11px] font-semibold rounded-full hover:bg-brand/20 transition cursor-pointer">
                                            +{{ $extraCount }}
                                        </button>
                                        <div x-show="showAll"
                                             x-cloak
                                             @mouseenter="showAll = true"
                                             @mouseleave="if (!pinned) showAll = false"
                                             :style="`position: fixed; top: ${top}px; left: ${left}px;`"
                                             class="w-64 bg-surface border border-line rounded-xl shadow-xl p-3 z-[60]">
                                            <div class="text-[11px] font-semibold text-inksub uppercase tracking-wide mb-2">Semua Skill ({{ count($allSkills) }})</div>
                                            <div class="flex flex-wrap gap-1.5 whitespace-normal">
                                                @foreach($allSkills as $sk)
                                                    <span class="inline-block px-2 py-0.5 bg-base border border-line text-ink text-[11px] font-medium rounded-full">{{ $sk }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <span class="text-inksub text-[12px]">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if(!$pic->status_aktif || ($pic->user && !$pic->user->status_aktif))
                                <span class="inline-flex items-center gap-1.5 text-[12px] font-medium text-crit">
                                    <span class="w-1.5 h-1.5 rounded-full bg-crit"></span>
                                    Non-aktif
                                </span>
                            @elseif($pic->user && $pic->user->is_online)
                                <span class="inline-flex items-center gap-1.5 text-[12px] font-medium text-success">
                                    <span class="w-1.5 h-1.5 rounded-full bg-success animate-pulse"></span>
                                    Online
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[12px] font-medium text-inksub">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    Offline
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @php
                                $picPayload = $pic->toArray();
                                $picPayload['status_aktif'] = (int)$pic->status_aktif;
                            @endphp
                            @include('master-data.partials.action-menu', [
                                'editType' => 'pic',
                                'editItem' => $picPayload,
                                'deleteUrl' => route('master-data.pic.destroy', $pic->id),
                                'deleteName' => $pic->user->nama ?? 'PIC',
                            ])
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-inksub">Belum ada data PIC.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

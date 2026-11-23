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
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($pics as $pic)
                    <tr x-show="matchesSearch(picSearch, {{ json_encode($pic->user->nama ?? '') }}, {{ json_encode($pic->user->email ?? '') }}, {{ json_encode($pic->app->nama ?? 'Semua Aplikasi') }})"
                        class="hover:bg-base/50 transition">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-brand/15 text-brand flex items-center justify-center text-[12px] font-semibold">
                                    {{ strtoupper(substr($pic->user->nama ?? 'P', 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-ink">{{ $pic->user->nama ?? '-' }}</div>
                                    <div class="text-[11.5px] text-inksub font-mono">{{ $pic->user->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 bg-brandsoft text-brand text-[12px] font-medium rounded-full">{{ $pic->app->nama ?? 'Semua Aplikasi' }}</span>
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
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            @php
                                $picPayload = $pic->toArray();
                                $picPayload['status_aktif'] = (int)$pic->status_aktif;
                            @endphp
                            <button @click="openEditModal('pic', {{ json_encode($picPayload) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base font-medium">Edit</button>
                            <button @click="confirmDelete('{{ route('master-data.pic.destroy', $pic->id) }}', '{{ $pic->user->nama ?? 'PIC' }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition font-medium">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-inksub">Belum ada data PIC.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

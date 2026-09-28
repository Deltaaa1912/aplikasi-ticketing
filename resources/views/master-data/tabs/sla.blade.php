<!-- TAB 6: SLA POLICY (TABLE LIST WITH NUMBERS & FULL CRUD) -->
<div x-show="activeTab === 'sla'" x-cloak class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Kebijakan SLA (Service Level Agreement)</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Target waktu penyelesaian tiket berdasarkan tingkat prioritas</p>
        </div>
        <button @click="openAddModal('sla')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Tambah SLA
        </button>
    </div>

    <!-- TABLE LIST -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-4 py-3 font-medium text-center w-12">No.</th>
                        <th class="px-5 py-3 font-medium text-left">Tingkat Prioritas</th>
                        <th class="px-5 py-3 font-medium text-left">Target Waktu Respons</th>
                        <th class="px-5 py-3 font-medium text-left">Total Menit</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($slaPolicies as $sla)
                    <tr class="hover:bg-base/50 transition">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 text-[11.5px] font-semibold uppercase tracking-wide rounded-full
                                {{ $sla->priority === 'urgent' ? 'bg-critsoft text-crit' : '' }}
                                {{ $sla->priority === 'high' ? 'bg-warnsoft text-warn' : '' }}
                                {{ $sla->priority === 'medium' ? 'bg-brandsoft text-brand' : '' }}
                                {{ $sla->priority === 'low' ? 'bg-successsoft text-success' : '' }}">
                                {{ $sla->priority }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-display font-semibold text-[14px] text-ink">
                            {{ $sla->response_time_minutes >= 60 ? floor($sla->response_time_minutes / 60) . ' Jam' . ($sla->response_time_minutes % 60 > 0 ? ' ' . ($sla->response_time_minutes % 60) . ' Mnt' : '') : $sla->response_time_minutes . ' Menit' }}
                        </td>
                        <td class="px-5 py-3.5 text-inksub font-mono text-[12px]">{{ $sla->response_time_minutes }} menit</td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-[12px] font-medium {{ $sla->status_aktif ?? true ? 'text-success' : 'text-inksub' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sla->status_aktif ?? true ? 'bg-success' : 'bg-inksub' }}"></span>
                                {{ $sla->status_aktif ?? true ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            <button @click="openEditModal('sla', {{ json_encode($sla) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base font-medium">Edit</button>
                            <button @click="confirmDelete('{{ route('master-data.sla.destroy', $sla->id) }}', 'SLA Prioritas {{ ucfirst($sla->priority) }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition font-medium">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-inksub">Belum ada data kebijakan SLA.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

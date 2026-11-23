<!-- TAB 5: KATEGORI TROUBLE (TABLE LIST WITH SEQUENTIAL NUMBERS) -->
<div x-show="activeTab === 'categories'" x-cloak class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Kategori Trouble</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Klasifikasi jenis masalah yang dapat dilaporkan</p>
        </div>
        <div class="flex items-center gap-2.5">
            <div class="relative">
                <input type="text" x-model="catSearch" placeholder="Cari kategori..." class="pl-8 pr-3 py-2 text-[12.5px] bg-surface rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30 w-full sm:w-56">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 text-inksub" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <button @click="openAddModal('cat')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm whitespace-nowrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Kategori
            </button>
        </div>
    </div>

    <!-- TABLE LIST -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-4 py-3 font-medium text-center w-12">No.</th>
                        <th class="px-5 py-3 font-medium text-left">Nama Kategori</th>
                        <th class="px-5 py-3 font-medium text-left">Deskripsi</th>
                        <th class="px-5 py-3 font-medium text-left">Default Prioritas</th>
                        <th class="px-5 py-3 font-medium text-left">Target SLA</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($categories as $cat)
                    <tr x-show="matchesSearch(catSearch, {{ json_encode($cat->nama) }}, {{ json_encode($cat->deskripsi ?? '') }}, {{ json_encode($cat->default_priority ?? '') }})"
                        class="hover:bg-base/50 transition">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5 font-semibold text-ink font-display text-[14px]">{{ $cat->nama }}</td>
                        <td class="px-5 py-3.5 text-inksub max-w-md truncate">{{ $cat->deskripsi ?? '-' }}</td>
                        <td class="px-5 py-3.5">
                            @php
                                $pri = strtolower($cat->default_priority ?? 'medium');
                                $priClass = match($pri) {
                                    'urgent' => 'bg-critsoft text-crit',
                                    'high' => 'bg-warnsoft text-warn',
                                    'medium' => 'bg-brandsoft text-brand',
                                    default => 'bg-successsoft text-success',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 text-[11.5px] font-semibold rounded-full capitalize {{ $priClass }}">
                                {{ $cat->default_priority ?? 'medium' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-display font-medium text-brand">
                            @php
                                $mins = (int) ($cat->target_sla_minutes ?? 120);
                                $days = floor($mins / 1440);
                                $remAfterDays = $mins % 1440;
                                $hours = floor($remAfterDays / 60);
                                $remainderMins = $remAfterDays % 60;

                                $catParts = [];
                                if ($days > 0) $catParts[] = $days . ' Hari';
                                if ($hours > 0) $catParts[] = $hours . ' Jam';
                                if ($remainderMins > 0 || empty($catParts)) $catParts[] = $remainderMins . ' Menit';
                            @endphp
                            <span class="px-2.5 py-1 bg-brandsoft text-brand rounded-md font-mono text-[12px]">
                                {{ implode(' ', $catParts) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            <button @click="openEditModal('cat', {{ json_encode($cat) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base font-medium">Edit</button>
                            <button @click="confirmDelete('{{ route('master-data.category.destroy', $cat->id) }}', '{{ $cat->nama }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition font-medium">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-inksub">Belum ada data kategori trouble.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

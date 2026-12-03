<!-- TAB 4: FITUR (TABLE LIST WITH SEQUENTIAL NUMBERS & STATUS) -->
<div x-show="activeTab === 'features'" x-cloak class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Fitur Aplikasi</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Modul dan fitur yang tersedia per aplikasi</p>
        </div>
        <div class="flex items-center gap-2.5">
            <div class="relative">
                <input type="text" x-model="featureSearch" placeholder="Cari fitur atau aplikasi..." class="pl-8 pr-3 py-2 text-[12.5px] bg-surface rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30 w-full sm:w-56">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 text-inksub" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <button @click="openAddModal('feat')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm whitespace-nowrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Fitur
            </button>
        </div>
    </div>
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-4 py-3 font-medium text-center w-12">No.</th>
                        <th class="px-5 py-3 font-medium text-left">Nama Fitur</th>
                        <th class="px-5 py-3 font-medium text-left">Aplikasi</th>
                        <th class="px-5 py-3 font-medium text-left">Deskripsi</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($features as $feat)
                    <tr x-show="matchesSearch(featureSearch, {{ json_encode($feat->feature) }}, {{ json_encode($feat->app->nama ?? '') }}, {{ json_encode($feat->deskripsi_fitur ?? '') }})"
                        class="hover:bg-base/50 transition">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5 font-semibold text-ink max-w-[240px]">
                            <div class="truncate" title="{{ $feat->feature }}">{{ $feat->feature }}</div>
                        </td>
                        <td class="px-5 py-3.5 max-w-[200px]">
                            <span class="inline-block max-w-full truncate px-2.5 py-0.5 bg-brandsoft text-brand text-[12px] font-medium rounded-full align-middle" title="{{ $feat->app->nama ?? '-' }}">{{ $feat->app->nama ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-inksub max-w-xs truncate">{{ $feat->deskripsi_fitur ?? '-' }}</td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-[12px] font-medium {{ $feat->status_aktif ?? true ? 'text-success' : 'text-inksub' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $feat->status_aktif ?? true ? 'bg-success' : 'bg-inksub' }}"></span>
                                {{ $feat->status_aktif ?? true ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @include('master-data.partials.action-menu', [
                                'editType' => 'feat',
                                'editItem' => $feat,
                                'deleteUrl' => route('master-data.feature.destroy', $feat->id),
                                'deleteName' => $feat->feature,
                            ])
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-inksub">Belum ada data fitur.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

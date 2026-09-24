<!-- TAB 3: APLIKASI (TABLE LIST WITH SEQUENTIAL NUMBERS) -->
<div x-show="activeTab === 'apps'" x-cloak class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Manajemen Aplikasi</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Daftar aplikasi yang dapat dilaporkan tiketnya</p>
        </div>
        <button @click="openAddModal('app')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Aplikasi
        </button>
    </div>

    <!-- TABLE LIST -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-4 py-3 font-medium text-center w-12">No.</th>
                        <th class="px-5 py-3 font-medium text-left">Nama Aplikasi</th>
                        <th class="px-5 py-3 font-medium text-left">URL Aplikasi</th>
                        <th class="px-5 py-3 font-medium text-center">Jumlah Fitur</th>
                        <th class="px-5 py-3 font-medium text-center">Jumlah PIC</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($apps as $app)
                    <tr class="hover:bg-base/50 transition">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-brandsoft text-brand flex items-center justify-center font-display font-bold text-[12px] shrink-0">
                                    {{ strtoupper(substr($app->nama, 0, 2)) }}
                                </div>
                                <div class="font-semibold text-ink font-display text-[14px]">{{ $app->nama }}</div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($app->url)
                            <a href="{{ $app->url }}" target="_blank" class="text-[12px] text-brand hover:underline font-mono truncate max-w-xs block">{{ $app->url }}</a>
                            @else
                            <span class="text-inksub text-[12px]">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 bg-brandsoft text-brand text-[11.5px] font-semibold rounded-full">
                                {{ $app->features_count }} fitur
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 bg-base border border-line text-inksub text-[11.5px] font-semibold rounded-full">
                                {{ $app->pics_count }} PIC
                            </span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-[12px] font-medium {{ $app->status_aktif ?? true ? 'text-success' : 'text-inksub' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $app->status_aktif ?? true ? 'bg-success' : 'bg-inksub' }}"></span>
                                {{ $app->status_aktif ?? true ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            <button @click="openEditModal('app', {{ json_encode($app) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base font-medium">Edit</button>
                            <button @click="confirmDelete('{{ route('master-data.app.destroy', $app->id) }}', '{{ $app->nama }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition font-medium">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-6 text-center text-inksub">Belum ada data aplikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

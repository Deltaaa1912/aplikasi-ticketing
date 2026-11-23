<!-- TAB 3: APLIKASI (TABLE LIST WITH SEQUENTIAL NUMBERS) -->
<div x-show="activeTab === 'apps'" x-cloak class="space-y-4" x-data="{ expandedAppId: null }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Manajemen Aplikasi</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Daftar aplikasi yang dapat dilaporkan tiketnya (klik baris aplikasi untuk melihat detail deskripsi)</p>
        </div>
        <div class="flex items-center gap-2.5">
            <div class="relative">
                <input type="text" x-model="appSearch" placeholder="Cari aplikasi atau kode..." class="pl-8 pr-3 py-2 text-[12.5px] bg-surface rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30 w-full sm:w-56">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 text-inksub" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <button @click="openAddModal('app')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm whitespace-nowrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Aplikasi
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
                        <th class="px-5 py-3 font-medium text-left">Nama Aplikasi</th>
                        <th class="px-5 py-3 font-medium text-left">Kode Nomor Tiket</th>
                        <th class="px-5 py-3 font-medium text-left">URL Aplikasi</th>
                        <th class="px-5 py-3 font-medium text-center whitespace-nowrap">Jumlah Fitur</th>
                        <th class="px-5 py-3 font-medium text-center whitespace-nowrap">Jumlah PIC</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($apps as $app)
                    @php
                        $prefix = !empty($app->kode_tiket) ? $app->kode_tiket : \App\Models\ManajemenApp::generateAutoCode($app->nama);
                    @endphp
                    <tr x-show="matchesSearch(appSearch, {{ json_encode($app->nama) }}, {{ json_encode($prefix) }}, {{ json_encode($app->url ?? '') }}, {{ json_encode($app->deskripsi ?? '') }})"
                        @click="expandedAppId = (expandedAppId === '{{ $app->id }}' ? null : '{{ $app->id }}')"
                        class="hover:bg-base/60 transition cursor-pointer"
                        :class="expandedAppId === '{{ $app->id }}' ? 'bg-brandsoft/30' : ''">
                        <td class="px-4 py-3.5 text-center font-medium text-inksub text-[12px]">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-brandsoft text-brand flex items-center justify-center font-display font-bold text-[12px] shrink-0">
                                    {{ strtoupper(substr($app->nama, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-ink font-display text-[14px] flex items-center gap-1.5">
                                        <span>{{ $app->nama }}</span>
                                        <svg class="w-3.5 h-3.5 text-brand transition-transform duration-200 shrink-0"
                                             :class="expandedAppId === '{{ $app->id }}' ? 'rotate-180' : ''"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                                    </div>
                                    <span class="text-[11px] text-brand font-medium">Klik untuk lihat deskripsi</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="px-2.5 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-md font-mono font-bold text-[12px]" title="Contoh Nomor Tiket: {{ $prefix }}-0001">
                                {{ $prefix }}-XXXX
                            </span>
                        </td>
                        <td class="px-5 py-3.5" @click.stop>
                            @if($app->url)
                            <a href="{{ $app->url }}" target="_blank" class="text-[12px] text-brand hover:underline font-mono truncate max-w-[200px] block">{{ $app->url }}</a>
                            @else
                            <span class="text-inksub text-[12px]">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            <span class="px-2.5 py-0.5 bg-brandsoft text-brand text-[11.5px] font-semibold rounded-full whitespace-nowrap">
                                {{ $app->features_count }} fitur
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            <span class="px-2.5 py-0.5 bg-base border border-line text-inksub text-[11.5px] font-semibold rounded-full whitespace-nowrap">
                                {{ $app->pics_count }} PIC
                            </span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-[12px] font-medium {{ $app->status_aktif ?? true ? 'text-success' : 'text-inksub' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $app->status_aktif ?? true ? 'bg-success' : 'bg-inksub' }}"></span>
                                {{ $app->status_aktif ?? true ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap" @click.stop>
                            <button @click="openEditModal('app', {{ json_encode($app) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base font-medium">Edit</button>
                            <button @click="confirmDelete('{{ route('master-data.app.destroy', $app->id) }}', '{{ $app->nama }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition font-medium">Hapus</button>
                        </td>
                    </tr>
                    <!-- EXPANDABLE ROW DETAIL DESKRIPSI SAAT DIKLIK -->
                    <tr x-show="expandedAppId === '{{ $app->id }}' && matchesSearch(appSearch, {{ json_encode($app->nama) }}, {{ json_encode($prefix) }}, {{ json_encode($app->url ?? '') }}, {{ json_encode($app->deskripsi ?? '') }})" x-cloak class="bg-brandsoft/20">
                        <td></td>
                        <td colspan="7" class="px-5 py-3.5">
                            <div class="p-3.5 bg-surface border border-brand/20 rounded-lg space-y-1">
                                <div class="text-[11.5px] font-bold uppercase tracking-wider text-brand flex items-center gap-1.5">
                                    <span> Detail Deskripsi Aplikasi — {{ $app->nama }}</span>
                                </div>
                                <p class="text-[13px] text-ink leading-relaxed">
                                    {{ $app->deskripsi ?: 'Belum ada deskripsi untuk aplikasi ini. Klik tombol Edit untuk menambahkan deskripsi.' }}
                                </p>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-6 text-center text-inksub">Belum ada data aplikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB 1: DEPARTEMEN -->
<div x-show="activeTab === 'departments'" x-cloak>
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Departemen / Divisi</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Kelola struktur divisi organisasi</p>
        </div>
        <button @click="openAddModal('dept')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Departemen
        </button>
    </div>
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <table class="w-full text-[13px]">
            <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                <tr>
                    <th class="px-5 py-3 font-medium text-left">Nama Departemen</th>
                    <th class="px-5 py-3 font-medium text-left">Deskripsi</th>
                    <th class="px-5 py-3 font-medium text-left">Jumlah User</th>
                    <th class="px-5 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($departments as $dept)
                <tr class="hover:bg-base/50 transition">
                    <td class="px-5 py-3.5 font-medium">{{ $dept->nama }}</td>
                    <td class="px-5 py-3.5 text-inksub max-w-xs truncate">{{ $dept->deskripsi ?? '-' }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 bg-brandsoft text-brand text-[12px] font-medium rounded-full">{{ $dept->users_count }} user</span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-1">
                        <button @click="openEditModal('dept', {{ json_encode($dept) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base">Edit</button>
                        <button @click="confirmDelete('{{ route('master-data.department.destroy', $dept->id) }}', '{{ $dept->nama }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-6 text-center text-inksub">Belum ada data departemen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

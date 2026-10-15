<!-- TAB 2: PENGGUNA (STACKED LAYOUT: TIM PETUGAS TOP, USER BIASA BOTTOM) -->
<div x-show="activeTab === 'users'" x-cloak class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-display font-semibold text-[16px]">Manajemen Pengguna Sistem</h2>
            <p class="text-[12.5px] text-inksub mt-0.5">Kelola akun Admin, PIC, Supervisi, dan User biasa (Pelapor)</p>
        </div>
        <button @click="openAddModal('user')" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-lg hover:bg-brand/90 transition shadow-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Tambah User Baru
        </button>
    </div>

    <!-- SECTION 1: TIM PETUGAS & PENGELOLA (ADMIN, PIC, SUPERVISI) - FULL WIDTH -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-line pb-3">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-brand"></span>
                <h3 class="font-display font-semibold text-[15px]">Tim Petugas & Pengelola</h3>
                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-brandsoft text-brand font-semibold">
                    {{ $users->whereIn('role', ['admin', 'pic', 'supervisi'])->count() }} orang
                </span>
            </div>
            
            <!-- SEARCH BAR FOR PETUGAS -->
            <div class="relative">
                <input type="text" x-model="staffSearch" placeholder="Cari petugas..." class="pl-8 pr-3 py-1.5 text-[12.5px] bg-base rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30 w-full sm:w-56">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 text-inksub" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
        </div>

        <!-- ROLE FILTER BUTTONS -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[12px]">
            <span class="text-inksub font-medium mr-1 text-[11px]">Filter Role:</span>
            <button @click="staffFilter = 'all'"
                class="px-2.5 py-1 rounded-md transition font-medium"
                :class="staffFilter === 'all' ? 'bg-navy text-white shadow-sm' : 'bg-base text-inksub hover:bg-line'">
                Semua ({{ $users->whereIn('role', ['admin', 'pic', 'supervisi'])->count() }})
            </button>
            <button @click="staffFilter = 'pic'"
                class="px-2.5 py-1 rounded-md transition font-medium"
                :class="staffFilter === 'pic' ? 'bg-brand text-white shadow-sm' : 'bg-brandsoft text-brand hover:bg-brand/20'">
                PIC Saja ({{ $users->where('role', 'pic')->count() }})
            </button>
            <button @click="staffFilter = 'supervisi'"
                class="px-2.5 py-1 rounded-md transition font-medium"
                :class="staffFilter === 'supervisi' ? 'bg-warn text-white shadow-sm' : 'bg-warnsoft text-warn hover:bg-warn/20'">
                Supervisi Saja ({{ $users->where('role', 'supervisi')->count() }})
            </button>
            <button @click="staffFilter = 'admin'"
                class="px-2.5 py-1 rounded-md transition font-medium"
                :class="staffFilter === 'admin' ? 'bg-crit text-white shadow-sm' : 'bg-critsoft text-crit hover:bg-crit/20'">
                Admin Saja ({{ $users->where('role', 'admin')->count() }})
            </button>
        </div>

        <!-- PETUGAS TABLE -->
        <div class="overflow-x-auto border border-line rounded-lg">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-5 py-3 font-medium text-left">Nama / Email</th>
                        <th class="px-5 py-3 font-medium text-left">Role</th>
                        <th class="px-5 py-3 font-medium text-left">Departemen</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-left">Last Login</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($users->whereIn('role', ['admin', 'pic', 'supervisi']) as $user)
                    <tr class="hover:bg-base/50 transition"
                        x-show="(staffFilter === 'all' || staffFilter === '{{ $user->role }}') && ({{ json_encode(strtolower($user->nama)) }}.includes(staffSearch.toLowerCase()) || {{ json_encode(strtolower($user->email)) }}.includes(staffSearch.toLowerCase()))">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand/15 text-brand flex items-center justify-center text-[11px] font-semibold shrink-0">
                                    {{ strtoupper(substr($user->nama, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-ink">{{ $user->nama }}</div>
                                    <div class="text-[11.5px] text-inksub font-mono">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full capitalize
                                {{ $user->role === 'admin' ? 'bg-critsoft text-crit' : '' }}
                                {{ $user->role === 'pic' ? 'bg-brandsoft text-brand' : '' }}
                                {{ $user->role === 'supervisi' ? 'bg-warnsoft text-warn' : '' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-inksub">{{ $user->department->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if(!$user->status_aktif)
                                <span class="inline-flex items-center gap-1.5 text-[12px] font-medium text-crit">
                                    <span class="w-1.5 h-1.5 rounded-full bg-crit"></span>
                                    Non-aktif
                                </span>
                            @elseif($user->is_online)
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
                        <td class="px-5 py-3.5 text-inksub text-[12px] whitespace-nowrap font-mono">
                            {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : 'Belum Login' }}
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            <button @click="openEditModal('user', {{ json_encode($user) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base" title="Edit User">Edit</button>
                            
                            <button type="button" @click="resetPassword('{{ route('master-data.user.reset-password', $user->id) }}', '{{ $user->nama }}')" class="px-2.5 py-1 text-[12px] border border-warnsoft text-warn rounded-md hover:bg-warnsoft transition font-medium" title="Reset Password ke 12345678">Reset Pass</button>

                            <button @click="confirmDelete('{{ route('master-data.user.destroy', $user->id) }}', '{{ $user->nama }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition" title="Hapus User">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-inksub">Belum ada data petugas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- SECTION 2: USER BIASA (PELAPOR) - FULL WIDTH BELOW -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-line pb-3">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-inksub"></span>
                <h3 class="font-display font-semibold text-[15px]">User Biasa (Pelapor)</h3>
                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-base text-inksub font-semibold border border-line">
                    {{ $users->where('role', 'user')->count() }} orang
                </span>
            </div>

            <!-- SEARCH BAR FOR REGULAR USER -->
            <div class="relative">
                <input type="text" x-model="regularSearch" placeholder="Cari pelapor..." class="pl-8 pr-3 py-1.5 text-[12.5px] bg-base rounded-lg border border-line focus:outline-none focus:ring-2 focus:ring-brand/30 w-full sm:w-56">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 text-inksub" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
        </div>

        <!-- REGULAR USERS TABLE -->
        <div class="overflow-x-auto border border-line rounded-lg">
            <table class="w-full text-[13px]">
                <thead class="bg-base border-b border-line text-[11.5px] uppercase tracking-wide text-inksub">
                    <tr>
                        <th class="px-5 py-3 font-medium text-left">Nama / Email</th>
                        <th class="px-5 py-3 font-medium text-left">Departemen</th>
                        <th class="px-5 py-3 font-medium text-left">Status</th>
                        <th class="px-5 py-3 font-medium text-left">Last Login</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($users->where('role', 'user') as $user)
                    <tr class="hover:bg-base/50 transition"
                        x-show="{{ json_encode(strtolower($user->nama)) }}.includes(regularSearch.toLowerCase()) || {{ json_encode(strtolower($user->email)) }}.includes(regularSearch.toLowerCase())">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-navy/10 text-navy flex items-center justify-center text-[11px] font-semibold shrink-0">
                                    {{ strtoupper(substr($user->nama, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-ink">{{ $user->nama }}</div>
                                    <div class="text-[11.5px] text-inksub font-mono">{{ $user->email ?? 'Tanpa Email (Pelapor Publik)' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-inksub">{{ $user->department->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if(!$user->status_aktif)
                                <span class="inline-flex items-center gap-1.5 text-[12px] font-medium text-crit">
                                    <span class="w-1.5 h-1.5 rounded-full bg-crit"></span>
                                    Non-aktif
                                </span>
                            @elseif($user->is_online)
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
                        <td class="px-5 py-3.5 text-inksub text-[12px] whitespace-nowrap font-mono">
                            Tidak Ada Akses Login
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            <button @click="openEditModal('user', {{ json_encode($user) }})" class="px-2.5 py-1 text-[12px] border border-line rounded-md hover:bg-base" title="Edit User">Edit</button>

                            <button @click="confirmDelete('{{ route('master-data.user.destroy', $user->id) }}', '{{ $user->nama }}')" class="px-2.5 py-1 text-[12px] border border-critsoft text-crit rounded-md hover:bg-critsoft transition" title="Hapus User">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-inksub">Belum ada data pelapor.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

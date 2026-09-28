@extends('layouts.app')

@section('title', 'Profil Saya — Aplikasi Ticketing')

@section('content')
<div class="space-y-5" x-data="profilePage">

    <!-- PROFILE CARD HEADER -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <!-- Banner -->
        <div class="h-32 bg-gradient-to-r from-navy via-navy2 to-brand relative">
            <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px,rgba(255,255,255,0.5) 1px,transparent 0);background-size:20px 20px;"></div>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@800&display=swap" rel="stylesheet">
            <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-white font-['Poppins'] font-extrabold text-[30px] tracking-wide ">Aplikasi Ticketing</span>
        </div>
        <div class="px-7 pb-7">
            <div class="flex items-end justify-between -mt-10 mb-5">
                <!-- Avatar -->
                <div class="relative">
                    <div class="w-20 h-20 rounded-2xl bg-brand text-white flex items-center justify-center font-display font-bold text-[26px] border-4 border-surface shadow-lg">
                        {{ strtoupper(substr($user->nama ?? 'A', 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-success border-2 border-surface rounded-full"></span>
                </div>
                <!-- Edit Profil Button -->
                <button @click="editingProfile = !editingProfile"
                    class="flex items-center gap-2 px-4 py-2.5 text-[13px] font-medium rounded-lg transition"
                    :class="editingProfile ? 'bg-base text-inksub border border-line' : 'bg-navy text-white hover:bg-navy2'">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                    <span x-text="editingProfile ? 'Batal Edit' : 'Edit Profil'"></span>
                </button>
            </div>

            <!-- VIEW MODE -->
            <div x-show="!editingProfile">
                <div class="font-display font-bold text-[22px]">{{ $user->nama ?? 'User' }}</div>
                <div class="text-inksub text-[13.5px] mt-0.5">{{ $user->email ?? '-' }}</div>
                <div class="flex items-center flex-wrap gap-2 mt-3">
                    <span class="px-3 py-1 bg-critsoft text-crit text-[12px] font-semibold rounded-full uppercase">{{ $user->role ?? 'user' }}</span>
                    <span class="px-3 py-1 bg-brandsoft text-brand text-[12px] font-medium rounded-full">{{ $user->department->nama ?? 'Semua Departemen' }}</span>
                    <span class="flex items-center gap-1.5 text-[12.5px] text-success font-medium ml-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-success inline-block"></span>Online
                    </span>
                </div>
            </div>

            <!-- EDIT FORM -->
            <form x-show="editingProfile" x-cloak action="{{ route('profile.update') }}" method="POST" class="space-y-4 text-[13px] max-w-2xl mt-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-inksub font-medium mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama ?? '') }}" required class="w-full px-3 py-2 border border-line rounded-lg bg-base outline-none focus:ring-2 focus:ring-brand/30">
                    </div>
                    <div>
                        <label class="block text-inksub font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-3 py-2 border border-line rounded-lg bg-base outline-none focus:ring-2 focus:ring-brand/30">
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90">Simpan Perubahan</button>
                    <button type="button" @click="editingProfile = false" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ROW 1: STATISTIK TIKET (LEFT 1 COL) + INFORMASI AKUN (RIGHT 2 COLS) -->
    <div class="grid grid-cols-3 gap-5 items-stretch">

        <!-- STATISTIK TIKET SISTEM -->
        <div class="bg-surface border border-line rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-display font-semibold text-[15px] mb-4 text-ink">Statistik Tiket Sistem</h3>
                <div class="space-y-1">
                    <div class="flex justify-between items-center py-2.5 border-b border-line">
                        <div class="text-[13px] text-inksub">Total Tiket</div>
                        <div class="font-display font-bold text-[20px] text-ink">{{ $stats['total'] }}</div>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-line">
                        <div class="text-[13px] text-inksub">Diselesaikan</div>
                        <div class="font-display font-bold text-[20px] text-success">{{ $stats['resolved'] }}</div>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-line">
                        <div class="text-[13px] text-inksub">Masih Open</div>
                        <div class="font-display font-bold text-[20px] text-brand">{{ $stats['open'] }}</div>
                    </div>
                    <div class="flex justify-between items-center py-2.5">
                        <div class="text-[13px] text-inksub">Dieskalasi</div>
                        <div class="font-display font-bold text-[20px] text-crit">{{ $stats['escalated'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- INFORMASI AKUN -->
        <div class="col-span-2 bg-surface border border-line rounded-xl p-5 shadow-sm">
            <h3 class="font-display font-semibold text-[15px] mb-4 text-ink">Informasi Akun</h3>
            <div class="grid grid-cols-2 gap-3 text-[13px]">
                <div class="p-3 bg-base rounded-lg border border-line/40">
                    <div class="text-[11.5px] text-inksub mb-0.5">Nama Lengkap</div>
                    <div class="font-medium text-ink">{{ $user->nama ?? '-' }}</div>
                </div>
                <div class="p-3 bg-base rounded-lg border border-line/40">
                    <div class="text-[11.5px] text-inksub mb-0.5">Email</div>
                    <div class="font-mono text-[12px] text-ink">{{ $user->email ?? '-' }}</div>
                </div>
                <div class="p-3 bg-base rounded-lg border border-line/40">
                    <div class="text-[11.5px] text-inksub mb-0.5">Role Sistem</div>
                    <span class="px-2 py-0.5 bg-critsoft text-crit text-[12px] font-semibold rounded-full uppercase">{{ $user->role ?? '-' }}</span>
                </div>
                <div class="p-3 bg-base rounded-lg border border-line/40">
                    <div class="text-[11.5px] text-inksub mb-0.5">Departemen</div>
                    <span class="px-2 py-0.5 bg-brandsoft text-brand text-[12px] font-medium rounded-full">{{ $user->department->nama ?? 'Semua Departemen' }}</span>
                </div>
                <div class="p-3 bg-base rounded-lg border border-line/40">
                    <div class="text-[11.5px] text-inksub mb-0.5">Bergabung Sejak</div>
                    <div class="font-medium text-ink">1 Januari 2025</div>
                </div>
                <div class="p-3 bg-base rounded-lg border border-line/40">
                    <div class="text-[11.5px] text-inksub mb-0.5">Login Terakhir</div>
                    <div class="font-medium text-ink">{{ \Carbon\Carbon::now()->isoFormat('D MMM YYYY') }}, {{ date('H:i') }}</div>
                </div>
            </div>
        </div>

    </div>

    <!-- ROW 2: AKTIVITAS 4 MINGGU TERAKHIR (LEFT 1 COL) + KEAMANAN AKUN (RIGHT 2 COLS) (SEJAJAR PRESISI) -->
    <div class="grid grid-cols-3 gap-5 items-stretch">

        <!-- AKTIVITAS 4 MINGGU TERAKHIR -->
        <div class="bg-surface border border-line rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-display font-semibold text-[15px] mb-3 text-ink">Aktivitas 4 Minggu Terakhir</h3>
                <div class="grid grid-cols-7 gap-1.5">
                    <template x-for="(v, i) in heatmap" :key="i">
                        <div class="aspect-square rounded-md cursor-default transition-transform hover:scale-105" :title="v + ' aktivitas'"
                            :class="{
                                'bg-base border border-line/40': v===0,
                                'bg-brandsoft': v===1,
                                'bg-brand/30': v===2,
                                'bg-brand/60': v===3,
                                'bg-brand': v>=4
                            }"></div>
                    </template>
                </div>
            </div>
            <div class="flex items-center justify-between mt-3 pt-3 border-t border-line text-[11px] text-inksub">
                <span>Sedikit</span>
                <div class="flex gap-1">
                    <div class="w-3 h-3 rounded-sm bg-base border border-line"></div>
                    <div class="w-3 h-3 rounded-sm bg-brandsoft"></div>
                    <div class="w-3 h-3 rounded-sm bg-brand/30"></div>
                    <div class="w-3 h-3 rounded-sm bg-brand/60"></div>
                    <div class="w-3 h-3 rounded-sm bg-brand"></div>
                </div>
                <span>Banyak</span>
            </div>
        </div>

        <!-- KEAMANAN AKUN / PASSWORD & 2FA -->
        <div class="col-span-2 bg-surface border border-line rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display font-semibold text-[15px] text-ink">Keamanan Akun</h3>
                    <button @click="showPasswordForm = !showPasswordForm" class="text-[12.5px] font-medium text-brand hover:underline" x-text="showPasswordForm ? 'Batal' : 'Ubah Password'"></button>
                </div>

                <div x-show="!showPasswordForm" class="space-y-2.5 text-[13px]">
                    <div class="flex items-center justify-between p-3 bg-base rounded-lg border border-line/40">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-successsoft flex items-center justify-center shrink-0">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#1E8A5F" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <div>
                                <div class="font-medium text-ink">Password</div>
                                <div class="text-inksub text-[12px]">Terakhir diubah 3 bulan yang lalu</div>
                            </div>
                        </div>
                        <span class="text-[11.5px] text-success font-medium bg-successsoft px-2.5 py-0.5 rounded-full shrink-0">Aman</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-base rounded-lg border border-line/40">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-warnsoft flex items-center justify-center shrink-0">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#B8791C" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </div>
                            <div>
                                <div class="font-medium text-ink">Two-Factor Auth</div>
                                <div class="text-inksub text-[12px]">Belum diaktifkan</div>
                            </div>
                        </div>
                        <span class="text-[11.5px] text-warn font-medium bg-warnsoft px-2.5 py-0.5 rounded-full shrink-0">Direkomendasikan</span>
                    </div>
                </div>

                <!-- FORM PASSWORD -->
                <form x-show="showPasswordForm" x-cloak action="{{ route('profile.password') }}" method="POST" class="space-y-3 text-[13px] mt-2">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-inksub font-medium mb-1">Password Lama <span class="text-crit">*</span></label>
                        <input type="password" name="old_password" required placeholder="Masukkan password lama" class="w-full px-3 py-2 border border-line rounded-lg bg-base outline-none focus:ring-2 focus:ring-brand/30">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-inksub font-medium mb-1">Password Baru <span class="text-crit">*</span></label>
                            <input type="password" name="password" required placeholder="Min. 8 karakter" class="w-full px-3 py-2 border border-line rounded-lg bg-base outline-none focus:ring-2 focus:ring-brand/30">
                        </div>
                        <div>
                            <label class="block text-inksub font-medium mb-1">Konfirmasi Password <span class="text-crit">*</span></label>
                            <input type="password" name="password_confirmation" required placeholder="Ulangi password baru" class="w-full px-3 py-2 border border-line rounded-lg bg-base outline-none focus:ring-2 focus:ring-brand/30">
                        </div>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90">Perbarui Password</button>
                        <button type="button" @click="showPasswordForm = false" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- ROW 3: PREFERENSI NOTIFIKASI (FULL WIDTH PANJANG MEMBENTANG KE KIRI) -->
    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm w-full">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-semibold text-[15px] text-ink">Preferensi Notifikasi</h3>
            <span class="text-[11.5px] font-medium text-brand bg-brandsoft px-2.5 py-0.5 rounded-full">Email & Push Notif</span>
        </div>
        <div class="space-y-1 text-[13px]">
            <template x-for="pref in preferences" :key="pref.key">
                <div class="flex items-center justify-between py-3 border-b border-line last:border-0">
                    <div>
                        <div class="font-medium text-ink" x-text="pref.label"></div>
                        <div class="text-[12px] text-inksub" x-text="pref.desc"></div>
                    </div>
                    <button type="button" @click="togglePref(pref)"
                        class="w-10 h-5 rounded-full transition-colors relative shrink-0 cursor-pointer"
                        :class="pref.on ? 'bg-brand' : 'bg-line'">
                        <span class="absolute top-0.5 w-4 h-4 rounded-full bg-white shadow transition-all"
                            :class="pref.on ? 'left-5' : 'left-0.5'"></span>
                    </button>
                </div>
            </template>
        </div>
        <div class="mt-4 flex justify-end">
            <button type="button" @click="savePreferences()" class="px-4 py-2 bg-navy text-white text-[13px] font-medium rounded-lg hover:bg-navy2 transition shadow-sm">
                Simpan Preferensi
            </button>
        </div>
    </div>

    <!-- ROW 4: KOTAK SESI LOGOUT PANJANG (NGIKUTIN PREFERENSI NOTIFIKASI MEMBENTANG PENUH) -->
    <div class="bg-surface border border-line rounded-xl p-5 shadow-sm w-full flex items-center justify-between">
        <div>
            <h3 class="font-display font-semibold text-[15px] text-ink">Keluar Akun</h3>
            <p class="text-[12.5px] text-inksub mt-0.5">Selesaikan dan akhiri sesi penggunaan akun aplikasi Anda secara aman.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar (logout) dari sistem?')">
            @csrf
            <button type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-critsoft hover:bg-critsoft/80 border border-crit/30 text-crit font-display font-semibold rounded-lg transition shadow-sm text-[13.5px]">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Keluar Dari Sistem (Logout)</span>
            </button>
        </form>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div x-show="showToast" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="fixed bottom-6 right-6 bg-navy text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 text-[13px] z-50">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1E8A5F" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span>Preferensi notifikasi berhasil disimpan!</span>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/profile.js') }}"></script>
@endpush

<!-- MODAL DEPARTEMEN ADD/EDIT -->
<div x-show="modalType === 'dept'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Departemen' : 'Tambah Departemen'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/department/' + editItem?.id : '{{ route('master-data.department.store') }}'" method="POST" class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div>
                <label class="block text-inksub font-medium mb-1">Nama Departemen <span class="text-crit">*</span></label>
                <input type="text" name="nama" :value="editItem?.nama" required placeholder="contoh: Teknologi Informasi" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="2" placeholder="Deskripsi divisi..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none" x-text="editItem?.deskripsi"></textarea>
            </div>
            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL USER ADD/EDIT -->
<div x-show="modalType === 'user'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit User' : 'Tambah User'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/user/' + editItem?.id : '{{ route('master-data.user.store') }}'" method="POST" class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-inksub font-medium mb-1">Nama Lengkap <span class="text-crit">*</span></label>
                    <input type="text" name="nama" :value="editItem?.nama" required placeholder="Nama lengkap" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Email <span class="text-crit">*</span></label>
                    <input type="email" name="email" :value="editItem?.email" required placeholder="email@company.com" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-inksub font-medium mb-1">Role <span class="text-crit">*</span></label>
                    <select name="role" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                        <option value="admin" :selected="editItem?.role === 'admin'">Admin</option>
                        <option value="pic" :selected="editItem?.role === 'pic'">PIC</option>
                        <option value="supervisi" :selected="editItem?.role === 'supervisi'">Supervisi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Departemen</label>
                    <select name="department_id" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                        <option value="">-- Pilih --</option>
                        @foreach($departments as $d)
                        <option value="{{ $d->id }}" :selected="editItem?.department_id == '{{ $d->id }}'">{{ $d->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-inksub font-medium mb-1">Status Akun <span class="text-crit">*</span></label>
                <select name="status_aktif" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="1" :selected="editItem ? editItem?.status_aktif == 1 : true">Aktif</option>
                    <option value="0" :selected="editItem ? editItem?.status_aktif == 0 : false">Non-aktif</option>
                </select>
            </div>

            <!-- INFO BANNER TAMBAH USER -->
            <div x-show="!editItem" class="p-3 bg-brandsoft/60 border border-brand/20 text-brand text-[12.5px] rounded-lg flex items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Password awal user otomatis di-set ke: <strong class="font-mono font-semibold">12345678</strong></span>
            </div>

            <!-- EDIT PASSWORD FIELD -->
            <div x-show="editItem">
                <label class="block text-inksub font-medium mb-1">Password Baru (Kosongkan jika tidak ingin diubah)</label>
                <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            </div>
            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL APP ADD/EDIT -->
<div x-show="modalType === 'app'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Aplikasi' : 'Tambah Aplikasi'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/app/' + editItem?.id : '{{ route('master-data.app.store') }}'" method="POST" class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div>
                <label class="block text-inksub font-medium mb-1">Nama Aplikasi <span class="text-crit">*</span></label>
                <input type="text" name="nama" :value="editItem?.nama" required placeholder="contoh: Portal Karyawan" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">URL Aplikasi</label>
                <input type="url" name="url" :value="editItem?.url" placeholder="https://portal.company.com" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Status Aplikasi <span class="text-crit">*</span></label>
                <select name="status_aktif" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="1" :selected="editItem ? editItem?.status_aktif == 1 : true">Aktif</option>
                    <option value="0" :selected="editItem ? editItem?.status_aktif == 0 : false">Non-aktif</option>
                </select>
            </div>
            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL FEATURE ADD/EDIT -->
<div x-show="modalType === 'feat'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Fitur' : 'Tambah Fitur'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/feature/' + editItem?.id : '{{ route('master-data.feature.store') }}'" method="POST" class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div>
                <label class="block text-inksub font-medium mb-1">Aplikasi <span class="text-crit">*</span></label>
                <select name="apps_id" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="">-- Pilih Aplikasi --</option>
                    @foreach($apps as $a)
                    <option value="{{ $a->id }}" :selected="editItem?.apps_id == '{{ $a->id }}'">{{ $a->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Nama Fitur <span class="text-crit">*</span></label>
                <input type="text" name="feature" :value="editItem?.feature" required placeholder="contoh: Single Sign-On (SSO)" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Deskripsi Fitur</label>
                <textarea name="deskripsi_fitur" rows="2" placeholder="Penjelasan singkat fitur..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none" x-text="editItem?.deskripsi_fitur"></textarea>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Status Fitur <span class="text-crit">*</span></label>
                <select name="status_aktif" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="1" :selected="editItem ? editItem?.status_aktif == 1 : true">Aktif</option>
                    <option value="0" :selected="editItem ? editItem?.status_aktif == 0 : false">Non-aktif</option>
                </select>
            </div>
            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CATEGORY ADD/EDIT -->
<div x-show="modalType === 'cat'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-data="{
    catPriority: 'medium',
    catSla: 480,
    slaMap: { urgent: 60, high: 240, medium: 480, low: 1440 },
    syncSla(pri) {
        this.catPriority = pri;
        if (this.slaMap[pri]) {
            this.catSla = this.slaMap[pri];
        }
    }
}" x-effect="
    if (modalType === 'cat') {
        if (editItem) {
            catPriority = editItem.default_priority || 'medium';
            catSla = editItem.target_sla_minutes || slaMap[catPriority] || 480;
        } else {
            catPriority = 'medium';
            catSla = 480;
        }
    }
">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/category/' + editItem?.id : '{{ route('master-data.category.store') }}'" method="POST" class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div>
                <label class="block text-inksub font-medium mb-1">Nama Kategori <span class="text-crit">*</span></label>
                <input type="text" name="nama" :value="editItem?.nama" required placeholder="contoh: Akses & Login" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-inksub font-medium mb-1">Default Prioritas <span class="text-crit">*</span></label>
                    <select name="default_priority" x-model="catPriority" @change="syncSla($event.target.value)" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                        <option value="urgent">Urgent (1 Jam / 60 Mnt)</option>
                        <option value="high">High (4 Jam / 240 Mnt)</option>
                        <option value="medium">Medium (8 Jam / 480 Mnt)</option>
                        <option value="low">Low (24 Jam / 1440 Mnt)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Target SLA (Durasi) <span class="text-crit">*</span></label>
                    <div class="relative">
                        <input type="number" name="target_sla_minutes" x-model="catSla" min="1" required placeholder="480" class="w-full px-3 py-2 pr-14 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-inksub text-[11.5px] font-mono">Menit</span>
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="2" placeholder="Penjelasan masalah..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none" x-text="editItem?.deskripsi"></textarea>
            </div>
            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL SLA ADD/EDIT -->
<div x-show="modalType === 'sla'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Kebijakan SLA' : 'Tambah Kebijakan SLA'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/sla/' + editItem?.id : '{{ route('master-data.sla.store') }}'" method="POST" class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-inksub font-medium mb-1">Prioritas <span class="text-crit">*</span></label>
                    <select name="priority" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                        <option value="low" :selected="editItem?.priority === 'low'">Low</option>
                        <option value="medium" :selected="editItem?.priority === 'medium'">Medium</option>
                        <option value="high" :selected="editItem?.priority === 'high'">High</option>
                        <option value="urgent" :selected="editItem?.priority === 'urgent'">Urgent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Waktu (menit) <span class="text-crit">*</span></label>
                    <input type="number" min="1" name="response_time_minutes" :value="editItem?.response_time_minutes" required placeholder="60" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Status Kebijakan <span class="text-crit">*</span></label>
                <select name="status_aktif" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="1" :selected="editItem ? editItem?.status_aktif == 1 : true">Aktif</option>
                    <option value="0" :selected="editItem ? editItem?.status_aktif == 0 : false">Non-aktif</option>
                </select>
            </div>
            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PIC ADD/EDIT -->
<div x-show="modalType === 'pic'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit PIC' : 'Tambah PIC'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/pic/' + editItem?.id : '{{ route('master-data.pic.store') }}'" method="POST"
              x-data="{ 
                userId: '', 
                appId: '', 
                status: '1',
                searchPic: '',
                showPicDropdown: false,
                picUsers: {{ json_encode($users->where('role', '!=', 'user')->map(fn($u) => ['id' => (string)$u->id, 'nama' => $u->nama, 'role' => $u->role])->values()) }},
                get filteredPicUsers() {
                    if (!this.searchPic || !this.searchPic.trim()) return [];
                    const q = this.searchPic.toLowerCase().trim();
                    const selected = this.picUsers.find(u => String(u.id) === String(this.userId));
                    if (selected && this.searchPic === selected.nama + ' (' + selected.role + ')') {
                        return [];
                    }
                    return this.picUsers.filter(u => u.nama.toLowerCase().includes(q) || u.role.toLowerCase().includes(q));
                },
                selectPicUser(u) {
                    this.userId = u.id;
                    this.searchPic = u.nama + ' (' + u.role + ')';
                    this.showPicDropdown = false;
                    this.showWarning = false;
                },
                showWarning: false,
                existingPics: {{ json_encode($pics->filter(fn($p) => (bool)$p->status_aktif)->map(fn($p) => ['id' => (string)$p->id, 'user_id' => (string)$p->user_id, 'apps_id' => $p->apps_id ? (string)$p->apps_id : ''])->values()) }},
                get isDuplicate() {
                    if (!this.userId || this.status != '1') return false;
                    const uId = String(this.userId);
                    const aId = this.appId ? String(this.appId) : '';
                    const editId = this.editItem ? String(this.editItem.id) : null;
                    return this.existingPics.some(p => 
                        String(p.user_id) === uId && 
                        String(p.apps_id || '') === aId && 
                        (!editId || String(p.id) !== editId)
                    );
                }
              }"
              x-effect="userId = editItem ? (editItem?.user_id || '') : ''; searchPic = editItem ? (editItem?.user?.nama ? editItem.user.nama + (editItem.user.role ? ' (' + editItem.user.role + ')' : '') : '') : ''; appId = editItem ? (editItem?.apps_id || '') : ''; status = editItem ? (editItem?.status_aktif == 1 || editItem?.status_aktif === true ? '1' : '0') : '1'; showWarning = false"
              @submit.prevent="if (isDuplicate) { showWarning = true; } else { $el.submit(); }"
              class="p-6 space-y-4 text-[13px]">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="relative" @click.outside="showPicDropdown = false">
                <label class="block text-inksub font-medium mb-1">User (Teknisi) <span class="text-crit">*</span></label>
                <input type="hidden" name="user_id" x-model="userId">
                <input type="hidden" name="nama_pic" x-model="searchPic">
                <div class="relative">
                    <input type="text" 
                           x-model="searchPic" 
                           @input="showPicDropdown = searchPic.trim().length > 0; if (!searchPic) userId = ''" 
                           placeholder="Ketik nama teknisi atau nama PIC baru..." 
                           required 
                           class="w-full px-3 py-2 pr-16 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1">
                        <button type="button" x-show="userId || searchPic" @click.stop="userId = ''; searchPic = ''; showPicDropdown = true" class="p-1 text-inksub hover:text-ink text-xs font-bold" title="Hapus pilihan">✕</button>
                        <button type="button" @click.stop="showPicDropdown = !showPicDropdown" class="p-1 text-inksub hover:text-ink" title="Tampilkan daftar">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    </div>
                </div>
                
                <!-- DROPDOWN SEARCH RESULTS & FULL LIST -->
                <div x-show="showPicDropdown && filteredPicUsers.length > 0" 
                     x-cloak
                     class="absolute left-0 right-0 mt-1 max-h-52 overflow-y-auto bg-surface border border-line rounded-lg shadow-xl z-30 divide-y divide-line text-[13px]">
                    <template x-for="u in filteredPicUsers" :key="u.id">
                        <div @click="selectPicUser(u)" class="p-2.5 hover:bg-brandsoft/60 cursor-pointer transition flex items-center justify-between" :class="userId == u.id ? 'bg-brandsoft/80 font-bold' : ''">
                            <span class="font-medium text-ink" x-text="u.nama"></span>
                            <span class="text-[11px] font-mono text-inksub px-2 py-0.5 rounded bg-base uppercase" x-text="u.role"></span>
                        </div>
                    </template>
                </div>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Aplikasi</label>
                <select name="apps_id" x-model="appId" @change="showWarning = false" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="" :selected="!editItem">-- Semua Aplikasi --</option>
                    @foreach($apps as $a)
                    <option value="{{ $a->id }}" :selected="editItem?.apps_id == '{{ $a->id }}'">{{ $a->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Status PIC <span class="text-crit">*</span></label>
                <select name="status_aktif" x-model="status" @change="showWarning = false" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <option value="1">Aktif</option>
                    <option value="0">Non-aktif</option>
                </select>
            </div>

            <!-- BANNER ALERT PERINGATAN GANDA PIC (LANGSUNG DI DALAM KOTAK MODAL) -->
            <div x-show="isDuplicate || showWarning" x-cloak
                 class="p-3.5 bg-critsoft text-crit border border-crit/40 rounded-xl text-[12.5px] flex items-start gap-2.5 shadow-sm">
                <svg class="shrink-0 mt-0.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <div>
                    <strong class="block font-semibold text-[13px] mb-0.5">⚠️ Peringatan PIC Aktif Duplikat!</strong>
                    User tersebut sudah terdaftar sebagai <u>PIC AKTIF</u> pada aplikasi ini. Pendaftaran ganda aktif di aplikasi yang sama tidak diperbolehkan.
                </div>
            </div>

            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base text-ink">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90 transition shadow-sm">
                    <span x-text="editItem ? 'Simpan' : 'Tambah'">Tambah</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- CONFIRM DELETE DIALOG -->
<div x-show="deleteFormAction !== null" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl border border-line shadow-xl w-full max-w-sm p-6 text-center" @click.outside="closeDelete()">
        <div class="w-12 h-12 bg-critsoft rounded-full flex items-center justify-center mx-auto mb-4">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#C1382E" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
        </div>
        <h3 class="font-display font-semibold text-[16px] mb-1">Hapus Data?</h3>
        <p class="text-inksub text-[13px] mb-5" x-text="'Data \'' + deleteItemName + '\' akan dihapus secara permanen.'"></p>
        <form :action="deleteFormAction" method="POST" class="flex gap-2 justify-center">
            @csrf
            @method('DELETE')
            <button type="button" @click="closeDelete()" class="px-5 py-2 border border-line rounded-lg text-[13px] hover:bg-base">Batal</button>
            <button type="submit" class="px-5 py-2 bg-crit text-white rounded-lg text-[13px] font-medium hover:bg-crit/90">Ya, Hapus</button>
        </form>
    </div>
</div>

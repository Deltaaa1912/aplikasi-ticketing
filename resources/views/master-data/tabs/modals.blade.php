<!-- MODAL DEPARTEMEN ADD/EDIT -->
<div x-show="modalType === 'dept'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Departemen' : 'Tambah Departemen'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/department/' + editItem?.id : '{{ route('master-data.department.store') }}'" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
                <div>
                    <label class="block text-inksub font-medium mb-1">Nama Departemen <span class="text-crit">*</span></label>
                    <input type="text" name="nama" :value="editItem?.nama" required placeholder="contoh: Teknologi Informasi" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" placeholder="Deskripsi divisi..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none" x-text="editItem?.deskripsi"></textarea>
                </div>
            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL USER ADD/EDIT -->
<div x-show="modalType === 'user'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit User' : 'Tambah User'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/user/' + editItem?.id : '{{ route('master-data.user.store') }}'" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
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
            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL APP ADD/EDIT -->
<div x-show="modalType === 'app'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
     x-data="{
        appName: '',
        kodeTiket: '',
        deskripsiApp: '',
        get autoPrefix() {
            if (this.kodeTiket && this.kodeTiket.trim()) {
                return this.kodeTiket.trim().toUpperCase().replace(/-(20\d{2}|XXXX|\d{4})+$/i, '').replace(/-+$/, '');
            }
            if (!this.appName || !this.appName.trim()) return 'TCK-APP';
            const clean = this.appName.replace(/[^a-zA-Z0-9\s]/g, '').toUpperCase().trim();
            const words = clean.split(/\s+/).filter(Boolean);
            const filtered = words.filter(w => !['APLIKASI', 'SISTEM', 'DAN', 'DI', 'PADA'].includes(w));
            const target = filtered.length ? filtered : words;
            let code = 'APP';
            if (target.length === 1) {
                code = target[0].substring(0, 6);
            } else if (target.length === 2 && target[1].length <= 4) {
                code = target[0].charAt(0) + target[1];
            } else {
                code = target.map(w => w.charAt(0)).join('').substring(0, 6);
            }
            return 'TCK-' + (code || 'APP');
        }
     }"
     x-effect="
        if (modalType === 'app') {
            appName = editItem ? (editItem.nama || '') : '';
            kodeTiket = editItem ? (editItem.kode_tiket || '') : '';
            deskripsiApp = editItem ? (editItem.deskripsi || '') : '';
        }
     ">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Aplikasi' : 'Tambah Aplikasi'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/app/' + editItem?.id : '{{ route('master-data.app.store') }}'" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-inksub font-medium mb-1">Nama Aplikasi <span class="text-crit">*</span></label>
                        <input type="text" name="nama" x-model="appName" required placeholder="contoh: Website DJKI" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    </div>
                    <div>
                        <label class="block text-inksub font-medium mb-1">Kode Nomor Tiket <span class="text-[11px] font-normal text-inksub">(Opsional)</span></label>
                        <input type="text" name="kode_tiket" x-model="kodeTiket" placeholder="Kosongkan = Otomatis" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-mono uppercase">
                        <span class="text-[11px] text-brand font-mono mt-1 block">Format: <strong x-text="`${autoPrefix}-0001`"></strong></span>
                    </div>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Detail Deskripsi Aplikasi <span class="text-crit">*</span></label>
                    <textarea name="deskripsi" x-model="deskripsiApp" rows="3" required placeholder="Jelaskan fungsi atau layanan dari aplikasi ini (akan tampil kepada pelapor saat membuat tiket)..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-inksub font-medium mb-1">URL Aplikasi</label>
                        <input type="url" name="url" :value="editItem?.url" placeholder="https://dgip.go.id" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    </div>
                    <div>
                        <label class="block text-inksub font-medium mb-1">Status Aplikasi <span class="text-crit">*</span></label>
                        <select name="status_aktif" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                            <option value="1" :selected="editItem ? editItem?.status_aktif == 1 : true">Aktif</option>
                            <option value="0" :selected="editItem ? editItem?.status_aktif == 0 : false">Non-aktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL FEATURE ADD/EDIT -->
<div x-show="modalType === 'feat'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Fitur' : 'Tambah Fitur'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/feature/' + editItem?.id : '{{ route('master-data.feature.store') }}'" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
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
            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CATEGORY ADD/EDIT -->
<div x-show="modalType === 'cat'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-data="{
    catPriority: 'medium',
    catSlaValue: 8,
    catSlaUnit: 'hours',
    catSlaExtraHours: 0,
    catSlaExtraMins: 0,
    slaPresetMap: {
        urgent: { value: 1, unit: 'hours' },
        high: { value: 4, unit: 'hours' },
        medium: { value: 8, unit: 'hours' },
        low: { value: 1, unit: 'days' }
    },
    get computedCatSlaMinutes() {
        const val = Math.max(0, parseInt(this.catSlaValue) || 0);
        const extraH = this.catSlaUnit === 'days' ? Math.max(0, Math.min(23, parseInt(this.catSlaExtraHours) || 0)) : 0;
        const extraM = this.catSlaUnit === 'minutes' ? 0 : Math.max(0, Math.min(59, parseInt(this.catSlaExtraMins) || 0));
        let total = val;
        if (this.catSlaUnit === 'days') total = (val * 1440) + (extraH * 60) + extraM;
        else if (this.catSlaUnit === 'hours') total = (val * 60) + extraM;
        return Math.max(1, total);
    },
    syncSla(pri) {
        this.catPriority = pri;
        if (this.slaPresetMap[pri]) {
            this.catSlaValue = this.slaPresetMap[pri].value;
            this.catSlaUnit = this.slaPresetMap[pri].unit;
            this.catSlaExtraHours = 0;
            this.catSlaExtraMins = 0;
        }
    }
}" x-effect="
    if (modalType === 'cat') {
        if (editItem) {
            catPriority = editItem.default_priority || 'medium';
            const mins = parseInt(editItem.target_sla_minutes) || 480;
            if (mins >= 1440) {
                catSlaValue = Math.floor(mins / 1440);
                catSlaUnit = 'days';
                catSlaExtraHours = Math.floor((mins % 1440) / 60);
                catSlaExtraMins = mins % 60;
            } else if (mins >= 60) {
                catSlaValue = Math.floor(mins / 60);
                catSlaUnit = 'hours';
                catSlaExtraHours = 0;
                catSlaExtraMins = mins % 60;
            } else {
                catSlaValue = mins;
                catSlaUnit = 'minutes';
                catSlaExtraHours = 0;
                catSlaExtraMins = 0;
            }
        } else {
            catPriority = 'medium';
            catSlaValue = 8;
            catSlaUnit = 'hours';
            catSlaExtraHours = 0;
            catSlaExtraMins = 0;
        }
    }
">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/category/' + editItem?.id : '{{ route('master-data.category.store') }}'" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <input type="hidden" name="target_sla_minutes" :value="computedCatSlaMinutes">
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-inksub font-medium mb-1">Nama Kategori <span class="text-crit">*</span></label>
                        <input type="text" name="nama" :value="editItem?.nama" required placeholder="contoh: Akses & Login" class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    </div>
                    <div>
                        <label class="block text-inksub font-medium mb-1">Default Prioritas <span class="text-crit">*</span></label>
                        <select name="default_priority" x-model="catPriority" @change="syncSla($event.target.value)" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                            <option value="urgent">Urgent (1 Jam)</option>
                            <option value="high">High (4 Jam)</option>
                            <option value="medium">Medium (8 Jam)</option>
                            <option value="low">Low (1 Hari / 24 Jam)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Target SLA (Durasi) <span class="text-crit">*</span></label>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <input type="number" x-model="catSlaValue" min="1" required placeholder="1" class="w-16 px-2.5 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none text-center">
                        <select x-model="catSlaUnit" @change="if (catSlaUnit !== 'days') catSlaExtraHours = 0; if (catSlaUnit === 'minutes') catSlaExtraMins = 0" class="w-24 px-2.5 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium text-ink">
                            <option value="minutes">Menit</option>
                            <option value="hours">Jam</option>
                            <option value="days">Hari</option>
                        </select>
                        <template x-if="catSlaUnit === 'days'">
                            <div class="flex items-center gap-1">
                                <input type="number" x-model="catSlaExtraHours" min="0" max="23" placeholder="0" class="w-14 px-2 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none text-center">
                                <span class="text-[12px] text-inksub font-medium whitespace-nowrap">Jam</span>
                            </div>
                        </template>
                        <template x-if="catSlaUnit !== 'minutes'">
                            <div class="flex items-center gap-1">
                                <input type="number" x-model="catSlaExtraMins" min="0" max="59" placeholder="0" class="w-14 px-2 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none text-center">
                                <span class="text-[12px] text-inksub font-medium whitespace-nowrap">Menit</span>
                            </div>
                        </template>
                    </div>
                    <div class="text-[11px] text-inksub mt-1 font-mono" x-text="`Total: ${computedCatSlaMinutes} menit`"></div>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" placeholder="Penjelasan masalah..." class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none" x-text="editItem?.deskripsi"></textarea>
                </div>
            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL SLA ADD/EDIT -->
<div x-show="modalType === 'sla'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-data="{
    slaValue: 1,
    slaUnit: 'hours',
    slaExtraHours: 0,
    slaExtraMins: 0,
    get computedSlaMinutes() {
        const val = Math.max(0, parseInt(this.slaValue) || 0);
        const extraH = this.slaUnit === 'days' ? Math.max(0, Math.min(23, parseInt(this.slaExtraHours) || 0)) : 0;
        const extraM = this.slaUnit === 'minutes' ? 0 : Math.max(0, Math.min(59, parseInt(this.slaExtraMins) || 0));
        let total = val;
        if (this.slaUnit === 'days') total = (val * 1440) + (extraH * 60) + extraM;
        else if (this.slaUnit === 'hours') total = (val * 60) + extraM;
        return Math.max(1, total);
    }
}" x-effect="
    if (modalType === 'sla') {
        if (editItem) {
            const mins = parseInt(editItem.response_time_minutes) || 60;
            if (mins >= 1440) {
                slaValue = Math.floor(mins / 1440);
                slaUnit = 'days';
                slaExtraHours = Math.floor((mins % 1440) / 60);
                slaExtraMins = mins % 60;
            } else if (mins >= 60) {
                slaValue = Math.floor(mins / 60);
                slaUnit = 'hours';
                slaExtraHours = 0;
                slaExtraMins = mins % 60;
            } else {
                slaValue = mins;
                slaUnit = 'minutes';
                slaExtraHours = 0;
                slaExtraMins = 0;
            }
        } else {
            slaValue = 1;
            slaUnit = 'hours';
            slaExtraHours = 0;
            slaExtraMins = 0;
        }
    }
">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit Kebijakan SLA' : 'Tambah Kebijakan SLA'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/sla/' + editItem?.id : '{{ route('master-data.sla.store') }}'" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <input type="hidden" name="response_time_minutes" :value="computedSlaMinutes">
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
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
                        <label class="block text-inksub font-medium mb-1">Status Kebijakan <span class="text-crit">*</span></label>
                        <select name="status_aktif" required class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                            <option value="1" :selected="editItem ? editItem?.status_aktif == 1 : true">Aktif</option>
                            <option value="0" :selected="editItem ? editItem?.status_aktif == 0 : false">Non-aktif</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Target Waktu SLA <span class="text-crit">*</span></label>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <input type="number" min="1" x-model="slaValue" required placeholder="1" class="w-16 px-2.5 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none text-center">
                        <select x-model="slaUnit" @change="if (slaUnit !== 'days') slaExtraHours = 0; if (slaUnit === 'minutes') slaExtraMins = 0" class="w-24 px-2.5 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium text-ink">
                            <option value="minutes">Menit</option>
                            <option value="hours">Jam</option>
                            <option value="days">Hari</option>
                        </select>
                        <template x-if="slaUnit === 'days'">
                            <div class="flex items-center gap-1">
                                <input type="number" min="0" max="23" x-model="slaExtraHours" placeholder="0" class="w-14 px-2 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none text-center">
                                <span class="text-[12px] text-inksub font-medium whitespace-nowrap">Jam</span>
                            </div>
                        </template>
                        <template x-if="slaUnit !== 'minutes'">
                            <div class="flex items-center gap-1">
                                <input type="number" min="0" max="59" x-model="slaExtraMins" placeholder="0" class="w-14 px-2 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none text-center">
                                <span class="text-[12px] text-inksub font-medium whitespace-nowrap">Menit</span>
                            </div>
                        </template>
                    </div>
                    <div class="text-[11px] text-inksub mt-1 font-mono" x-text="`Konversi: ${computedSlaMinutes} menit`"></div>
                </div>
            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
                <button type="button" @click="closeModal()" class="px-4 py-2 border border-line rounded-lg hover:bg-base">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand text-white font-medium rounded-lg hover:bg-brand/90" x-text="editItem ? 'Simpan' : 'Tambah'"></button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PIC ADD/EDIT -->
<div x-show="modalType === 'pic'" x-cloak class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-xl shadow-xl border border-line w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden" @click.outside="closeModal()">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between shrink-0 bg-surface">
            <h3 class="font-display font-semibold text-[16px]" x-text="editItem ? 'Edit PIC' : 'Tambah PIC'"></h3>
            <button @click="closeModal()" class="text-inksub hover:text-ink text-lg">✕</button>
        </div>
        <form :action="editItem ? '/master-data/pic/' + editItem?.id : '{{ route('master-data.pic.store') }}'" method="POST"
              x-data="{ 
                userId: '', 
                appId: '', 
                status: '1',
                skills: [],
                skillInput: '',
                showSkillDropdown: false,
                availableSkills: {{ json_encode($availableSkills ?? []) }},
                get filteredSkills() {
                    const q = (this.skillInput || '').toLowerCase().trim();
                    return this.availableSkills.filter(s => {
                        const already = this.skills.some(sel => sel.toLowerCase() === s.toLowerCase());
                        if (already) return false;
                        return !q || s.toLowerCase().includes(q);
                    });
                },
                addSkill(val) {
                    const clean = (val || '').trim();
                    if (!clean) return;
                    const exists = this.skills.some(s => s.toLowerCase() === clean.toLowerCase());
                    if (!exists) {
                        this.skills.push(clean);
                    }
                    if (!this.availableSkills.some(s => s.toLowerCase() === clean.toLowerCase())) {
                        this.availableSkills.push(clean);
                    }
                    this.skillInput = '';
                    this.showSkillDropdown = false;
                },
                removeSkill(idx) {
                    this.skills.splice(idx, 1);
                },
                searchPic: '',
                emailPic: '',
                nipPic: '',
                waPic: '',
                showPicDropdown: false,
                picUsers: {{ json_encode($users->where('role', '!=', 'user')->map(fn($u) => ['id' => (string)$u->id, 'nama' => $u->nama, 'email' => $u->email ?? '', 'nip' => $u->nip ?? '', 'no_wa' => $u->no_wa ?? '', 'role' => $u->role])->values()) }},
                get filteredPicUsers() {
                    if (!this.searchPic || !this.searchPic.trim()) return [];
                    const q = this.searchPic.toLowerCase().trim();
                    const selected = this.picUsers.find(u => String(u.id) === String(this.userId));
                    if (selected && this.searchPic === selected.nama + ' (' + selected.role + ')') {
                        return [];
                    }
                    return this.picUsers.filter(u => u.nama.toLowerCase().includes(q) || (u.email && u.email.toLowerCase().includes(q)) || (u.nip && u.nip.toLowerCase().includes(q)) || u.role.toLowerCase().includes(q));
                },
                selectPicUser(u) {
                    this.userId = u.id;
                    this.searchPic = u.nama + ' (' + u.role + ')';
                    this.emailPic = u.email || '';
                    this.nipPic = u.nip || '';
                    this.waPic = u.no_wa || '';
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
              x-effect="userId = editItem ? (editItem?.user_id || '') : ''; searchPic = editItem ? (editItem?.user?.nama ? editItem.user.nama + (editItem.user.role ? ' (' + editItem.user.role + ')' : '') : '') : ''; emailPic = editItem ? (editItem?.user?.email || '') : ''; nipPic = editItem ? (editItem?.user?.nip || '') : ''; waPic = editItem ? (editItem?.user?.no_wa || '') : ''; appId = editItem ? (editItem?.apps_id || '') : ''; skills = editItem && Array.isArray(editItem?.skills) ? [...editItem.skills] : []; skillInput = ''; showSkillDropdown = false; status = editItem ? (editItem?.status_aktif == 1 || editItem?.status_aktif === true ? '1' : '0') : '1'; showWarning = false"
              @submit.prevent="if (skillInput && skillInput.trim()) { addSkill(skillInput); } if (isDuplicate) { showWarning = true; } else { $nextTick(() => $el.submit()); }"
              class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <template x-if="editItem"><input type="hidden" name="_method" value="PUT"></template>
            <div class="p-6 space-y-4 text-[13px] overflow-y-auto flex-1">
            <div class="relative" @click.outside="showPicDropdown = false">
                <label class="block text-inksub font-medium mb-1">User (Teknisi) <span class="text-crit">*</span></label>
                <input type="hidden" name="user_id" x-model="userId">
                <input type="hidden" name="nama_pic" x-model="searchPic">
                <div class="relative">
                    <input type="text" 
                           x-model="searchPic" 
                           @input="showPicDropdown = searchPic.trim().length > 0; if (!searchPic) { userId = ''; emailPic = ''; nipPic = ''; waPic = ''; }" 
                           placeholder="Ketik nama teknisi atau nama PIC baru..." 
                           required 
                           class="w-full px-3 py-2 pr-16 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1">
                        <button type="button" x-show="userId || searchPic" @click.stop="userId = ''; searchPic = ''; emailPic = ''; nipPic = ''; waPic = ''; showPicDropdown = true" class="p-1 text-inksub hover:text-ink text-xs font-bold" title="Hapus pilihan">✕</button>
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
                            <div>
                                <div class="font-medium text-ink" x-text="u.nama"></div>
                                <div class="text-[11px] font-mono text-inksub" x-text="u.email"></div>
                            </div>
                            <span class="text-[11px] font-mono text-inksub px-2 py-0.5 rounded bg-base uppercase" x-text="u.role"></span>
                        </div>
                    </template>
                </div>
            </div>
            <div>
                <label class="block text-inksub font-medium mb-1">Email PIC <span class="text-crit">*</span></label>
                <input type="email"
                       name="email_pic"
                       x-model="emailPic"
                       required
                       placeholder="contoh: teknisi@dgip.go.id"
                       class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                <span class="text-[11px] text-inksub mt-1 block">Otomatis terisi jika memilih teknisi yang sudah ada, atau ketik email untuk PIC baru.</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-inksub font-medium mb-1">NIP</label>
                    <input type="text"
                           name="nip_pic"
                           x-model="nipPic"
                           maxlength="50"
                           placeholder="Contoh: 199501012020121001"
                           class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-mono text-[12.5px]">
                </div>
                <div>
                    <label class="block text-inksub font-medium mb-1">Nomor WhatsApp</label>
                    <input type="text"
                           name="no_wa_pic"
                           x-model="waPic"
                           maxlength="30"
                           placeholder="Contoh: 081234567890"
                           class="w-full px-3 py-2 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none font-mono text-[12.5px]">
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
            <div class="relative" @click.outside="showSkillDropdown = false">
                <label class="block text-inksub font-medium mb-1">Skill / Keahlian PIC</label>
                <template x-for="(sk, idx) in skills" :key="idx">
                    <input type="hidden" name="skills[]" :value="sk">
                </template>
                <div class="flex flex-wrap gap-1.5 mb-2" x-show="skills.length > 0">
                    <template x-for="(sk, idx) in skills" :key="idx">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brandsoft text-brand text-[11.5px] font-medium">
                            <span x-text="sk"></span>
                            <button type="button" @click="removeSkill(idx)" class="hover:text-crit font-bold leading-none ml-0.5" title="Hapus skill">×</button>
                        </span>
                    </template>
                </div>
                <div class="relative flex gap-1.5">
                    <div class="relative flex-1">
                        <input type="text"
                               x-model="skillInput"
                               @focus="showSkillDropdown = true"
                               @input="showSkillDropdown = true"
                               @keydown.enter.prevent="if (skillInput.trim()) addSkill(skillInput)"
                               placeholder="Pilih dari daftar atau ketik skill baru lalu Enter..."
                               class="w-full px-3 py-2 pr-8 border border-line rounded-lg bg-base focus:ring-2 focus:ring-brand/30 outline-none">
                        <button type="button" @click.stop="showSkillDropdown = !showSkillDropdown"
                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-inksub hover:text-ink" title="Tampilkan daftar skill">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    </div>
                    <button type="button"
                            x-show="skillInput && skillInput.trim().length > 0"
                            @click="addSkill(skillInput)"
                            class="px-3 py-2 bg-brand text-white text-[12px] font-medium rounded-lg hover:bg-brand/90 transition whitespace-nowrap">
                        + Tambah
                    </button>
                </div>
                <div x-show="showSkillDropdown && (filteredSkills.length > 0 || (skillInput && skillInput.trim().length > 0))"
                     x-cloak
                     class="absolute left-0 right-0 mt-1 max-h-44 overflow-y-auto bg-surface border border-line rounded-lg shadow-xl z-30 divide-y divide-line text-[12.5px]">
                    <template x-for="sk in filteredSkills" :key="sk">
                        <div @click="addSkill(sk)" class="px-3 py-2 hover:bg-brandsoft/60 cursor-pointer transition flex items-center justify-between">
                            <span class="text-ink font-medium" x-text="sk"></span>
                            <span class="text-[11px] text-brand font-semibold">+ Pilih</span>
                        </div>
                    </template>
                    <template x-if="skillInput && skillInput.trim().length > 0 && !availableSkills.some(s => s.toLowerCase() === skillInput.trim().toLowerCase()) && !skills.some(s => s.toLowerCase() === skillInput.trim().toLowerCase())">
                        <div @click="addSkill(skillInput)" class="px-3 py-2 bg-base/60 hover:bg-brandsoft/60 cursor-pointer transition text-brand font-medium">
                            + Tambah skill baru: "<span x-text="skillInput.trim()"></span>"
                        </div>
                    </template>
                </div>
                <span class="text-[11px] text-inksub mt-1 block">Bisa memilih lebih dari satu skill atau mengetik skill baru.</span>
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

            </div>
            <div class="px-6 py-3.5 border-t border-line flex justify-end gap-2 shrink-0 bg-surface text-[13px]">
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
        <p class="text-inksub text-[13px] mb-5 break-words [overflow-wrap:anywhere]" x-text="'Data \'' + (deleteItemName && deleteItemName.length > 80 ? deleteItemName.slice(0, 80) + '...' : deleteItemName) + '\' akan dihapus secara permanen.'"></p>
        <form :action="deleteFormAction" method="POST" class="flex gap-2 justify-center">
            @csrf
            @method('DELETE')
            <button type="button" @click="closeDelete()" class="px-5 py-2 border border-line rounded-lg text-[13px] hover:bg-base">Batal</button>
            <button type="submit" class="px-5 py-2 bg-crit text-white rounded-lg text-[13px] font-medium hover:bg-crit/90">Ya, Hapus</button>
        </form>
    </div>
</div>

// State Management & Mock Database berdasarkan ERD erd_fixed.mermaid & Migrasi Database Laravel

window.TicketingApp = function() {
    return {
        // Shared State
        dateFilter: '7 hari terakhir',
        searchQuery: '',
        statusFilter: 'Semua status',
        priorityFilter: 'Semua prioritas',
        appFilter: 'Semua apps',
        currentPage: 1,
        perPage: 6,

        // Data Tables (Synchronized with LocalStorage)
        departments: [],
        users: [],
        pics: [],
        manajemenApps: [],
        features: [],
        troubleCategories: [],
        slaPolicies: [],
        tickets: [],
        statusHistories: [],
        assignmentLogs: [],

        // Modal States
        activeModal: null, // 'create', 'detail', 'status'
        selectedTicket: null,

        // Form Fields (Create Ticket)
        newTicket: {
            user_id: '',
            apps_id: '',
            feature_id: '',
            trouble_category_id: '',
            priority: 'medium',
            description: ''
        },

        // Form Fields (Update Status / Assign PIC)
        statusUpdate: {
            new_status: '',
            pic_id: '',
            note: ''
        },

        init() {
            this.loadInitialData();
        },

        loadInitialData() {
            const savedTickets = localStorage.getItem('app_tickets_v1');
            if (savedTickets) {
                this.tickets = JSON.parse(savedTickets);
                this.statusHistories = JSON.parse(localStorage.getItem('app_histories_v1') || '[]');
                this.assignmentLogs = JSON.parse(localStorage.getItem('app_logs_v1') || '[]');
            } else {
                this.seedInitialData();
            }

            // Reference Data
            this.departments = [
                { id: 'dep-1', nama: 'Teknologi Informasi', deskripsi: 'Divisi IT Support & Development' },
                { id: 'dep-2', nama: 'Sumber Daya Manusia', deskripsi: 'Divisi HR & Payroll' },
                { id: 'dep-3', nama: 'Keuangan & Akuntansi', deskripsi: 'Divisi Finance & Accounting' },
                { id: 'dep-4', nama: 'Operasional', deskripsi: 'Divisi Ops & Logistik' }
            ];

            this.users = [
                { id: 'usr-1', nama: 'Adi Nugraha', email: 'adi.nugraha@company.com', role: 'admin', department_id: 'dep-1' },
                { id: 'usr-2', nama: 'Budi Santoso', email: 'budi.s@company.com', role: 'user', department_id: 'dep-2' },
                { id: 'usr-3', nama: 'Citra Dewi', email: 'citra.d@company.com', role: 'user', department_id: 'dep-3' },
                { id: 'usr-4', nama: 'Dedi Kurniawan', email: 'dedi.k@company.com', role: 'supervisi', department_id: 'dep-1' },
                { id: 'usr-5', nama: 'Rahmat Hidayat', email: 'rahmat.h@company.com', role: 'pic', department_id: 'dep-1' },
                { id: 'usr-6', nama: 'Sinta Nuraini', email: 'sinta.n@company.com', role: 'pic', department_id: 'dep-1' },
                { id: 'usr-7', nama: 'Bayu Wicaksono', email: 'bayu.w@company.com', role: 'pic', department_id: 'dep-1' },
                { id: 'usr-8', nama: 'Dewi Puspita', email: 'dewi.p@company.com', role: 'pic', department_id: 'dep-1' }
            ];

            this.manajemenApps = [
                { id: 'app-1', nama: 'Portal Karyawan', url: 'https://portal.company.com' },
                { id: 'app-2', nama: 'Sistem Payroll', url: 'https://payroll.company.com' },
                { id: 'app-3', nama: 'Aplikasi HRIS', url: 'https://hris.company.com' },
                { id: 'app-4', nama: 'ERP Internal', url: 'https://erp.company.com' }
            ];

            this.features = [
                { id: 'feat-1', apps_id: 'app-1', feature: 'Single Sign-On (SSO)', deskripsi_fitur: 'Modul Autentikasi Terpusat' },
                { id: 'feat-2', apps_id: 'app-2', feature: 'Download Slip Gaji', deskripsi_fitur: 'Modul Generasi & Cetak Slip Gaji' },
                { id: 'feat-3', apps_id: 'app-3', feature: 'Approval Cuti', deskripsi_fitur: 'Modul Pengajuan & Perizinan Cuti' },
                { id: 'feat-4', apps_id: 'app-4', feature: 'Export Laporan', deskripsi_fitur: 'Modul Export Excel/PDF Laporan Keuangan' }
            ];

            this.troubleCategories = [
                { id: 'cat-1', nama: 'Akses & Login', deskripsi: 'Masalah akun, sso, & autentikasi', default_priority: 'urgent' },
                { id: 'cat-2', nama: 'Bug Sistem', deskripsi: 'Fungsi error atau tidak sesuai', default_priority: 'high' },
                { id: 'cat-3', nama: 'Permintaan Data', deskripsi: 'Permintaan perbaikan/reset data', default_priority: 'medium' },
                { id: 'cat-4', nama: 'Jaringan & Server', deskripsi: 'Koneksi lambat atau rtt timeout', default_priority: 'urgent' },
                { id: 'cat-5', nama: 'Lainnya', deskripsi: 'Pertanyaan atau bantuan umum', default_priority: 'low' }
            ];

            this.slaPolicies = [
                { id: 'sla-1', priority: 'urgent', response_time_minutes: 60 },
                { id: 'sla-2', priority: 'high', response_time_minutes: 240 },
                { id: 'sla-3', priority: 'medium', response_time_minutes: 480 },
                { id: 'sla-4', priority: 'low', response_time_minutes: 1440 }
            ];

            this.pics = [
                { id: 'pic-1', user_id: 'usr-5', nama: 'Rahmat Hidayat', apps_id: 'app-1', status_aktif: true },
                { id: 'pic-2', user_id: 'usr-6', nama: 'Sinta Nuraini', apps_id: 'app-2', status_aktif: true },
                { id: 'pic-3', user_id: 'usr-7', nama: 'Bayu Wicaksono', apps_id: 'app-3', status_aktif: true },
                { id: 'pic-4', user_id: 'usr-8', nama: 'Dewi Puspita', apps_id: 'app-4', status_aktif: true }
            ];
        },

        seedInitialData() {
            const initialTickets = [
                {
                    id: 'tck-142',
                    ticket_number: 'TCK-2026-0142',
                    user_id: 'usr-2',
                    userName: 'Budi Santoso',
                    pic_id: 'pic-1',
                    picName: 'Rahmat Hidayat',
                    trouble_category_id: 'cat-1',
                    categoryName: 'Akses & Login',
                    apps_id: 'app-1',
                    appName: 'Portal Karyawan',
                    feature_id: 'feat-1',
                    featureName: 'Single Sign-On (SSO)',
                    priority: 'urgent',
                    description: 'Gagal login SSO setelah reset password. Layar langsung error 500.',
                    status: 'open',
                    created_at: '2026-08-31T08:12:00',
                    waktu_awal: '2026-08-31T08:15:00',
                    waktu_selesai: null,
                    sla_minutes: 60,
                    remaining_sla_minutes: 18
                },
                {
                    id: 'tck-141',
                    ticket_number: 'TCK-2026-0141',
                    user_id: 'usr-3',
                    userName: 'Citra Dewi',
                    pic_id: 'pic-2',
                    picName: 'Sinta Nuraini',
                    trouble_category_id: 'cat-2',
                    categoryName: 'Bug Sistem',
                    apps_id: 'app-2',
                    appName: 'Sistem Payroll',
                    feature_id: 'feat-2',
                    featureName: 'Download Slip Gaji',
                    priority: 'high',
                    description: 'Slip gaji bulan Agustus tidak muncul di menu download PDF.',
                    status: 'resolved',
                    created_at: '2026-08-30T15:40:00',
                    waktu_awal: '2026-08-30T15:45:00',
                    waktu_selesai: '2026-08-30T18:10:00',
                    sla_minutes: 240,
                    remaining_sla_minutes: 0
                },
                {
                    id: 'tck-140',
                    ticket_number: 'TCK-2026-0140',
                    user_id: 'usr-2',
                    userName: 'Budi Santoso',
                    pic_id: 'pic-3',
                    picName: 'Bayu Wicaksono',
                    trouble_category_id: 'cat-2',
                    categoryName: 'Bug Sistem',
                    apps_id: 'app-3',
                    appName: 'Aplikasi HRIS',
                    feature_id: 'feat-3',
                    featureName: 'Approval Cuti',
                    priority: 'medium',
                    description: 'Approval cuti tidak dapat diproses oleh atasan langsung.',
                    status: 'pending',
                    created_at: '2026-08-30T11:02:00',
                    waktu_awal: '2026-08-30T11:10:00',
                    waktu_selesai: null,
                    sla_minutes: 480,
                    remaining_sla_minutes: 180
                },
                {
                    id: 'tck-139',
                    ticket_number: 'TCK-2026-0139',
                    user_id: 'usr-3',
                    userName: 'Citra Dewi',
                    pic_id: 'pic-4',
                    picName: 'Dewi Puspita',
                    trouble_category_id: 'cat-4',
                    categoryName: 'Jaringan & Server',
                    apps_id: 'app-4',
                    appName: 'ERP Internal',
                    feature_id: 'feat-4',
                    featureName: 'Export Laporan',
                    priority: 'urgent',
                    description: 'Export laporan bulanan gagal akibat connection timeout.',
                    status: 'escalated',
                    created_at: '2026-08-29T09:20:00',
                    waktu_awal: '2026-08-29T09:30:00',
                    waktu_selesai: null,
                    sla_minutes: 60,
                    remaining_sla_minutes: -42 // Breach
                },
                {
                    id: 'tck-138',
                    ticket_number: 'TCK-2026-0138',
                    user_id: 'usr-2',
                    userName: 'Budi Santoso',
                    pic_id: 'pic-1',
                    picName: 'Rahmat Hidayat',
                    trouble_category_id: 'cat-3',
                    categoryName: 'Permintaan Data',
                    apps_id: 'app-3',
                    appName: 'Aplikasi HRIS',
                    feature_id: 'feat-3',
                    featureName: 'Approval Cuti',
                    priority: 'low',
                    description: 'Permintaan reset kuota cuti tahunan karyawan baru.',
                    status: 'closed',
                    created_at: '2026-08-28T14:15:00',
                    waktu_awal: '2026-08-28T14:30:00',
                    waktu_selesai: '2026-08-28T16:00:00',
                    sla_minutes: 1440,
                    remaining_sla_minutes: 0
                },
                {
                    id: 'tck-137',
                    ticket_number: 'TCK-2026-0137',
                    user_id: 'usr-3',
                    userName: 'Citra Dewi',
                    pic_id: 'pic-2',
                    picName: 'Sinta Nuraini',
                    trouble_category_id: 'cat-1',
                    categoryName: 'Akses & Login',
                    apps_id: 'app-1',
                    appName: 'Portal Karyawan',
                    feature_id: 'feat-1',
                    featureName: 'Single Sign-On (SSO)',
                    priority: 'medium',
                    description: 'User melaporkan solusi kemarin belum berhasil di device mobile.',
                    status: 'reopen',
                    created_at: '2026-08-27T10:48:00',
                    waktu_awal: '2026-08-27T11:00:00',
                    waktu_selesai: null,
                    sla_minutes: 480,
                    remaining_sla_minutes: 300
                }
            ];

            const initialHistories = [
                {
                    id: 'h-1',
                    ticket_id: 'tck-142',
                    old_status: null,
                    new_status: 'open',
                    changed_by: 'Budi Santoso',
                    note: 'Tiket baru dibuat dari Portal Karyawan',
                    created_at: '2026-08-31 08:12'
                },
                {
                    id: 'h-2',
                    ticket_id: 'tck-141',
                    old_status: 'open',
                    new_status: 'resolved',
                    changed_by: 'Sinta Nuraini',
                    note: 'Patch file generator PDF payroll sudah dideploy',
                    created_at: '2026-08-30 18:10'
                },
                {
                    id: 'h-3',
                    ticket_id: 'tck-139',
                    old_status: 'open',
                    new_status: 'escalated',
                    changed_by: 'Dewi Puspita',
                    note: 'Dieskalasi ke tim Infrastructure karena db query deadlock',
                    created_at: '2026-08-29 10:15'
                }
            ];

            this.tickets = initialTickets;
            this.statusHistories = initialHistories;
            this.assignmentLogs = [
                { id: 'l-1', ticket_id: 'tck-142', assigned_to: 'Rahmat Hidayat', method: 'otomatis', created_at: '2026-08-31 08:15' },
                { id: 'l-2', ticket_id: 'tck-141', assigned_to: 'Sinta Nuraini', method: 'manual', created_at: '2026-08-30 15:45' }
            ];

            this.saveState();
        },

        saveState() {
            localStorage.setItem('app_tickets_v1', JSON.stringify(this.tickets));
            localStorage.setItem('app_histories_v1', JSON.stringify(this.statusHistories));
            localStorage.setItem('app_logs_v1', JSON.stringify(this.assignmentLogs));
        },

        // Computed Stats for Dashboard
        get stats() {
            const activeTickets = this.tickets.filter(t => t.status !== 'closed' && t.status !== 'resolved');
            const openTickets = this.tickets.filter(t => t.status === 'open');
            const slaBreaches = this.tickets.filter(t => t.remaining_sla_minutes < 0 && t.status !== 'closed');
            
            return {
                totalActive: activeTickets.length,
                totalOpen: openTickets.length,
                slaBreached: slaBreaches.length,
                avgHours: '3.4'
            };
        },

        get slaBreakdown() {
            const priorities = ['urgent', 'high', 'medium', 'low'];
            return priorities.map(pri => {
                const list = this.tickets.filter(t => t.priority === pri);
                const compliant = list.filter(t => t.remaining_sla_minutes >= 0).length;
                const total = list.length || 1;
                const percentage = Math.round((compliant / total) * 100);
                return {
                    priority: pri.charAt(0).toUpperCase() + pri.slice(1),
                    compliantCount: compliant,
                    totalCount: list.length,
                    percentage: percentage
                };
            });
        },

        get categoryStats() {
            return this.troubleCategories.map(cat => {
                const count = this.tickets.filter(t => t.trouble_category_id === cat.id).length;
                return {
                    name: cat.nama,
                    count: count
                };
            });
        },

        get picWorkload() {
            return this.pics.map(pic => {
                const count = this.tickets.filter(t => t.pic_id === pic.id && t.status !== 'closed').length;
                return {
                    name: pic.nama,
                    initials: pic.nama.split(' ').map(n => n[0]).join(''),
                    count: count
                };
            });
        },

        // Filtered Ticket List for Ticket Management Page
        get filteredTickets() {
            return this.tickets.filter(ticket => {
                const matchesSearch = !this.searchQuery || 
                    ticket.ticket_number.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    ticket.description.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    ticket.userName.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    ticket.appName.toLowerCase().includes(this.searchQuery.toLowerCase());

                const matchesStatus = this.statusFilter === 'Semua status' || ticket.status.toLowerCase() === this.statusFilter.toLowerCase();
                const matchesPriority = this.priorityFilter === 'Semua prioritas' || ticket.priority.toLowerCase() === this.priorityFilter.toLowerCase();
                const matchesApp = this.appFilter === 'Semua apps' || ticket.appName.toLowerCase() === this.appFilter.toLowerCase();

                return matchesSearch && matchesStatus && matchesPriority && matchesApp;
            });
        },

        get paginatedTickets() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredTickets.slice(start, start + this.perPage);
        },

        get totalPages() {
            return Math.ceil(this.filteredTickets.length / this.perPage) || 1;
        },

        // Action Handlers
        openDetailModal(ticket) {
            this.selectedTicket = ticket;
            this.activeModal = 'detail';
        },

        openStatusModal(ticket) {
            this.selectedTicket = ticket;
            this.statusUpdate = {
                new_status: ticket.status,
                pic_id: ticket.pic_id || '',
                note: ''
            };
            this.activeModal = 'status';
        },

        openCreateModal() {
            this.newTicket = {
                user_id: this.users[0]?.id || '',
                apps_id: this.manajemenApps[0]?.id || '',
                feature_id: '',
                trouble_category_id: this.troubleCategories[0]?.id || '',
                priority: 'medium',
                description: ''
            };
            this.activeModal = 'create';
        },

        closeModal() {
            this.activeModal = null;
            this.selectedTicket = null;
        },

        submitNewTicket() {
            if (!this.newTicket.description) {
                alert('Silakan isi deskripsi kendala.');
                return;
            }

            const app = this.manajemenApps.find(a => a.id === this.newTicket.apps_id);
            const feat = this.features.find(f => f.id === this.newTicket.feature_id);
            const user = this.users.find(u => u.id === this.newTicket.user_id);
            const cat = this.troubleCategories.find(c => c.id === this.newTicket.trouble_category_id);
            const nextNum = 143 + this.tickets.length;

            // Auto-assign PIC based on App
            const assignedPic = this.pics.find(p => p.apps_id === this.newTicket.apps_id) || this.pics[0];

            const ticketObj = {
                id: 'tck-' + Date.now(),
                ticket_number: `TCK-2026-0${nextNum}`,
                user_id: this.newTicket.user_id,
                userName: user ? user.nama : 'Pelapor',
                pic_id: assignedPic ? assignedPic.id : null,
                picName: assignedPic ? assignedPic.nama : 'Belum Ditugaskan',
                trouble_category_id: this.newTicket.trouble_category_id,
                categoryName: cat ? cat.nama : 'Umum',
                apps_id: this.newTicket.apps_id,
                appName: app ? app.nama : 'Aplikasi System',
                feature_id: this.newTicket.feature_id,
                featureName: feat ? feat.feature : '-',
                priority: this.newTicket.priority,
                description: this.newTicket.description,
                status: 'open',
                created_at: new Date().toISOString(),
                waktu_awal: new Date().toISOString(),
                waktu_selesai: null,
                sla_minutes: this.newTicket.priority === 'urgent' ? 60 : (this.newTicket.priority === 'high' ? 240 : 480),
                remaining_sla_minutes: this.newTicket.priority === 'urgent' ? 60 : 480
            };

            this.tickets.unshift(ticketObj);

            // Add History Record
            this.statusHistories.unshift({
                id: 'h-' + Date.now(),
                ticket_id: ticketObj.id,
                old_status: null,
                new_status: 'open',
                changed_by: user ? user.nama : 'System',
                note: 'Tiket baru dibuat',
                created_at: new Date().toLocaleString('id-ID')
            });

            if (assignedPic) {
                this.assignmentLogs.unshift({
                    id: 'l-' + Date.now(),
                    ticket_id: ticketObj.id,
                    assigned_to: assignedPic.nama,
                    method: 'otomatis',
                    created_at: new Date().toLocaleString('id-ID')
                });
            }

            this.saveState();
            this.closeModal();
            alert(`Tiket ${ticketObj.ticket_number} berhasil dibuat!`);
        },

        submitStatusUpdate() {
            if (!this.selectedTicket) return;

            const oldStatus = this.selectedTicket.status;
            const newStatus = this.statusUpdate.new_status;
            const selectedPic = this.pics.find(p => p.id === this.statusUpdate.pic_id);

            // Update Ticket
            this.selectedTicket.status = newStatus;

            if (selectedPic && this.selectedTicket.pic_id !== selectedPic.id) {
                this.selectedTicket.pic_id = selectedPic.id;
                this.selectedTicket.picName = selectedPic.nama;

                this.assignmentLogs.unshift({
                    id: 'l-' + Date.now(),
                    ticket_id: this.selectedTicket.id,
                    assigned_to: selectedPic.nama,
                    method: 'manual',
                    created_at: new Date().toLocaleString('id-ID')
                });
            }

            if (newStatus === 'resolved' || newStatus === 'closed') {
                this.selectedTicket.waktu_selesai = new Date().toISOString();
                this.selectedTicket.remaining_sla_minutes = 0;
            }

            // Log History
            this.statusHistories.unshift({
                id: 'h-' + Date.now(),
                ticket_id: this.selectedTicket.id,
                old_status: oldStatus,
                new_status: newStatus,
                changed_by: 'Adi Nugraha (Admin)',
                note: this.statusUpdate.note || `Status diubah dari ${oldStatus} ke ${newStatus}`,
                created_at: new Date().toLocaleString('id-ID')
            });

            this.saveState();
            this.closeModal();
            alert(`Status Tiket ${this.selectedTicket.ticket_number} berhasil diperbarui!`);
        },

        // Helper Formatters
        getHistoriesForTicket(ticketId) {
            return this.statusHistories.filter(h => h.ticket_id === ticketId);
        },

        getPriorityBadgeClass(priority) {
            switch(priority?.toLowerCase()) {
                case 'urgent': return 'bg-critsoft text-crit';
                case 'high': return 'bg-warnsoft text-warn';
                case 'medium': return 'bg-brandsoft text-brand';
                case 'low': return 'bg-successsoft text-success';
                default: return 'bg-base text-inksub';
            }
        },

        getStatusBadgeClass(status) {
            switch(status?.toLowerCase()) {
                case 'open': return 'bg-brandsoft text-brand';
                case 'pending': return 'bg-warnsoft text-warn';
                case 'resolved': return 'bg-successsoft text-success';
                case 'escalated': return 'bg-critsoft text-crit';
                case 'closed': return 'bg-base text-inksub';
                case 'reopen': return 'bg-warnsoft text-warn';
                default: return 'bg-base text-inksub';
            }
        },

        formatSlaText(ticket) {
            if (ticket.status === 'resolved' || ticket.status === 'closed') {
                return { text: 'Selesai', class: 'text-success font-medium' };
            }
            if (ticket.remaining_sla_minutes < 0) {
                return { text: `Lewat ${Math.abs(ticket.remaining_sla_minutes)} mnt`, class: 'text-crit font-medium' };
            }
            if (ticket.remaining_sla_minutes < 60) {
                return { text: `Sisa ${ticket.remaining_sla_minutes} mnt`, class: 'text-crit font-medium' };
            }
            const hours = Math.floor(ticket.remaining_sla_minutes / 60);
            return { text: `Sisa ${hours} jam`, class: 'text-inksub' };
        }
    };
};

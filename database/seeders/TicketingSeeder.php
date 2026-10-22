<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\User;
use App\Models\ManajemenApp;
use App\Models\Feature;
use App\Models\TroubleCategory;
use App\Models\SlaPolicy;
use App\Models\Pic;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketStatusHistory;
use App\Models\TicketAssignmentLog;
use App\Models\TicketAttachment;
use App\Models\TicketNotification;
use App\Models\Feedback;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TicketingSeeder extends Seeder
{
    /** Password default seluruh akun DJKI */
    private const PASSWORD = 'password123';

    public function run(): void
    {
        // 1. DEPARTMENTS (unit kerja di lingkungan DJKI)
        $depTIK = Department::firstOrCreate(['nama' => 'Direktorat Teknologi Informasi'], ['deskripsi' => 'Pengelola sistem informasi dan infrastruktur TIK DJKI']);
        $depHC = Department::firstOrCreate(['nama' => 'Direktorat Hak Cipta dan Desain Industri'], ['deskripsi' => 'Pelayanan permohonan Hak Cipta dan Desain Industri']);
        $depPaten = Department::firstOrCreate(['nama' => 'Direktorat Paten, DTLST, dan Rahasia Dagang'], ['deskripsi' => 'Pelayanan permohonan Paten dan DTLST']);
        $depMerek = Department::firstOrCreate(['nama' => 'Direktorat Merek dan Indikasi Geografis'], ['deskripsi' => 'Pelayanan permohonan Merek dan Indikasi Geografis']);
        $depSengketa = Department::firstOrCreate(['nama' => 'Direktorat Penyidikan dan Penyelesaian Sengketa'], ['deskripsi' => 'Penanganan pengaduan, penyidikan, dan sengketa KI']);
        $depSekret = Department::firstOrCreate(['nama' => 'Sekretariat Direktorat Jenderal'], ['deskripsi' => 'Dukungan administrasi dan layanan internal DJKI']);

        // 2. USERS
        // 2a. Superadmin
        $admin = User::firstOrCreate(['email' => 'superadmin@dgip.go.id'], [
            'nama' => 'Ade Min',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'admin',
            'department_id' => $depTIK->id,
            'status_aktif' => true,
            'is_online' => true,
        ]);

        // 2b. Supervisor
        $supervisi = User::firstOrCreate(['email' => 'supervisi@dgip.go.id'], [
            'nama' => 'Urim',
            'password' => Hash::make(self::PASSWORD),
            'role' => 'supervisi',
            'department_id' => $depTIK->id,
            'status_aktif' => true,
            'is_online' => true,
        ]);

        // 2c. PIC (Person In Charge) per aplikasi
        $picUsers = [];
        $picData = [
            'oki'   => ['nama' => 'Oki',   'online' => true],
            'dias'  => ['nama' => 'Dias',  'online' => true],
            'ruben' => ['nama' => 'Ruben', 'online' => true],
            'vanda' => ['nama' => 'Vanda', 'online' => true],
            'azhi'  => ['nama' => 'Azhi',  'online' => true],
            'anta'  => ['nama' => 'Anta',  'online' => true],
            'nadia' => ['nama' => 'Nadia', 'online' => true],
        ];

        foreach ($picData as $key => $data) {
            $picUsers[$key] = User::firstOrCreate(['email' => "{$key}@dgip.go.id"], [
                'nama' => $data['nama'],
                'password' => Hash::make(self::PASSWORD),
                'role' => 'pic',
                'department_id' => $depTIK->id,
                'status_aktif' => true,
                'is_online' => $data['online'],
            ]);
        }

        // 2d. User biasa (pelapor internal DJKI)
        $pelaporData = [
            ['nama' => 'Rina Kartika',   'email' => 'rina.kartika@dgip.go.id',   'dep' => $depHC],
            ['nama' => 'Fajar Pratama',  'email' => 'fajar.pratama@dgip.go.id',  'dep' => $depMerek],
            ['nama' => 'Siti Aminah',    'email' => 'siti.aminah@dgip.go.id',    'dep' => $depPaten],
            ['nama' => 'Yoga Saputra',   'email' => 'yoga.saputra@dgip.go.id',   'dep' => $depSengketa],
            ['nama' => 'Dewi Lestari',   'email' => 'dewi.lestari@dgip.go.id',   'dep' => $depSekret],
        ];

        $pelapor = [];
        foreach ($pelaporData as $data) {
            $pelapor[] = User::firstOrCreate(['email' => $data['email']], [
                'nama' => $data['nama'],
                'password' => Hash::make(self::PASSWORD),
                'role' => 'user',
                'department_id' => $data['dep']->id,
                'status_aktif' => true,
            ]);
        }

        // 3. MANAJEMEN APPS + 4. FEATURES (aplikasi yang tersedia di DJKI)
        $appData = [
            [
                'nama' => 'Website DJKI', 'url' => 'https://dgip.go.id', 'pic' => 'oki',
                'features' => [
                    ['Halaman Berita & Pengumuman', 'Publikasi berita, siaran pers, dan pengumuman resmi DJKI'],
                    ['Profil & Struktur Organisasi', 'Informasi profil, tugas fungsi, dan struktur organisasi'],
                    ['Layanan Informasi Publik', 'Kanal keterbukaan informasi publik (KIP) DJKI'],
                    ['Pencarian Konten', 'Pencarian artikel, layanan, dan dokumen pada portal publik'],
                ],
            ],
            [
                'nama' => 'Aplikasi Pengaduan Dugaan Tindak Pidana KI', 'url' => null, 'pic' => 'dias',
                'features' => [
                    ['Formulir Pengaduan Online', 'Pengajuan pengaduan dugaan tindak pidana KI secara daring'],
                    ['Unggah Bukti Pendukung', 'Lampiran dokumen dan bukti pendukung pengaduan'],
                    ['Pelacakan Status Pengaduan', 'Monitoring progres penanganan pengaduan'],
                    ['Notifikasi Tindak Lanjut', 'Pemberitahuan hasil verifikasi dan tindak lanjut pengaduan'],
                ],
            ],
            [
                'nama' => 'Aplikasi Penyidikan dan Penyelesaian Sengketa Kekayaan Intelektual', 'url' => null, 'pic' => 'dias',
                'features' => [
                    ['Registrasi Perkara Sengketa', 'Pencatatan perkara penyelesaian sengketa KI'],
                    ['Penjadwalan Mediasi', 'Pengaturan jadwal mediasi dan pemanggilan para pihak'],
                    ['Manajemen Berkas Penyidikan', 'Pengelolaan berkas dan dokumen penyidikan'],
                    ['Laporan Rekapitulasi Perkara', 'Rekapitulasi dan statistik perkara sengketa'],
                ],
            ],
            [
                'nama' => 'Aplikasi Perpustakaan Elektronik DJKI', 'url' => null, 'pic' => 'oki',
                'features' => [
                    ['Katalog Koleksi Digital', 'Daftar koleksi buku, jurnal, dan publikasi KI'],
                    ['Peminjaman & Unduh Dokumen', 'Peminjaman daring dan unduh koleksi digital'],
                    ['Pencarian Lanjutan', 'Pencarian koleksi berdasarkan judul, penulis, dan subjek'],
                ],
            ],
            [
                'nama' => 'Aplikasi Pangkalan Data Konsultan Kekayaan Intelektual', 'url' => null, 'pic' => 'ruben',
                'features' => [
                    ['Pendaftaran Konsultan KI', 'Registrasi konsultan KI terdaftar'],
                    ['Verifikasi Data Konsultan', 'Validasi kelengkapan dan keabsahan data konsultan'],
                    ['Pencarian Konsultan Terdaftar', 'Pencarian konsultan berdasarkan nama dan bidang'],
                ],
            ],
            [
                'nama' => 'Aplikasi Repository Source Code', 'url' => null, 'pic' => 'vanda',
                'features' => [
                    ['Repositori Proyek Aplikasi', 'Penyimpanan dan pengelolaan repositori kode aplikasi'],
                    ['Manajemen Versi & Rilis', 'Pengelolaan versi, rilis, dan riwayat perubahan'],
                    ['Manajemen Akses Developer', 'Pengaturan hak akses developer per repositori'],
                ],
            ],
            [
                'nama' => 'Aplikasi Jaringan Dokumentasi dan Informasi Hukum DJKI', 'url' => null, 'pic' => 'vanda',
                'features' => [
                    ['Katalog Peraturan & Dokumen Hukum', 'Katalog peraturan dan produk hukum KI'],
                    ['Pencarian Dokumen Hukum', 'Pencarian dokumen hukum berdasarkan jenis dan tahun'],
                    ['Unduh Dokumen PDF', 'Pengunduhan dokumen hukum dalam format PDF'],
                ],
            ],
            [
                'nama' => 'EKII', 'url' => null, 'pic' => 'azhi',
                'features' => [
                    ['Pendaftaran Kekayaan Intelektual', 'Pengajuan permohonan KI secara elektronik'],
                    ['Monitoring Status Permohonan', 'Pelacakan status permohonan KI'],
                    ['Pembayaran PNBP', 'Pembayaran biaya permohonan melalui kanal PNBP'],
                ],
            ],
            [
                'nama' => 'Dashboard Monitoring DJKI', 'url' => null, 'pic' => 'ruben',
                'features' => [
                    ['Monitoring Kinerja Layanan', 'Pemantauan kinerja layanan KI secara real-time'],
                    ['Statistik Permohonan KI', 'Grafik dan statistik permohonan per jenis KI'],
                    ['Filter Periode & Unit Kerja', 'Penyaringan data berdasarkan periode dan unit kerja'],
                ],
            ],
            [
                'nama' => 'Website Marketplace', 'url' => null, 'pic' => 'azhi',
                'features' => [
                    ['Katalog Produk KI Terdaftar', 'Etalase produk berbasis KI yang telah terdaftar'],
                    ['Pendaftaran Penjual', 'Registrasi pemilik produk sebagai penjual'],
                    ['Transaksi & Kerja Sama', 'Pengelolaan transaksi dan pengajuan kerja sama'],
                ],
            ],
            [
                'nama' => 'Website Pangkalan Data Kekayaan Intelektual', 'url' => null, 'pic' => 'anta',
                'features' => [
                    ['Pencarian Data Merek', 'Pencarian data permohonan dan pendaftaran merek'],
                    ['Pencarian Data Paten', 'Pencarian data permohonan dan pendaftaran paten'],
                    ['Pencarian Data Hak Cipta', 'Pencarian data pencatatan hak cipta'],
                    ['Detail Status Permohonan', 'Informasi rinci status tiap permohonan KI'],
                ],
            ],
            [
                'nama' => 'Email Dinas DJKI', 'url' => null, 'pic' => 'oki',
                'features' => [
                    ['Login Webmail', 'Akses surel dinas melalui webmail'],
                    ['Manajemen Kuota Mailbox', 'Pengaturan kapasitas dan kuota mailbox'],
                    ['Reset Password Email Dinas', 'Pemulihan dan penggantian kata sandi surel dinas'],
                    ['Sinkronisasi Kontak Dinas', 'Sinkronisasi buku alamat pegawai DJKI'],
                ],
            ],
            [
                'nama' => 'Aplikasi Pembuatan Kode Billing Pasca Permohonan (Simpaki)', 'url' => null, 'pic' => 'nadia',
                'features' => [
                    ['Generate Kode Billing', 'Pembuatan kode billing pasca permohonan'],
                    ['Riwayat Kode Billing', 'Daftar riwayat kode billing yang pernah diterbitkan'],
                    ['Validasi Kode Billing', 'Pemeriksaan keabsahan kode billing'],
                ],
            ],
            [
                'nama' => 'Aplikasi Sistem Administrasi Kekayaan Intelektual', 'url' => null, 'pic' => 'anta',
                'features' => [
                    ['Administrasi Permohonan', 'Pengelolaan administrasi permohonan KI'],
                    ['Verifikasi Dokumen', 'Verifikasi kelengkapan dokumen permohonan'],
                    ['Penomoran & Sertifikat', 'Penomoran permohonan dan penerbitan sertifikat'],
                ],
            ],
            [
                'nama' => 'Siviki', 'url' => 'https://siviki.dgip.go.id', 'pic' => 'nadia',
                'features' => [
                    ['Input Data Permohonan', 'Entri data permohonan KI'],
                    ['Tracking Berkas', 'Pelacakan posisi dan progres berkas permohonan'],
                    ['Cetak Bukti Permohonan', 'Pencetakan tanda terima/bukti permohonan'],
                ],
            ],
            [
                'nama' => 'Event DGIP', 'url' => null, 'pic' => 'oki',
                'features' => [
                    ['Manajemen Agenda Kegiatan', 'Pengelolaan agenda dan jadwal kegiatan'],
                    ['Pendaftaran Peserta Event', 'Registrasi peserta kegiatan DJKI'],
                    ['Publikasi Materi Kegiatan', 'Unggah dan publikasi materi kegiatan'],
                ],
            ],
            [
                'nama' => 'Indonesia Proposal', 'url' => null, 'pic' => 'ruben',
                'features' => [
                    ['Pengajuan Proposal Kegiatan', 'Penyusunan dan pengajuan proposal kegiatan'],
                    ['Review & Persetujuan Proposal', 'Proses review dan persetujuan proposal'],
                    ['Monitoring Anggaran', 'Pemantauan penggunaan anggaran kegiatan'],
                ],
            ],
            [
                'nama' => 'IP Expose', 'url' => null, 'pic' => 'nadia',
                'features' => [
                    ['Publikasi Artikel & Riset KI', 'Publikasi artikel dan hasil riset kekayaan intelektual'],
                    ['Manajemen Konten Editorial', 'Pengelolaan konten dan alur editorial'],
                    ['Kanal Diskusi', 'Forum diskusi seputar kekayaan intelektual'],
                ],
            ],
            [
                'nama' => 'Portal Magang', 'url' => null, 'pic' => 'ruben',
                'features' => [
                    ['Pendaftaran Peserta Magang', 'Pendaftaran peserta magang/praktik kerja'],
                    ['Seleksi & Penjadwalan', 'Proses seleksi dan penjadwalan peserta magang'],
                    ['Presensi & Sertifikat Magang', 'Presensi peserta dan penerbitan sertifikat magang'],
                ],
            ],
        ];

        $apps = [];
        $features = [];
        $pics = [];

        foreach ($appData as $data) {
            $app = ManajemenApp::firstOrCreate(
                ['nama' => $data['nama']],
                ['url' => $data['url'], 'status_aktif' => true]
            );
            $apps[$data['nama']] = $app;

            foreach ($data['features'] as $f) {
                $features["{$data['nama']}|{$f[0]}"] = Feature::firstOrCreate(
                    ['apps_id' => $app->id, 'feature' => $f[0]],
                    ['deskripsi_fitur' => $f[1], 'status_aktif' => true]
                );
            }

            // 7. PICS (satu PIC dapat menangani beberapa aplikasi)
            $pics[$data['nama']] = Pic::firstOrCreate(
                ['user_id' => $picUsers[$data['pic']]->id, 'apps_id' => $app->id],
                ['status_aktif' => true, 'diaktifkan' => true]
            );
        }

        // 5. TROUBLE_CATEGORIES (kategori kendala layanan TIK DJKI)
        $catAkses  = TroubleCategory::firstOrCreate(['nama' => 'Akses & Login'], ['deskripsi' => 'Kendala login akun, SSO, dan hak akses', 'target_sla_minutes' => 120, 'default_priority' => 'urgent']);
        $catBug    = TroubleCategory::firstOrCreate(['nama' => 'Bug / Error Aplikasi'], ['deskripsi' => 'Fungsi aplikasi error atau tidak sesuai', 'target_sla_minutes' => 240, 'default_priority' => 'high']);
        $catData   = TroubleCategory::firstOrCreate(['nama' => 'Permintaan Data & Laporan'], ['deskripsi' => 'Permintaan data, ekspor laporan, dan reset data', 'target_sla_minutes' => 480, 'default_priority' => 'medium']);
        $catServer = TroubleCategory::firstOrCreate(['nama' => 'Jaringan & Server'], ['deskripsi' => 'Gangguan koneksi, server, dan performa aplikasi', 'target_sla_minutes' => 120, 'default_priority' => 'urgent']);
        $catEmail  = TroubleCategory::firstOrCreate(['nama' => 'Email Dinas'], ['deskripsi' => 'Kendala surel dinas @dgip.go.id', 'target_sla_minutes' => 120, 'default_priority' => 'high']);
        $catDomain = TroubleCategory::firstOrCreate(['nama' => 'Domain & SSL'], ['deskripsi' => 'Permasalahan domain dan sertifikat SSL aplikasi', 'target_sla_minutes' => 240, 'default_priority' => 'high']);
        $catPerub  = TroubleCategory::firstOrCreate(['nama' => 'Permintaan Perubahan / Pengembangan'], ['deskripsi' => 'Permintaan penyesuaian atau pengembangan fitur', 'target_sla_minutes' => 1440, 'default_priority' => 'medium']);
        $catLain   = TroubleCategory::firstOrCreate(['nama' => 'Lainnya'], ['deskripsi' => 'Pertanyaan umum dan kendala di luar kategori', 'target_sla_minutes' => 2880, 'default_priority' => 'low']);

        // 6. SLA_POLICIES
        $slaUrgent = SlaPolicy::firstOrCreate(['priority' => 'urgent'], ['response_time_minutes' => 30,  'resolution_time_minutes' => 240,  'description' => 'Gangguan total layanan/aplikasi prioritas tertinggi', 'status_aktif' => true]);
        $slaHigh   = SlaPolicy::firstOrCreate(['priority' => 'high'],   ['response_time_minutes' => 60,  'resolution_time_minutes' => 480,  'description' => 'Gangguan signifikan yang menghambat layanan', 'status_aktif' => true]);
        $slaMed    = SlaPolicy::firstOrCreate(['priority' => 'medium'], ['response_time_minutes' => 120, 'resolution_time_minutes' => 1440, 'description' => 'Gangguan parsial dengan solusi sementara', 'status_aktif' => true]);
        $slaLow    = SlaPolicy::firstOrCreate(['priority' => 'low'],    ['response_time_minutes' => 240, 'resolution_time_minutes' => 2880, 'description' => 'Permintaan informasi dan penanganan non-mendesak', 'status_aktif' => true]);

        // 8. TICKETS
        $tck1 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0001'], [
            'user_id' => $pelapor[0]->id,
            'pic_id' => $pics['Website DJKI']->id,
            'trouble_category_id' => $catBug->id,
            'apps_id' => $apps['Website DJKI']->id,
            'feature_id' => $features['Website DJKI|Halaman Berita & Pengumuman']->id,
            'gedung' => 'Gedung Utama (Kantor Pusat)',
            'lantai' => 'Lantai 3',
            'sla_policy_id' => $slaHigh->id,
            'priority' => 'high',
            'description' => 'Halaman berita pada Website DJKI menampilkan error 500 saat dibuka dari jaringan kantor.',
            'kanal_pelaporan' => 'web_portal',
            'status' => 'open',
            'waktu_awal' => Carbon::now()->subMinutes(45),
        ]);

        $tck2 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0002'], [
            'user_id' => $pelapor[1]->id,
            'pic_id' => $pics['Website Pangkalan Data Kekayaan Intelektual']->id,
            'trouble_category_id' => $catServer->id,
            'apps_id' => $apps['Website Pangkalan Data Kekayaan Intelektual']->id,
            'feature_id' => $features['Website Pangkalan Data Kekayaan Intelektual|Pencarian Data Merek']->id,
            'gedung' => 'Gedung 2 (Tangerang)',
            'lantai' => 'Lantai 7',
            'sla_policy_id' => $slaUrgent->id,
            'priority' => 'urgent',
            'description' => 'Pencarian data merek pada PDKI sangat lambat dan sering timeout saat jam sibuk layanan.',
            'kanal_pelaporan' => 'internal_desk',
            'status' => 'pending',
            'waktu_awal' => Carbon::now()->subHours(2),
        ]);

        $tck3 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0003'], [
            'user_id' => $pelapor[2]->id,
            'pic_id' => $pics['Siviki']->id,
            'trouble_category_id' => $catBug->id,
            'apps_id' => $apps['Siviki']->id,
            'feature_id' => $features['Siviki|Input Data Permohonan']->id,
            'gedung' => 'Gedung Utama (Kantor Pusat)',
            'lantai' => 'Lantai 1',
            'sla_policy_id' => $slaHigh->id,
            'priority' => 'high',
            'description' => 'Unggah dokumen permohonan pada Siviki gagal dan berkas tidak tersimpan.',
            'kanal_pelaporan' => 'web_portal',
            'status' => 'resolved',
            'waktu_awal' => Carbon::now()->subHours(6),
            'waktu_selesai' => Carbon::now()->subHours(2),
            'verified_by' => $supervisi->id,
            'verified_date' => Carbon::now()->subHours(1),
            'note_verified' => 'Perbaikan konfigurasi penyimpanan berkas telah diverifikasi.',
        ]);

        $tck4 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0004'], [
            'user_id' => $pelapor[3]->id,
            'pic_id' => $pics['Email Dinas DJKI']->id,
            'trouble_category_id' => $catEmail->id,
            'apps_id' => $apps['Email Dinas DJKI']->id,
            'feature_id' => $features['Email Dinas DJKI|Manajemen Kuota Mailbox']->id,
            'gedung' => 'Gedung 2 (Tangerang)',
            'lantai' => 'Lantai 7',
            'sla_policy_id' => $slaUrgent->id,
            'priority' => 'urgent',
            'description' => 'Email dinas tidak dapat menerima surat masuk, mailbox penuh dan perlu penambahan kuota.',
            'kanal_pelaporan' => 'internal_desk',
            'status' => 'escalated',
            'waktu_awal' => Carbon::now()->subHours(4),
        ]);

        $tck5 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0005'], [
            'user_id' => $pelapor[4]->id,
            'pic_id' => $pics['Portal Magang']->id,
            'trouble_category_id' => $catAkses->id,
            'apps_id' => $apps['Portal Magang']->id,
            'feature_id' => $features['Portal Magang|Pendaftaran Peserta Magang']->id,
            'gedung' => 'Gedung Utama (Kantor Pusat)',
            'lantai' => 'Lantai 3',
            'sla_policy_id' => $slaMed->id,
            'priority' => 'medium',
            'description' => 'Peserta magang tidak dapat login ke Portal Magang setelah pendaftaran diverifikasi.',
            'kanal_pelaporan' => 'web_portal',
            'status' => 'closed',
            'waktu_awal' => Carbon::now()->subDays(2),
            'waktu_selesai' => Carbon::now()->subDays(2)->addHours(3),
            'verified_by' => $supervisi->id,
            'verified_date' => Carbon::now()->subDays(2)->addHours(4),
            'note_verified' => 'Akun peserta telah diaktivasi ulang.',
            'closed_at' => Carbon::now()->subDays(2)->addHours(5),
        ]);

        $tck6 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0006'], [
            'user_id' => $pelapor[1]->id,
            'pic_id' => $pics['Aplikasi Pembuatan Kode Billing Pasca Permohonan (Simpaki)']->id,
            'trouble_category_id' => $catBug->id,
            'apps_id' => $apps['Aplikasi Pembuatan Kode Billing Pasca Permohonan (Simpaki)']->id,
            'feature_id' => $features['Aplikasi Pembuatan Kode Billing Pasca Permohonan (Simpaki)|Generate Kode Billing']->id,
            'gedung' => 'Gedung Utama (Kantor Pusat)',
            'lantai' => 'Lantai 1',
            'sla_policy_id' => $slaHigh->id,
            'priority' => 'high',
            'description' => 'Kode billing tidak terbit setelah permohonan diproses melalui Simpaki.',
            'kanal_pelaporan' => 'chatbot_ai',
            'status' => 'reopen',
            'waktu_awal' => Carbon::now()->subHours(8),
        ]);

        // 9. STATUS HISTORIES
        $histories = [
            [$tck1, null, 'open', $pelapor[0], 'Tiket dibuat melalui Portal Pelaporan DJKI.', 45],
            [$tck2, 'open', 'pending', $picUsers['anta'], 'Menunggu pengecekan performa server PDKI.', 90],
            [$tck3, null, 'open', $pelapor[2], 'Tiket dibuat melalui Portal Pelaporan DJKI.', 360],
            [$tck3, 'open', 'resolved', $picUsers['nadia'], 'Konfigurasi penyimpanan berkas diperbaiki.', 240],
            [$tck4, 'open', 'escalated', $picUsers['oki'], 'Dieskalasi ke tim infrastruktur email.', 180],
            [$tck5, 'open', 'resolved', $picUsers['ruben'], 'Akun peserta diaktivasi ulang.', 3000],
            [$tck5, 'resolved', 'closed', $supervisi, 'Tiket ditutup setelah verifikasi supervisi.', 2880],
            [$tck6, 'closed', 'reopen', $pelapor[1], 'Kendala kode billing terulang kembali.', 60],
        ];

        foreach ($histories as [$ticket, $old, $new, $by, $note, $minutesAgo]) {
            TicketStatusHistory::firstOrCreate(
                ['ticket_id' => $ticket->id, 'new_status' => $new],
                [
                    'old_status' => $old,
                    'changed_by' => $by->id,
                    'note' => $note,
                    'created_at' => Carbon::now()->subMinutes($minutesAgo),
                ]
            );
        }

        // 10. ASSIGNMENT LOGS
        $assignments = [
            [$tck1, $pics['Website DJKI'], 'otomatis', 44],
            [$tck2, $pics['Website Pangkalan Data Kekayaan Intelektual'], 'otomatis', 119],
            [$tck3, $pics['Siviki'], 'manual', 355],
            [$tck4, $pics['Email Dinas DJKI'], 'otomatis', 238],
            [$tck5, $pics['Portal Magang'], 'manual', 2870],
            [$tck6, $pics['Aplikasi Pembuatan Kode Billing Pasca Permohonan (Simpaki)'], 'otomatis', 58],
        ];

        foreach ($assignments as [$ticket, $pic, $method, $minutesAgo]) {
            TicketAssignmentLog::firstOrCreate(
                ['ticket_id' => $ticket->id, 'assigned_to' => $pic->id],
                ['method' => $method, 'created_at' => Carbon::now()->subMinutes($minutesAgo)]
            );
        }

        // 11. ATTACHMENTS
        $attachments = [
            [$tck1, '/uploads/tickets/website-djki-error-500.png', 'image/png', $pelapor[0], 45],
            [$tck3, '/uploads/tickets/dokumen-permohonan-siviki.pdf', 'application/pdf', $pelapor[2], 358],
            [$tck4, '/uploads/tickets/notifikasi-mailbox-penuh.png', 'image/png', $pelapor[3], 238],
        ];

        foreach ($attachments as [$ticket, $url, $type, $by, $minutesAgo]) {
            TicketAttachment::firstOrCreate(
                ['ticket_id' => $ticket->id, 'file_url' => $url],
                ['file_type' => $type, 'uploaded_by' => $by->id, 'uploaded_at' => Carbon::now()->subMinutes($minutesAgo)]
            );
        }

        // 12. NOTIFICATIONS
        $notifications = [
            [$tck1, 'oki@dgip.go.id', 'mail', 'ticket_created', 44, 'sent'],
            [$tck2, 'anta@dgip.go.id', 'database', 'ticket_assigned', 118, 'sent'],
            [$tck4, 'supervisi@dgip.go.id', 'database', 'sla_breach', 150, 'sent'],
            [$tck6, 'nadia@dgip.go.id', 'whatsapp', 'status_changed', 55, 'pending'],
        ];

        foreach ($notifications as [$ticket, $recipient, $channel, $event, $minutesAgo, $status]) {
            TicketNotification::firstOrCreate(
                ['ticket_id' => $ticket->id, 'event_type' => $event],
                ['recipient' => $recipient, 'channel' => $channel, 'send_at' => Carbon::now()->subMinutes($minutesAgo), 'status' => $status]
            );
        }

        // 13. TICKET MESSAGES
        $messages = [
            [$tck1, null, $pelapor[0], 'Rina Kartika', 'user', 'Halaman berita error 500 sejak pagi, mohon dibantu.', false, 44],
            [$tck1, null, $picUsers['oki'], 'Oki', 'staff', 'Baik, sedang kami cek log aplikasi pada server web.', false, 40],
            [$tck4, null, $pelapor[3], 'Yoga Saputra', 'user', 'Email dinas tidak bisa menerima surat masuk sama sekali.', false, 238],
            [$tck4, null, $picUsers['oki'], 'Oki', 'staff', 'Kami koordinasikan dengan tim infrastruktur email dinas.', true, 200],
        ];

        foreach ($messages as [$ticket, $replyTo, $sender, $senderName, $senderType, $message, $internal, $minutesAgo]) {
            TicketMessage::firstOrCreate(
                ['ticket_id' => $ticket->id, 'message' => $message],
                [
                    'reply_to_id' => $replyTo,
                    'sender_id' => $sender->id,
                    'sender_name' => $senderName,
                    'sender_type' => $senderType,
                    'is_internal' => $internal,
                    'created_at' => Carbon::now()->subMinutes($minutesAgo),
                    'updated_at' => Carbon::now()->subMinutes($minutesAgo),
                ]
            );
        }

        // 14. FEEDBACKS
        Feedback::firstOrCreate(['ticket_id' => $tck5->id], [
            'rating' => 5,
            'comment' => 'Penanganan cepat, akun peserta magang langsung bisa digunakan kembali.',
        ]);

        Feedback::firstOrCreate(['ticket_id' => $tck3->id], [
            'rating' => 4,
            'comment' => 'Perbaikan berjalan baik, namun mohon diinformasikan lebih awal saat ada gangguan unggah dokumen.',
        ]);
    }
}

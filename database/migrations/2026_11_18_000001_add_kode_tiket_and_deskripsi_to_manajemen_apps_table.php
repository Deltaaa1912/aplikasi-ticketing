<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ManajemenApp;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manajemen_apps', function (Blueprint $table) {
            if (!Schema::hasColumn('manajemen_apps', 'kode_tiket')) {
                $table->string('kode_tiket', 50)->nullable()->after('nama');
            }
            if (!Schema::hasColumn('manajemen_apps', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('kode_tiket');
            }
        });

        // Isi kode_tiket dan deskripsi default untuk aplikasi yang sudah ada di database
        $defaultDescriptions = [
            'Website DJKI' => 'Portal informasi resmi Direktorat Jenderal Kekayaan Intelektual yang memuat berita, pengumuman, profil organisasi, dan layanan informasi publik.',
            'Aplikasi Pengaduan Dugaan Tindak Pidana KI' => 'Sistem layanan pengajuan dan pemantauan laporan pengaduan terkait dugaan pelanggaran atau tindak pidana di bidang Kekayaan Intelektual.',
            'Aplikasi Penyidikan dan Penyelesaian Sengketa Kekayaan Intelektual' => 'Sistem pengelolaan administrasi perkara penyidikan, penjadwalan mediasi, dan penyelesaian sengketa Kekayaan Intelektual.',
            'Aplikasi Perpustakaan Elektronik DJKI' => 'Layanan katalog koleksi digital, buku, jurnal ilmiah, dan peminjaman publikasi literatur Kekayaan Intelektual.',
            'Aplikasi Pangkalan Data Konsultan Kekayaan Intelektual' => 'Sistem registrasi, verifikasi, dan direktori pencarian Konsultan Kekayaan Intelektual yang terdaftar resmi di DJKI.',
            'Aplikasi Repository Source Code' => 'Platform pengelolaan kode sumber (source code), kontrol versi, dan manajemen hak akses pengembang aplikasi internal DJKI.',
            'Aplikasi Jaringan Dokumentasi dan Informasi Hukum DJKI' => 'Layanan JDIH yang menyediakan katalog peraturan perundang-undangan, keputusan, dan dokumen hukum di bidang Kekayaan Intelektual.',
            'EKII' => 'Sistem Elektronik Kekayaan Intelektual Indonesia untuk pengajuan permohonan, monitoring status, dan pembayaran PNBP layanan KI.',
            'Dashboard Monitoring DJKI' => 'Sistem dashboard eksekutif untuk memantau statistik permohonan dan capaian kinerja layanan Kekayaan Intelektual secara real-time.',
            'Website Marketplace' => 'Platform etalase digital dan pemasaran produk-produk inovasi serta ekonomi kreatif yang telah terdaftar Kekayaan Intelektualnya.',
            'Website Pangkalan Data Kekayaan Intelektual' => 'Layanan penelusuran data publik (PDKI) untuk memeriksa status dan rincian permohonan Merek, Paten, Hak Cipta, dan Desain Industri.',
            'Email Dinas DJKI' => 'Layanan surat elektronik (webmail) resmi pegawai di lingkungan Direktorat Jenderal Kekayaan Intelektual (@dgip.go.id).',
            'Aplikasi Pembuatan Kode Billing Pasca Permohonan (Simpaki)' => 'Sistem penerbitan, validasi, dan pengelolaan riwayat kode billing pembayaran PNBP pasca permohonan layanan Kekayaan Intelektual.',
            'Aplikasi Sistem Administrasi Kekayaan Intelektual' => 'Sistem inti pengelolaan administrasi permohonan, pemeriksaan kelengkapan dokumen, penomoran, dan penerbitan sertifikat KI.',
            'Siviki' => 'Sistem Informasi Visualisasi dan Pelacakan Berkas Kekayaan Intelektual untuk memantau posisi progres berkas permohonan.',
            'Event DGIP' => 'Sistem manajemen agenda acara, registrasi peserta kegiatan, sosialisasi, dan publikasi materi acara resmi DJKI.',
            'Indonesia Proposal' => 'Aplikasi pengajuan, peninjauan (review), persetujuan proposal kegiatan, dan pemantauan anggaran kerja di lingkungan DJKI.',
            'IP Expose' => 'Portal publikasi artikel ilmiah, kajian riset, dan ruang diskusi seputar perkembangan Kekayaan Intelektual.',
            'Portal Magang' => 'Sistem informasi pendaftaran, seleksi, presensi harian, dan penerbitan sertifikat bagi peserta program magang di DJKI.',
        ];

        $apps = ManajemenApp::all();
        foreach ($apps as $app) {
            $updates = [];
            if (empty($app->kode_tiket)) {
                $updates['kode_tiket'] = ManajemenApp::generateAutoCode($app->nama);
            }
            if (empty($app->deskripsi)) {
                $updates['deskripsi'] = $defaultDescriptions[$app->nama]
                    ?? "Layanan sistem informasi dan operasional aplikasi {$app->nama} di lingkungan Direktorat Jenderal Kekayaan Intelektual (DJKI).";
            }
            if (!empty($updates)) {
                $app->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('manajemen_apps', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('manajemen_apps', 'kode_tiket')) {
                $cols[] = 'kode_tiket';
            }
            if (Schema::hasColumn('manajemen_apps', 'deskripsi')) {
                $cols[] = 'deskripsi';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

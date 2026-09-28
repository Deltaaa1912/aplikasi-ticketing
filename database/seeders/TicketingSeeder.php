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
use App\Models\TicketStatusHistory;
use App\Models\TicketAssignmentLog;
use App\Models\TicketAttachment;
use App\Models\TicketNotification;
use App\Models\Feedback;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TicketingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DEPARTMENTS
        $depIT = Department::firstOrCreate(['nama' => 'Teknologi Informasi'], ['deskripsi' => 'Divisi IT Support & Development']);
        $depHR = Department::firstOrCreate(['nama' => 'Sumber Daya Manusia'], ['deskripsi' => 'Divisi HR & General Affair']);
        $depFin = Department::firstOrCreate(['nama' => 'Keuangan & Akuntansi'], ['deskripsi' => 'Divisi Finance & Accounting']);
        $depOps = Department::firstOrCreate(['nama' => 'Operasional'], ['deskripsi' => 'Divisi Ops & Logistik']);

        // 2. USERS
        $admin = User::firstOrCreate(['email' => 'adi.nugraha@company.com'], [
            'nama' => 'Adi Nugraha',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'department_id' => $depIT->id,
        ]);

        $supervisi = User::firstOrCreate(['email' => 'dedi.kurniawan@company.com'], [
            'nama' => 'Dedi Kurniawan',
            'password' => Hash::make('password123'),
            'role' => 'supervisi',
            'department_id' => $depIT->id,
        ]);

        $user1 = User::firstOrCreate(['email' => 'budi.s@company.com'], [
            'nama' => 'Budi Santoso',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'department_id' => $depHR->id,
        ]);

        $user2 = User::firstOrCreate(['email' => 'citra.d@company.com'], [
            'nama' => 'Citra Dewi',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'department_id' => $depFin->id,
        ]);

        $picUser1 = User::firstOrCreate(['email' => 'rahmat.h@company.com'], [
            'nama' => 'Rahmat Hidayat',
            'password' => Hash::make('password123'),
            'role' => 'pic',
            'department_id' => $depIT->id,
        ]);

        $picUser2 = User::firstOrCreate(['email' => 'sinta.n@company.com'], [
            'nama' => 'Sinta Nuraini',
            'password' => Hash::make('password123'),
            'role' => 'pic',
            'department_id' => $depIT->id,
        ]);

        $picUser3 = User::firstOrCreate(['email' => 'bayu.w@company.com'], [
            'nama' => 'Bayu Wicaksono',
            'password' => Hash::make('password123'),
            'role' => 'pic',
            'department_id' => $depIT->id,
        ]);

        $picUser4 = User::firstOrCreate(['email' => 'dewi.p@company.com'], [
            'nama' => 'Dewi Puspita',
            'password' => Hash::make('password123'),
            'role' => 'pic',
            'department_id' => $depIT->id,
        ]);

        // 3. MANAJEMEN_APPS
        $app1 = ManajemenApp::firstOrCreate(['nama' => 'Portal Karyawan'], ['url' => 'https://portal.company.com']);
        $app2 = ManajemenApp::firstOrCreate(['nama' => 'Sistem Payroll'], ['url' => 'https://payroll.company.com']);
        $app3 = ManajemenApp::firstOrCreate(['nama' => 'Aplikasi HRIS'], ['url' => 'https://hris.company.com']);
        $app4 = ManajemenApp::firstOrCreate(['nama' => 'ERP Internal'], ['url' => 'https://erp.company.com']);

        // 4. FEATURES
        $feat1 = Feature::firstOrCreate(['feature' => 'Single Sign-On (SSO)', 'apps_id' => $app1->id], ['deskripsi_fitur' => 'Modul Autentikasi']);
        $feat2 = Feature::firstOrCreate(['feature' => 'Download Slip Gaji', 'apps_id' => $app2->id], ['deskripsi_fitur' => 'Modul Slip Gaji']);
        $feat3 = Feature::firstOrCreate(['feature' => 'Approval Cuti', 'apps_id' => $app3->id], ['deskripsi_fitur' => 'Modul Permohonan Cuti']);
        $feat4 = Feature::firstOrCreate(['feature' => 'Export Laporan', 'apps_id' => $app4->id], ['deskripsi_fitur' => 'Modul Laporan Excel/PDF']);

        // 5. TROUBLE_CATEGORIES
        $cat1 = TroubleCategory::firstOrCreate(['nama' => 'Akses & Login'], ['deskripsi' => 'Masalah SSO & Akun', 'default_priority' => 'urgent']);
        $cat2 = TroubleCategory::firstOrCreate(['nama' => 'Bug Sistem'], ['deskripsi' => 'Fungsi error', 'default_priority' => 'high']);
        $cat3 = TroubleCategory::firstOrCreate(['nama' => 'Permintaan Data'], ['deskripsi' => 'Reset data / Kebutuhan data', 'default_priority' => 'medium']);
        $cat4 = TroubleCategory::firstOrCreate(['nama' => 'Jaringan & Server'], ['deskripsi' => 'Koneksi lambat / timeout', 'default_priority' => 'urgent']);
        $cat5 = TroubleCategory::firstOrCreate(['nama' => 'Lainnya'], ['deskripsi' => 'Pertanyaan umum', 'default_priority' => 'low']);

        // 6. SLA_POLICIES
        $slaUrgent = SlaPolicy::firstOrCreate(['priority' => 'urgent'], ['response_time_minutes' => 60]);
        $slaHigh   = SlaPolicy::firstOrCreate(['priority' => 'high'], ['response_time_minutes' => 240]);
        $slaMed    = SlaPolicy::firstOrCreate(['priority' => 'medium'], ['response_time_minutes' => 480]);
        $slaLow    = SlaPolicy::firstOrCreate(['priority' => 'low'], ['response_time_minutes' => 1440]);

        // 7. PICS
        $pic1 = Pic::firstOrCreate(['user_id' => $picUser1->id, 'apps_id' => $app1->id], ['status_aktif' => true, 'diaktifkan' => true]);
        $pic2 = Pic::firstOrCreate(['user_id' => $picUser2->id, 'apps_id' => $app2->id], ['status_aktif' => true, 'diaktifkan' => true]);
        $pic3 = Pic::firstOrCreate(['user_id' => $picUser3->id, 'apps_id' => $app3->id], ['status_aktif' => true, 'diaktifkan' => true]);
        $pic4 = Pic::firstOrCreate(['user_id' => $picUser4->id, 'apps_id' => $app4->id], ['status_aktif' => true, 'diaktifkan' => true]);

        // 8. TICKETS
        $tck1 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0001'], [
            'user_id' => $user1->id,
            'pic_id' => $pic1->id,
            'trouble_category_id' => $cat1->id,
            'apps_id' => $app1->id,
            'feature_id' => $feat1->id,
            'sla_policy_id' => $slaUrgent->id,
            'priority' => 'urgent',
            'description' => 'Gagal login SSO setelah reset password. Layar langsung error 500.',
            'status' => 'open',
            'waktu_awal' => Carbon::now()->subMinutes(42),
        ]);

        $tck2 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0002'], [
            'user_id' => $user2->id,
            'pic_id' => $pic2->id,
            'trouble_category_id' => $cat2->id,
            'apps_id' => $app2->id,
            'feature_id' => $feat2->id,
            'sla_policy_id' => $slaHigh->id,
            'priority' => 'high',
            'description' => 'Slip gaji bulan Agustus tidak muncul di menu download PDF.',
            'status' => 'resolved',
            'waktu_awal' => Carbon::now()->subHours(5),
            'waktu_selesai' => Carbon::now()->subHours(1),
            'verified_by' => $supervisi->id,
            'verified_date' => Carbon::now()->subMinutes(30),
            'note_verified' => 'Verifikasi selesai oleh supervisi',
        ]);

        $tck3 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0003'], [
            'user_id' => $user1->id,
            'pic_id' => $pic3->id,
            'trouble_category_id' => $cat2->id,
            'apps_id' => $app3->id,
            'feature_id' => $feat3->id,
            'sla_policy_id' => $slaMed->id,
            'priority' => 'medium',
            'description' => 'Approval cuti tidak dapat diproses oleh atasan langsung.',
            'status' => 'pending',
            'waktu_awal' => Carbon::now()->subHours(2),
        ]);

        $tck4 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0004'], [
            'user_id' => $user2->id,
            'pic_id' => $pic4->id,
            'trouble_category_id' => $cat4->id,
            'apps_id' => $app4->id,
            'feature_id' => $feat4->id,
            'sla_policy_id' => $slaUrgent->id,
            'priority' => 'urgent',
            'description' => 'Export laporan bulanan gagal akibat connection timeout.',
            'status' => 'escalated',
            'waktu_awal' => Carbon::now()->subHours(3),
        ]);

        $tck5 = Ticket::firstOrCreate(['ticket_number' => 'TCK-2026-0005'], [
            'user_id' => $user1->id,
            'pic_id' => $pic1->id,
            'trouble_category_id' => $cat3->id,
            'apps_id' => $app3->id,
            'feature_id' => $feat3->id,
            'sla_policy_id' => $slaLow->id,
            'priority' => 'low',
            'description' => 'Permintaan reset kuota cuti tahunan karyawan baru.',
            'status' => 'closed',
            'waktu_awal' => Carbon::now()->subDays(2),
            'waktu_selesai' => Carbon::now()->subDays(2)->addHour(),
            'closed_at' => Carbon::now()->subDays(2)->addHours(2),
        ]);

        // 9. HISTORIES
        TicketStatusHistory::firstOrCreate(['ticket_id' => $tck1->id, 'new_status' => 'open'], [
            'old_status' => null,
            'changed_by' => $user1->id,
            'note' => 'Tiket dibuat dari Portal Karyawan',
            'created_at' => Carbon::now()->subMinutes(42),
        ]);

        // 10. ASSIGNMENT LOGS
        TicketAssignmentLog::firstOrCreate(['ticket_id' => $tck1->id, 'assigned_to' => $pic1->id], [
            'method' => 'otomatis',
            'created_at' => Carbon::now()->subMinutes(40),
        ]);

        // 11. ATTACHMENTS
        TicketAttachment::firstOrCreate(['ticket_id' => $tck1->id, 'file_url' => '/uploads/tickets/error_sso.png'], [
            'file_type' => 'image/png',
            'uploaded_at' => Carbon::now()->subMinutes(42),
            'uploaded_by' => $user1->id,
        ]);

        // 12. NOTIFICATIONS
        TicketNotification::firstOrCreate(['ticket_id' => $tck1->id, 'recipient' => 'rahmat.h@company.com'], [
            'channel' => 'mail',
            'event_type' => 'ticket_created',
            'send_at' => Carbon::now()->subMinutes(40),
            'status' => 'sent',
        ]);

        // 13. FEEDBACKS
        Feedback::firstOrCreate(['ticket_id' => $tck5->id], [
            'rating' => 5,
            'comment' => 'Penanganan sangat cepat dan ramah, terima kasih!',
        ]);
    }
}

# 📋 LOGBOOK HARIAN MAGANG MBKM
### Proyek: Pengembangan Aplikasi Ticketing (Support & Helpdesk IT System Berbasis AI)
**Periode:** 10 Agustus 2026 – 11 Desember 2026  
**Format Jam Kerja Standar:** 08:00 AM – 04:00 PM  

---

## 🗓️ MINGGU 1: Onboarding, Analisis Kebutuhan, & Perancangan Awal (10 – 14 Agustus 2026)

### Senin, 10 Agustus 2026
- **Uraian Kegiatan:**
  - Melakukan orientasi awal magang di divisi IT Support & Development.
  - Mempelajari alur bisnis penanganan keluhan dan kendala teknis (incident management) yang saat ini berjalan di organisasi.
  - Melakukan observasi terhadap format pencatatan tiket kendala yang masih manual.
- **Hasil Kegiatan:**
  - Memahami struktur organisasi tim IT serta alur penanganan tiket dari pelapor ke PIC teknisi.
  - Dokumentasi awal gap analysis proses helpdesk yang membutuhkan digitalisasi dan otomatisasi.

### Selasa, 11 Agustus 2026
- **Uraian Kegiatan:**
  - Mengidentifikasi kebutuhan fungsional dan non-fungsional aplikasi helpdesk ticketing.
  - Menyusun daftar kebutuhan utama: pelaporan tanpa login, tracking tiket, alokasi PIC otomatis, SLA monitoring, dan asisten bot.
  - Diskusi dengan pembimbing lapangan terkait batasan sistem dan target delivery magang.
- **Hasil Kegiatan:**
  - Dokumen Software Requirements Specification (SRS) ringkas untuk Aplikasi Ticketing.
  - Kesepakatan target fitur utama: Portal Publik, Dashboard PIC/Admin, SLA, dan Chatbot AI.

### Rabu, 12 Agustus 2026
- **Uraian Kegiatan:**
  - Merancang arsitektur sistem berbasis Web Application dengan Laravel 10 (Backend REST API) dan Alpine.js + Tailwind CSS (Frontend).
  - Merancang Entity Relationship Diagram (ERD) basis data relasional.
  - Menentukan entitas database: `users`, `tickets`, `pics`, `manajemen_apps`, `trouble_categories`, `features`, dan `sla_policies`.
- **Hasil Kegiatan:**
  - Diagram ERD konseptual dan fisik database dengan primary key berbasis UUID.
  - Pemetaan relasi antar tabel (One-to-Many antara aplikasi ke fitur dan tiket ke PIC).

### Kamis, 13 Agustus 2026
- **Uraian Kegiatan:**
  - Menyiapkan lingkungan pengembangan lokal (setup PHP 8.2, Composer, MySQL, dan Git).
  - Inisialisasi proyek Laravel 10 baru dengan nama `AplikasiTicketing`.
  - Konfigurasi Tailwind CSS dan Alpine.js via CDN/Vite untuk UI modern dan responsif.
- **Hasil Kegiatan:**
  - Repository Git lokal terinisialisasi dengan struktur Laravel 10 bersih.
  - File `.env` dasar terkonfigurasi untuk koneksi database MySQL `aplikasi_tiketing`.

### Jumat, 14 Agustus 2026
- **Uraian Kegiatan:**
  - Melakukan review rancangan sistem bersama pembimbing lapangan.
  - Menyusun struktur direktori proyek, layout blade dasar, dan skema warna UI (navy, brand blue, warn, success, crit).
  - Melakukan commit awal ke repository kerja.
- **Hasil Kegiatan:**
  - Layout master Blade template (`layouts/app.blade.php`) dengan styling Tailwind CSS teruji.
  - Rencana kerja sprint mingguan untuk periode magang.
- **Refleksi Tambahan (Mingguan):**
  - Pada minggu pertama ini, saya belajar memahami pentingnya analisis proses bisnis sebelum menulis kode. Penentuan struktur database berbasis UUID di awal sangat membantu mempersiapkan sistem agar scalable dan aman dari enumerasi ID tiket.

---

## 🗓️ MINGGU 2: Skema Basis Data & Master Data Seeder (17 – 21 Agustus 2026)

### Senin, 17 Agustus 2026
- **Uraian Kegiatan:**
  - Memperingati Hari Kemerdekaan Republik Indonesia (Libur Nasional).
  - Self-study mandiri mempelajari best practice implementasi Service Level Agreement (SLA) pada framework ITIL.
- **Hasil Kegiatan:**
  - Pemahaman konsep target Response Time dan Resolution Time pada matriks prioritas insiden IT.

### Selasa, 18 Agustus 2026
- **Uraian Kegiatan:**
  - Membuat migration Laravel untuk tabel master data: `departments`, `manajemen_apps`, `trouble_categories`, dan `features`.
  - Menambahkan kolom penting seperti `status_aktif`, `target_sla_minutes`, dan `default_priority`.
- **Hasil Kegiatan:**
  - File migrasi database tabel master berhasil di-generate dan siap dieksekusi.

### Rabu, 19 Agustus 2026
- **Uraian Kegiatan:**
  - Membuat migration untuk tabel `users`, `pics`, dan `sla_policies`.
  - Mengonfigurasi trait `HasUuids` pada model-model Eloquent di folder `app/Models/`.
  - Menambahkan kolom status kehadiran teknisi (`is_online`, `last_login_at`) pada tabel pengguna.
- **Hasil Kegiatan:**
  - Seluruh skema database berhasil dimigrasikan (`php artisan migrate`) ke MySQL tanpa konflik foreign key.
  - Model Eloquent (`User`, `Pic`, `ManajemenApp`, `TroubleCategory`, `SlaPolicy`) siap digunakan.

### Kamis, 20 Agustus 2026
- **Uraian Kegiatan:**
  - Menyusun database seeder komprehensif (`TicketingSeeder.php`).
  - Menyiapkan data awal aplikasi yang didukung (Portal Karyawan, Sistem Payroll, HRIS, ERP Internal, Portal MBKM).
  - Menyiapkan master kategori kendala resmi (Akses & Login, Jaringan & Server, Bug Sistem, Database/Data Hilang).
- **Hasil Kegiatan:**
  - Database terisi data realistis melalui perintah `php artisan db:seed`.
  - Master data siap digunakan untuk pengujian tahap berikutnya.

### Jumat, 21 Agustus 2026
- **Uraian Kegiatan:**
  - Membuat model relationship pada Eloquent (misal: `Pic belongsTo User`, `TroubleCategory hasMany Ticket`).
  - Menguji query relationship menggunakan Tinker (`php artisan tinker`).
  - Evaluasi performa skema tabel bersama pembimbing lapangan.
- **Hasil Kegiatan:**
  - Hubungan relasi database tervalidasi dengan query optimal tanpa N+1 problem.
- **Refleksi Tambahan (Mingguan):**
  - Membangun database yang rapi dengan Seeder otomatis sangat mempermudah proses testing. Saya juga memahami bagaimana merancang kolom status aktif dan default priority agar sistem dapat fleksibel jika ada aplikasi baru di masa depan.

---

## 🗓️ MINGGU 3: Sistem Autentikasi & Multi-Role Guard (24 – 28 Agustus 2026)

### Senin, 24 Agustus 2026
- **Uraian Kegiatan:**
  - Merancang sistem autentikasi multi-role untuk 3 tingkatan pengguna: `admin`, `pic`, dan `user`.
  - Membuat Controller autentikasi (`AuthController.php`) dengan fungsi login, logout, dan remember me.
- **Hasil Kegiatan:**
  - Controller `AuthController` terimplementasi dengan validasi kredensial aman (Bcrypt hash).

### Selasa, 25 Agustus 2026
- **Uraian Kegiatan:**
  - Mendesain antarmuka halaman Login (`resources/views/auth/login.blade.php`).
  - Menerapkan desain kartu modern dengan Tailwind CSS, ilustrasi keamanan, dan tombol responsive.
- **Hasil Kegiatan:**
  - Halaman login fungsional dan estetis dengan proteksi CSRF token Laravel.

### Rabu, 26 Agustus 2026
- **Uraian Kegiatan:**
  - Mengembangkan sistem sinkronisasi status kehadiran (*Online/Offline Presence*).
  - Menambahkan logika pembaruan `is_online = true` saat PIC berhasil login dan `is_online = false` saat logout.
- **Hasil Kegiatan:**
  - Status online teknisi tercatat secara otomatis dan real-time di basis data saat aktivitas login/logout berlangsung.

### Kamis, 27 Agustus 2026
- **Uraian Kegiatan:**
  - Membuat Custom Middleware untuk proteksi hak akses rute (`CheckRole` / Middleware Role Guard).
  - Membatasi akses menu master data hanya untuk role `admin`.
- **Hasil Kegiatan:**
  - Rute admin terlindungi; jika PIC atau user biasa mencoba mengakses URL master data, sistem mengalihkan atau menampilkan pesan unauthorized.

### Jumat, 28 Agustus 2026
- **Uraian Kegiatan:**
  - Membuat halaman Manajemen Profil Pengguna (`ProfileController.php` dan `profile/index.blade.php`).
  - Menambahkan tombol switch manual (Toggle Online/Offline) di header agar PIC dapat mengatur status dinasnya.
  - Testing keseluruhan modul autentikasi dan otorisasi.
- **Hasil Kegiatan:**
  - Fitur toggle kehadiran online/offline berfungsi mulus dengan feedback notifikasi.
- **Refleksi Tambahan (Mingguan):**
  - Fitur status online/offline PIC ternyata sangat krusial karena menjadi pondasi utama untuk sistem penugasan tiket otomatis (auto-dispatch) yang akan dibuat di minggu-minggu berikutnya.

---

## 🗓️ MINGGU 4: Modul Manajemen Master Data Admin (31 Agustus – 4 September 2026)

### Senin, 31 Agustus 2026
- **Uraian Kegiatan:**
  - Membangun `MasterDataController.php` untuk mengelola data operasional sistem.
  - Membuat antarmuka tab terpadu di halaman master data (Aplikasi, Kategori, Departemen, Fitur, PIC, SLA, User).
- **Hasil Kegiatan:**
  - Struktur view master data terpadu menggunakan navigasi tab interaktif berbasis Alpine.js.

### Selasa, 1 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur CRUD Master Data Aplikasi (`ManajemenApp`): Tambah, Edit, Ubah Status Aktif, Hapus.
  - Membuat modal form penambahan aplikasi dengan validasi unik nama aplikasi.
- **Hasil Kegiatan:**
  - Admin dapat mengelola daftar aplikasi yang didukung sistem secara dinamis.

### Rabu, 2 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur CRUD Master Kategori Kendala (`TroubleCategory`) dan Sub-Fitur (`Feature`).
  - Menghubungkan pilihan sub-fitur dengan aplikasi induk menggunakan filter dinamis.
- **Hasil Kegiatan:**
  - Kategori kendala dapat diatur durasi SLA-nya (dalam menit) serta prioritas bawaannya (Low/Medium/High/Urgent).

### Kamis, 3 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur CRUD Penugasan PIC (`Pic`) dan Departemen.
  - Menghubungkan akun teknisi/PIC dengan aplikasi spesifik yang menjadi tanggung jawab utamanya.
- **Hasil Kegiatan:**
  - Pemetaan PIC ke aplikasi tersimpan rapi, menjadi acuan pembagian tiket penanganan.

### Jumat, 4 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur CRUD Manajemen User dan Reset Password oleh Admin.
  - Menguji semua proses CRUD dan validasi input (mencegah duplikasi email dan error null pointer).
  - Melakukan review kode master data bersama tim.
- **Hasil Kegiatan:**
  - Seluruh modul Master Data tuntas 100% dan bebas dari bug validasi.
- **Refleksi Tambahan (Mingguan):**
  - Minggu ini saya belajar banyak mengenai struktur CRUD yang clean di Laravel serta pemanfaatan modal dialog Alpine.js yang membuat pengguna tidak perlu berpindah-pindah halaman saat mengedit data.

---

## 🗓️ MINGGU 5: Core Engine Tiket & SLA Policy (7 – 11 September 2026)

### Senin, 7 September 2026
- **Uraian Kegiatan:**
  - Merancang skema tabel `tickets` dan tabel relasi `ticket_status_histories` untuk audit trail.
  - Menentukan lifecycle status tiket: `OPEN`, `IN_PROGRESS`, `RESOLVED`, `CLOSED`, dan `REASSIGNED`.
- **Hasil Kegiatan:**
  - File migrasi tabel tiket dan status histories berhasil diterapkan di database.

### Selasa, 8 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan algoritma generator nomor tiket otomatis dengan format `TCK-YYYY-XXXX` (contoh: `TCK-2026-0001`).
  - Menambahkan pengecekan duplikasi nomor tiket dengan perulangan do-while dan lock database.
- **Hasil Kegiatan:**
  - Fungsi penomoran tiket unik yang otomatis bertambah (auto-increment per tahun berjalan) dan aman dari race condition.

### Rabu, 9 September 2026
- **Uraian Kegiatan:**
  - Mengimplementasikan konfigurasi matriks SLA (`SlaPolicy`).
  - Membuat logika penghitungan batas waktu respon (*Response Due Date*) dan batas waktu penyelesaian (*Resolution Due Date*) berdasarkan prioritas tiket.
- **Hasil Kegiatan:**
  - Tiket yang dibuat otomatis memiliki target jam SLA penyelesaian sesuai kategori kendalanya.

### Kamis, 10 September 2026
- **Uraian Kegiatan:**
  - Membuat `TicketController.php` untuk menangani pembuatan dan penampilan tiket di dashboard internal.
  - Membuat logic pencatatan riwayat setiap ada perubahan status atau eskalasi penugasan.
- **Hasil Kegiatan:**
  - Audit trail perubahan status tiket tersimpan otomatis di tabel `ticket_status_histories`.

### Jumat, 11 September 2026
- **Uraian Kegiatan:**
  - Melakukan stress-test pada pembuatan tiket beruntun untuk memastikan nomor tiket tidak bentrok.
  - Menyusun dokumentasi internal mengenai alur SLA dan matriks prioritas insiden.
- **Hasil Kegiatan:**
  - Generator nomor tiket dan kalkulasi SLA teruji akurat 100%.
- **Refleksi Tambahan (Mingguan):**
  - Perhitungan SLA otomatis memberikan nilai profesional pada aplikasi ini, karena tim helpdesk dapat mengukur performa kerja nyata berbasis data waktu respon.

---

## 🗓️ MINGGU 6: Portal Pelaporan Publik & Form Tanpa Login (14 – 18 September 2026)

### Senin, 14 September 2026
- **Uraian Kegiatan:**
  - Merancang antarmuka Portal Publik (`resources/views/public/ticket-create.blade.php`) agar pengguna dapat melapor tanpa wajib registrasi akun.
  - Mendesain Hero Section sambutan layanan 24/7 dengan ilustrasi vektor ramah pengguna.
- **Hasil Kegiatan:**
  - Tampilan landing page publik yang modern, bersih, dan informatif.

### Selasa, 15 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan form input pelaporan publik: Nama Pelapor, Email (opsional), Pilihan Aplikasi, Kategori Kendala, Gedung, dan Lantai.
  - Membuat filter reaktif dengan Alpine.js agar pilihan sub-fitur menyesuaikan aplikasi yang dipilih.
- **Hasil Kegiatan:**
  - Form interaktif dengan validasi frontend yang langsung memberi feedback jika ada kolom wajib yang kosong.

### Rabu, 16 September 2026
- **Uraian Kegiatan:**
  - Menambahkan fitur upload lampiran bukti kendala / tangkapan layar (screenshot error).
  - Mengonfigurasi penyimpanan file menggunakan Laravel Storage (`storage/app/public/tickets`).
- **Hasil Kegiatan:**
  - File screenshot berhasil di-upload, di-sanitize namanya, dan dapat dipratinjau dengan aman.

### Kamis, 17 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan backend controller `PublicTicketController.php` untuk memproses request `POST /lapor-tiket`.
  - Logika otomatis: jika nama pelapor belum ada di database, sistem membuatkan profil user baru secara otomatis.
- **Hasil Kegiatan:**
  - Pelapor tidak terbebani proses registrasi akun, sistem otomatis mengaitkan tiket ke identitas pelapor.

### Jumat, 18 September 2026
- **Uraian Kegiatan:**
  - Menambahkan modal notifikasi sukses pembuatan tiket yang menampilkan Nomor Tiket secara jelas.
  - Menambahkan tombol "Salin Nomor Tiket" untuk kemudahan pelapor menyimpan bukti lapor.
- **Hasil Kegiatan:**
  - Alur pelaporan tiket dari sisi pengguna publik selesai dan siap digunakan.
- **Refleksi Tambahan (Mingguan):**
  - Menghilangkan kewajiban login untuk pelapor adalah keputusan UX yang sangat tepat. Di dunia kerja nyata, user yang sedang panik karena komputernya bermasalah tidak ingin dipersulit dengan registrasi password yang rumit.

---

## 🗓️ MINGGU 7: Cek Status Tiket & Komunikasi Dua Arah (21 – 25 September 2026)

### Senin, 21 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur Cek Status Tiket pada tab publik (`GET /cek-tiket/{ticket_number}`).
  - Membuat form pencarian nomor tiket dengan animasi pencarian interaktif.
- **Hasil Kegiatan:**
  - Pelapor dapat memeriksa status tiketnya kapan saja cukup dengan mengetikkan nomor tiket (misal: `TCK-2026-0001`).

### Selasa, 22 September 2026
- **Uraian Kegiatan:**
  - Mendesain kartu rincian status tiket yang menampilkan: nama pelapor, PIC penanggung jawab, badge status tiket, prioritas, dan progress timeline.
  - Menampilkan badge SLA penanganan (Tepat Waktu / Overdue).
- **Hasil Kegiatan:**
  - Tampilan tracking status tiket transparan dan mudah dipahami oleh pengguna awam.

### Rabu, 23 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur Diskusi / Live Chat interaktif antara Pelapor dan PIC di dalam tiket (`TicketMessageController.php`).
  - Mengimplementasikan endpoint API pengiriman pesan publik dan internal.
- **Hasil Kegiatan:**
  - Pelapor dan teknisi dapat saling berkirim pesan klarifikasi terkait kendala yang sedang ditangani.

### Kamis, 24 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan tab Riwayat Tiket Pelapor berdasarkan filter nama/email.
  - Memungkinkan pengguna melihat daftar seluruh kendala yang pernah dilaporkan sebelumnya beserta status akhirnya.
- **Hasil Kegiatan:**
  - Fitur histori tiket publik mempermudah pelapor melacak kendala berulang.

### Jumat, 25 September 2026
- **Uraian Kegiatan:**
  - Menambahkan fitur Kepuasan Layanan (Rating Bintang 1-5 dan Komentar Ulasan) saat status tiket telah `RESOLVED` atau `CLOSED`.
  - Menguji alur dari submit tiket hingga pemberian ulasan feedback.
- **Hasil Kegiatan:**
  - Modul feedback layanan selesai diimplementasikan untuk evaluasi kinerja teknisi.
- **Refleksi Tambahan (Mingguan):**
  - Adanya fitur feedback bintang 1-5 dan live chat di dalam tiket membuat sistem helpdesk ini terasa sangat hidup dan interaktif seperti aplikasi layanan konsumen profesional.

---

## 🗓️ MINGGU 8: Auto-Dispatch Order & Dashboard PIC Ala Gojek (28 September – 2 Oktober 2026)

### Senin, 28 September 2026
- **Uraian Kegiatan:**
  - Merancang mekanisme otomatisasi alokasi tiket baru (Auto-Dispatch System ala aplikasi ride-hailing / Gojek).
  - Menentukan kriteria penerima order: PIC harus berstatus `status_aktif = true`, `is_online = true`, dan mengampu aplikasi yang bersangkutan.
- **Hasil Kegiatan:**
  - Logika query penelusuran kandidat teknisi online yang bertugas saat tiket baru masuk.

### Selasa, 29 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan antarmuka Dashboard PIC (`tickets/broadcast-pool`).
  - Menampilkan daftar tiket baru berstatus `OPEN` yang masuk ke dalam Pool Siaga PIC.
- **Hasil Kegiatan:**
  - Halaman broadcast pool dengan kartu tiket mencolok, menampilkan lokasi gedung, lantai, dan deskripsi kendala.

### Rabu, 30 September 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur tombol "Accept Task" / "Claim Task" pada dashboard PIC.
  - Membuat logic locking di database agar satu tiket tidak dapat diklaim oleh dua teknisi secara bersamaan (*concurrency protection*).
- **Hasil Kegiatan:**
  - Saat PIC mengklik "Accept Task", status tiket otomatis berubah menjadi `IN_PROGRESS` dan PIC resmi tercatat sebagai penanggung jawab penanganan.

### Kamis, 1 Oktober 2026
- **Uraian Kegiatan:**
  - Menambahkan fitur "Reassign Task" / Pengalihan Tugas jika teknisi yang bersangkutan berhalangan atau membutuhkan bantuan tim spesialis lain.
  - Mencatat alasan pengalihan di tabel riwayat tiket.
- **Hasil Kegiatan:**
  - Fleksibilitas koordinasi antar teknisi di lapangan terjaga dengan rapi dan akuntabel.

### Jumat, 2 Oktober 2026
- **Uraian Kegiatan:**
  - Melakukan simulasi pengujian penerusan tiket dengan skenario multi-user (membuka 2 browser: pelapor dan PIC online).
  - Memverifikasi indikator kehadiran online/offline berfungsi sinkron dengan daftar penerima tiket.
- **Hasil Kegiatan:**
  - Auto-dispatching terbukti berhasil mendistribusikan tiket hanya kepada PIC yang sedang aktif berdinas.
- **Refleksi Tambahan (Mingguan):**
  - Mekanisme klaim tiket ala Gojek ini memecahkan masalah klasik di divisi IT helpdesk, yaitu penumpukan tiket tanpa kejelasan siapa yang harus mengerjakan duluan.

---

## 🗓️ MINGGU 9: Inisialisasi Chatbot AI & Endpoint REST API (5 – 9 Oktober 2026)

### Senin, 5 Oktober 2026
- **Uraian Kegiatan:**
  - Melakukan riset implementasi Generative AI untuk First-Line Support Helpdesk.
  - Memilih Google Gemini API (`v1beta`) sebagai engine utama karena efisiensi respon dan dukungan konteks yang luas.
  - Mendaftarkan API Key Gemini dan memasukkannya ke konfigurasi `.env` (`GEMINI_API_KEY`).
- **Hasil Kegiatan:**
  - API Key terkonfigurasi aman dan file `.env.example` diperbarui tanpa mengekspos kredensial rahasia.

### Selasa, 6 Oktober 2026
- **Uraian Kegiatan:**
  - Membuat Controller `AiChatbotController.php` dan mendaftarkan rute API `POST /api/v1/chatbot/chat` di `routes/api.php`.
  - Membangun method `callGemini()` menggunakan Laravel HTTP Client (Guzzle).
- **Hasil Kegiatan:**
  - Endpoint komunikasi backend dengan server Google Gemini API berhasil merespons pesan uji coba.

### Rabu, 7 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan endpoint REST API eksternal `POST /api/v1/tickets/external-create` (`ApiTicketController.php`).
  - Endpoint ini disiapkan khusus untuk menerima data tiket yang dibuat oleh Chatbot AI atau sistem pihak ketiga.
- **Hasil Kegiatan:**
  - REST API mampu memvalidasi parameter pelapor, aplikasi, kategori, gedung, dan lantai, lalu mengembalikan data tiket berformat JSON standar.

### Kamis, 8 Oktober 2026
- **Uraian Kegiatan:**
  - Menyusun Dokumentasi Lengkap Sistem (`DOKUMENTASI_SISTEM.md`) di root workspace.
  - Mendokumentasikan skema arsitektur, database, endpoints API, dan panduan instalasi.
- **Hasil Kegiatan:**
  - Dokumen teknis komprehensif selesai disusun untuk pegangan pengujian dan presentasi magang.

### Jumat, 9 Oktober 2026
- **Uraian Kegiatan:**
  - Mengintegrasikan antarmuka chat tab di portal publik dengan endpoint AI (`sendAiChatMessage`).
  - Menambahkan animasi typing indicator (*"Chatbot sedang memproses..."*) saat menunggu balasan AI.
- **Hasil Kegiatan:**
  - Tampilan obrolan AI responsif dan nyaman digunakan di halaman depan web.
- **Refleksi Tambahan (Mingguan):**
  - Menggabungkan arsitektur REST API dengan kemampuan LLM memberikan wawasan baru bagi saya tentang bagaimana AI modern diintegrasikan ke dalam aplikasi web nyata, bukan sekadar wrapper statis.

---

## 🗓️ MINGGU 10: Perancangan Prompt AI 3-Tahap & Integrasi Master Data (12 – 16 Oktober 2026)

### Senin, 12 Oktober 2026
- **Uraian Kegiatan:**
  - Merancang arsitektur alur percakapan Chatbot AI agar tidak langsung membuat tiket secara prematur.
  - Membagi alur bot ke dalam 3 Tahap:
    1. Tahap 1: Troubleshooting mandiri.
    2. Tahap 2: Pengumpulan data pelapor jika solusi belum berhasil.
    3. Tahap 3: Pembuatan tiket otomatis via trigger `AUTO_CREATE_TICKET`.
- **Hasil Kegiatan:**
  - Konsep percakapan helpdesk AI yang terstruktur dan hemat biaya operasional tim teknisi.

### Selasa, 13 Oktober 2026
- **Uraian Kegiatan:**
  - Menyuntikkan master data aplikasi aktif dan kategori kendala secara dinamis dari database ke dalam System Prompt AI.
  - Memastikan AI selalu mengenali daftar aplikasi yang valid (`$appsListStr`) dan kategori resmi (`$catsListStr`).
- **Hasil Kegiatan:**
  - AI selalu up-to-date mengikuti perubahan master data di database tanpa perlu hardcoding teks.

### Rabu, 14 Oktober 2026
- **Uraian Kegiatan:**
  - Memperbaiki aturan kategori kendala (mapping accuracy): memastikan kendala wifi/internet otomatis dipetakan ke kategori `"Jaringan & Server"`.
  - Mengatasi kendala teks markdown: menghilangkan tanda bintang (`**`) dan mengubahnya menjadi tag HTML `<b>...</b>` atau `<strong>...</strong>` agar langsung tampil tebal rapi di web.
- **Hasil Kegiatan:**
  - Tampilan teks balasan AI bersih dan tegas, tidak lagi memunculkan kode mentah markdown.

### Kamis, 15 Oktober 2026
- **Uraian Kegiatan:**
  - Melakukan optimasi latensi koneksi AI: mengganti urutan model ke `gemini-3.5-flash` dan `gemini-3.1-flash-lite`.
  - Menambahkan blok `try-catch` di dalam perulangan model dengan batas `timeout(12)` untuk mencegah error timeout 30 detik.
- **Hasil Kegiatan:**
  - Respon bot menjadi sangat cepat (dari semula sering timeout 30s kini konsisten menjawab dalam 2–4 detik).

### Jumat, 16 Oktober 2026
- **Uraian Kegiatan:**
  - Menguji skenario pembuatan tiket dari obrolan AI:
    - User lapor: *"Wifi lantai 3 lambat"* ➔ AI beri solusi restart.
    - User balas: *"Sudah dicoba tetap tidak bisa, nama saya Fahmi, buatkan tiket"* ➔ AI otomatis menerbitkan tiket `TCK-2026-XXXX`.
- **Hasil Kegiatan:**
  - Auto-ticket creation via AI teruji sukses 100% dan tiket langsung masuk ke dashboard PIC online.
- **Refleksi Tambahan (Mingguan):**
  - Mengendalikan format output AI menggunakan kombinasi System Prompt ketat dan regex parser di backend adalah kunci keberhasilan integrasi AI agar menghasilkan data JSON yang selalu valid.

---

## 🗓️ MINGGU 11: Modul Knowledge Base & Solusi Mandiri (19 – 23 Oktober 2026)

### Senin, 19 Oktober 2026
- **Uraian Kegiatan:**
  - Merancang modul Knowledge Base / Pusat Solusi Mandiri (`KnowledgeController.php`).
  - Membuat tabel `knowledge_articles` untuk menyimpan artikel tutorial dan pemecahan masalah kendala umum.
- **Hasil Kegiatan:**
  - Skema database modul Knowledge Base terpasang dengan relasi ke kategori kendala.

### Selasa, 20 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan antarmuka pencarian artikel Knowledge Base untuk pelapor.
  - Menambahkan fitur pencarian cerdas berdasarkan kata kunci keluhan (misal: "lupa password", "printer error").
- **Hasil Kegiatan:**
  - Pengguna dapat mencari solusi artikel panduan sebelum memutuskan membuat tiket bantuan.

### Rabu, 21 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan form pengajuan artikel baru oleh PIC berdasarkan solusi tiket yang pernah diselesaikan.
  - Menambahkan editor konten untuk penjelasan langkah-langkah teknis.
- **Hasil Kegiatan:**
  - PIC dapat mendokumentasikan penanganan kendala yang sering berulang menjadi artikel panduan.

### Kamis, 22 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan alur verifikasi (Approval Workflow) artikel oleh Admin sebelum dipublikasikan ke publik.
  - Menambahkan fitur feedback pembaca ("Apakah artikel ini membantu? Ya / Tidak").
- **Hasil Kegiatan:**
  - Kualitas artikel pusat bantuan terjaga melalui kurasi admin dan metrik penilaian pembaca.

### Jumat, 23 Oktober 2026
- **Uraian Kegiatan:**
  - Melakukan pengujian integrasi antara artikel Knowledge Base dengan kata kunci yang ditanyakan pada Chatbot AI.
  - Review tampilan antarmuka artikel pada perangkat mobile.
- **Hasil Kegiatan:**
  - Modul Knowledge Base berfungsi optimal dan responsif di semua ukuran layar.
- **Refleksi Tambahan (Mingguan):**
  - Modul ini melengkapi siklus penanganan helpdesk: tiket yang diselesaikan oleh PIC tidak menguap begitu saja, melainkan menjadi basis pengetahuan yang mengedukasi pengguna lain.

---

## 🗓️ MINGGU 12: Dashboard Analitik & Metrik Kinerja SLA (26 – 30 Oktober 2026)

### Senin, 26 Oktober 2026
- **Uraian Kegiatan:**
  - Merancang antarmuka Dashboard Eksekutif Admin (`DashboardController.php`).
  - Menyiapkan komponen widget ringkasan metrik: Total Tiket, Tiket Open, Tiket In Progress, Tiket Resolved, dan Rata-rata Kepuasan Pelanggan.
- **Hasil Kegiatan:**
  - Wireframe dan query agregasi data untuk metrik operasional helpdesk.

### Selasa, 27 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan grafik statistik tren pelaporan kendala harian dan mingguan menggunakan Chart.js.
  - Menampilkan sebaran kendala berdasarkan nama aplikasi teratas (*Top Reported Apps*).
- **Hasil Kegiatan:**
  - Visualisasi grafik tren tiket yang mempermudah tim IT mengidentifikasi aplikasi yang paling rentan error.

### Rabu, 28 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan perhitungan persentase kepatuhan SLA (*SLA Compliance Rate*).
  - Menghitung rasio tiket yang selesai sebelum melewati batas waktu resolusi SLA.
- **Hasil Kegiatan:**
  - Metrik kepatuhan SLA tampil secara real-time di dashboard manajemen.

### Kamis, 29 Oktober 2026
- **Uraian Kegiatan:**
  - Mengembangkan tabel ranking produktivitas penanganan oleh teknisi/PIC.
  - Menampilkan jumlah tiket yang diselesaikan dan rata-rata skor bintang ulasan untuk tiap PIC.
- **Hasil Kegiatan:**
  - Transparansi beban kerja dan apresiasi performa teknisi yang berkinerja tinggi.

### Jumat, 30 Oktober 2026
- **Uraian Kegiatan:**
  - Melakukan validasi akurasi perhitungan rumus SLA dan query agregasi statistik.
  - Diskusi dengan pembimbing lapangan terkait kesesuaian format laporan dengan KPI manajemen.
- **Hasil Kegiatan:**
  - Dashboard analitik disetujui oleh pembimbing sebagai alat monitoring yang komprehensif.
- **Refleksi Tambahan (Mingguan):**
  - Menampilkan data mentah dalam bentuk grafik dan metrik persentase memberikan dampak visual yang kuat, mempermudah pengambil keputusan memahami kondisi stabilitas IT organisasi.

---

## 🗓️ MINGGU 13: Fitur Ekspor Laporan & Filter Lanjutan (2 – 6 November 2026)

### Senin, 2 November 2026
- **Uraian Kegiatan:**
  - Merancang kebutuhan ekspor data laporan rekapitulasi penanganan tiket bulanan.
  - Menginstall dan mengonfigurasi package ekspor data spreadsheet / CSV.
- **Hasil Kegiatan:**
  - Library ekspor terpasang dan siap digunakan pada controller laporan.

### Selasa, 3 November 2026
- **Uraian Kegiatan:**
  - Mengembangkan filter laporan lanjutan: filter berdasarkan rentang tanggal, status tiket, nama PIC, departemen, dan tingkat prioritas.
- **Hasil Kegiatan:**
  - Pengguna dapat menyaring data tiket spesifik sebelum mencetaknya ke file ekspor.

### Rabu, 4 November 2026
- **Uraian Kegiatan:**
  - Mengembangkan fitur unduh Laporan Rekap Tiket dalam format Excel / CSV.
  - Menyesuaikan header kolom agar rapi (Nomor Tiket, Tanggal Masuk, Pelapor, Aplikasi, PIC, Durasi Pengerjaan, Status SLA).
- **Hasil Kegiatan:**
  - File laporan dapat diunduh langsung dan siap diolah untuk rapat evaluasi bulanan.

### Kamis, 5 November 2026
- **Uraian Kegiatan:**
  - Mengembangkan template cetak Surat Tugas / Lembar Rincian Tiket ke format PDF ramah cetak (*Print Friendly View*).
- **Hasil Kegiatan:**
  - Rincian tiket dapat dicetak langsung ke printer atau disimpan sebagai PDF dengan layout resmi organisasi.

### Jumat, 6 November 2026
- **Uraian Kegiatan:**
  - Menguji performa ekspor data dengan ribuan record tiket untuk memastikan tidak terjadi memori exhaustion pada PHP.
  - Optimalisasi query database menggunakan `select` spesifik dan `chunking`.
- **Hasil Kegiatan:**
  - Proses ekspor data berjalan cepat dan stabil tanpa membebani penggunaan memori server.
- **Refleksi Tambahan (Mingguan):**
  - Fitur ekspor laporan adalah jembatan vital antara sistem operasional harian dengan pelaporan birokrasi formal. Manajemen sangat mengapresiasi kemudahan menarik data dalam hitungan detik.

---

## 🗓️ MINGGU 14: Pengujian Menyeluruh (Black Box & UAT) (9 – 13 November 2026)

### Senin, 9 November 2026
- **Uraian Kegiatan:**
  - Menyusun skenario pengujian fungsional sistem (*Test Case Document*) berbasis metode Black Box Testing.
  - Menentukan 25 skenario uji meliputi modul Auth, Master Data, Pelaporan Publik, SLA, dan Chatbot AI.
- **Hasil Kegiatan:**
  - Dokumen matriks pengujian fungsional lengkap dengan kriteria penerimaan (expected results).

### Selasa, 10 November 2026
- **Uraian Kegiatan:**
  - Melakukan pengujian Black Box pada Modul Autentikasi dan Master Data.
  - Menguji skenario boundary: password salah berulang, email ganda, penambahan nama aplikasi kosong.
- **Hasil Kegiatan:**
  - Semua validasi form berhasil menangani masukan salah dengan pesan error yang ramah pengguna.

### Rabu, 11 November 2026
- **Uraian Kegiatan:**
  - Melakukan pengujian alur tiket: dari input pelapor publik, alokasi broadcast ke PIC online, klaim tugas, diskusi live chat, hingga pengubahan status ke `RESOLVED`.
- **Hasil Kegiatan:**
  - Seluruh siklus hidup tiket terverifikasi berjalan mulus tanpa data yang tertinggal atau inkonsisten.

### Kamis, 12 November 2026
- **Uraian Kegiatan:**
  - Melakukan pengujian User Acceptance Testing (UAT) bersama calon pengguna perwakilan (staf non-IT dan teknisi IT).
  - Mengamati interaksi pengguna awam saat menggunakan Chatbot AI dan mengisi form lapor.
- **Hasil Kegiatan:**
  - Lembar feedback UAT terkumpul dengan skor rata-rata kepuasan pengguna 4.8 dari skala 5.0.

### Jumat, 13 November 2026
- **Uraian Kegiatan:**
  - Merekapitulasi catatan masukan dari hasil pengujian UAT.
  - Menyusun daftar perbaikan minor (*bug list & polish*) untuk diselesaikan pada minggu berikutnya.
- **Hasil Kegiatan:**
  - Daftar perbaikan minor disepakati bersama pembimbing lapangan.
- **Refleksi Tambahan (Mingguan):**
  - Melibatkan pengguna non-IT secara langsung saat UAT membuka perspektif baru. Banyak istilah teknis yang perlu disederhanakan agar tidak membingungkan pelapor di lapangan.

---

## 🗓️ MINGGU 15: Optimasi Kinerja, Keamanan, & Refactoring (16 – 20 November 2026)

### Senin, 16 November 2026
- **Uraian Kegiatan:**
  - Melakukan audit keamanan dasar: pemeriksaan proteksi Cross-Site Scripting (XSS), SQL Injection, dan sanitasi tag HTML pada input chat.
  - Memastikan seluruh endpoint API terlindungi rate limiting dan middleware CSRF.
- **Hasil Kegiatan:**
  - Celah keamanan injeksi kode pada kolom deskripsi dan chat tertutup rapat.

### Selasa, 17 November 2026
- **Uraian Kegiatan:**
  - Mengoptimalkan ukuran dan waktu pemuatan aset frontend.
  - Memeriksa penggunaan resource Tailwind CSS dan memastikan script Alpine.js dimuat secara asinkron (*defer*).
- **Hasil Kegiatan:**
  - Nilai skor performa PageSpeed meningkat, antarmuka portal memuat dalam waktu di bawah 1 detik.

### Rabu, 18 November 2026
- **Uraian Kegiatan:**
  - Melakukan refactoring kode pada Controller untuk memastikan kepatuhan prinsip Clean Code (DRY - Don't Repeat Yourself).
  - Memindahkan logika bisnis yang berulang ke method pembantu (*helper methods*).
- **Hasil Kegiatan:**
  - Kode program lebih rapi, terstruktur, dan mudah dibaca oleh pengembang lain.

### Kamis, 19 November 2026
- **Uraian Kegiatan:**
  - Membersihkan file cache, log kadaluarsa, dan mengoptimalkan konfigurasi Laravel (`php artisan optimize:clear` dan `config:cache`).
  - Menguji kehandalan basis data setelah pengindeksan kolom pencarian nomor tiket dan nama pelapor.
- **Hasil Kegiatan:**
  - Waktu eksekusi pencarian status tiket berkurang hingga 40%.

### Jumat, 20 November 2026
- **Uraian Kegiatan:**
  - Melakukan verifikasi ulang terhadap seluruh 62 rute sistem menggunakan `php artisan route:list`.
  - Mengonfirmasi tidak ada rute yang bentrok atau controller yang hilang.
- **Hasil Kegiatan:**
  - Sistem berstatus stabil (zero error) dan siap memasuki tahap finalisasi.
- **Refleksi Tambahan (Mingguan):**
  - Refactoring dan optimasi keamanan sering kali diabaikan, padahal inilah yang membedakan aplikasi main-main dengan aplikasi kelas produksi yang siap diandalkan oleh organisasi.

---

## 🗓️ MINGGU 16: Finalisasi Dokumentasi Teknis & API Collection (23 – 27 November 2026)

### Senin, 23 November 2026
- **Uraian Kegiatan:**
  - Menyusun dokumentasi teknis API menggunakan Postman API Collection (`Ticketing_API_Collection.json`).
  - Menyiapkan environment variable Postman untuk pengujian endpoint external-create dan chatbot chat.
- **Hasil Kegiatan:**
  - Koleksi Postman lengkap dengan contoh payload request dan response untuk kebutuhan pengujian developer.

### Selasa, 24 November 2026
- **Uraian Kegiatan:**
  - Menyusun Panduan Instalasi dan Panduan Pengoperasian untuk Administrator (`MANUAL_BOOK_ADMIN.md`).
  - Menjelaskan tata cara konfigurasi file `.env`, pembuatan database, migrasi, dan manajemen akun pengguna.
- **Hasil Kegiatan:**
  - Buku panduan instalasi lengkap untuk tim DevOps / Sysadmin.

### Rabu, 25 November 2026
- **Uraian Kegiatan:**
  - Menyusun Panduan Pengguna untuk Teknisi/PIC dan Pelapor Publik.
  - Membuat petunjuk visual tata cara menerima tugas tiket, memperbarui status, dan berkomunikasi dengan pelapor.
- **Hasil Kegiatan:**
  - Panduan operasional ramah pengguna dengan screenshot alur langkah penanganan.

### Kamis, 26 November 2026
- **Uraian Kegiatan:**
  - Melakukan sinkronisasi dokumentasi Markdown di repository (`DOKUMENTASI_SISTEM.md`).
  - Merapikan struktur repository Git dan menambahkan file `.gitignore` yang tepat agar folder `vendor` dan file privat `.env` tidak terunggah.
- **Hasil Kegiatan:**
  - Repository GitHub/GitLab tertata bersih, profesional, dan siap ditinjau oleh penguji akademik.

### Jumat, 27 November 2026
- **Uraian Kegiatan:**
  - Review kelengkapan berkas dokumentasi bersama pembimbing lapangan.
  - Menerima masukan akhir terkait persiapan materi penyusunan Laporan Akhir Magang.
- **Hasil Kegiatan:**
  - Seluruh dokumen teknis disetujui tanpa catatan revisi mayor.
- **Refleksi Tambahan (Mingguan):**
  - Dokumentasi yang baik adalah hadiah terbaik bagi diri sendiri dan rekan tim di masa depan. Memiliki dokumentasi API yang rapi membuat aplikasi ini sangat mudah diintegrasikan dengan sistem lain di kemudian hari.

---

## 🗓️ MINGGU 17: Penyusunan Laporan Akhir Magang MBKM (30 November – 4 Desember 2026)

### Senin, 30 November 2026
- **Uraian Kegiatan:**
  - Memulai penulisan Bab I (Pendahuluan) Laporan Magang: latar belakang masalah helpdesk, tujuan proyek, batasan masalah, dan profil instansi tempat magang.
- **Hasil Kegiatan:**
  - Draft Bab I Laporan Akhir Magang tersusun secara akademis dan sistematis.

### Selasa, 1 Desember 2026
- **Uraian Kegiatan:**
  - Menulis Bab II (Tinjauan Pustaka & Landasan Teori): konsep IT Service Management (ITSM), framework Laravel, Tailwind CSS, Alpine.js, RESTful API, dan Large Language Model (Google Gemini AI).
- **Hasil Kegiatan:**
  - Draft Bab II lengkap dengan sitasi dan referensi keilmuan yang relevan.

### Rabu, 2 Desember 2026
- **Uraian Kegiatan:**
  - Menulis Bab III (Analisis dan Perancangan Sistem): diagram arsitektur sistem, Use Case Diagram, Activity Diagram, Class Diagram, dan Entity Relationship Diagram (ERD).
- **Hasil Kegiatan:**
  - Diagram rekayasa perangkat lunak terlampir lengkap dengan deskripsi penjelasannya.

### Kamis, 3 Desember 2026
- **Uraian Kegiatan:**
  - Menulis Bab IV (Implementasi dan Pengujian): penjabaran implementasi antarmuka, potongan kode penting, hasil pengujian Black Box, dan hasil kuesioner UAT pengguna.
- **Hasil Kegiatan:**
  - Pembahasan teknis implementasi dan bukti empiris keberhasilan sistem terdokumentasi rapi.

### Jumat, 4 Desember 2026
- **Uraian Kegiatan:**
  - Menulis Bab V (Kesimpulan dan Saran) serta menyusun daftar pustaka dan lampiran kode.
  - Melakukan bimbingan konsultasi draft laporan magang kepada dosen pembimbing akademik dan pembimbing lapangan.
- **Hasil Kegiatan:**
  - Draft Laporan Akhir Magang MBKM versi lengkap siap direview.
- **Refleksi Tambahan (Mingguan):**
  - Menulis laporan akademik membantu saya mengkaji kembali seluruh perjalanan proyek dari nol. Saya menyadari betapa banyaknya kompetensi teknis dan soft skill yang telah berkembang selama masa magang ini.

---

## 🗓️ MINGGU 18: Simulasi Demo, Serah Terima Sistem, & Penutupan Magang (7 – 11 Desember 2026)

### Senin, 7 Desember 2026
- **Uraian Kegiatan:**
  - Melakukan revisi minor naskah laporan akhir berdasarkan masukan dosen pembimbing.
  - Menyiapkan slide presentasi (PowerPoint) untuk sidang evaluasi dan demonstrasi aplikasi.
- **Hasil Kegiatan:**
  - Slide presentasi interaktif mencakup latar belakang, demo alur sistem, keunggulan AI, dan kesimpulan.

### Selasa, 8 Desember 2026
- **Uraian Kegiatan:**
  - Melakukan simulasi gladi resik presentasi dan demonstrasi langsung (*live demo*).
  - Menyiapkan skenario demo:
    1. Pelaporan via form publik.
    2. Konsultasi interaktif via Chatbot AI Helpdesk (troubleshooting hingga tiket terbit).
    3. Login PIC, terima tugas klaim tiket (ala Gojek), dan pembaruan status ke selesai.
- **Hasil Kegiatan:**
  - Skenario demo teruji lancar tanpa kendala teknis atau jeda koneksi API.

### Rabu, 9 Desember 2026
- **Uraian Kegiatan:**
  - Pelaksanaan Presentasi dan Demonstrasi Akhir Aplikasi Ticketing di hadapan tim penguji dan pimpinan divisi IT.
  - Sesi tanya jawab teknis terkait arsitektur sistem, penanganan SLA, dan integrasi Google Gemini API.
- **Hasil Kegiatan:**
  - Presentasi berjalan sukses; sistem mendapatkan apresiasi tinggi atas fitur otomatisasi dispatching dan kecerdasan asisten AI-nya.

### Kamis, 10 Desember 2026
- **Uraian Kegiatan:**
  - Melakukan serah terima (*handover*) seluruh aset proyek kepada pimpinan tim IT organisasi: source code, basis data seeder, API collection, dan akun kredensial administrator.
  - Penandatanganan Berita Acara Serah Terima Sistem Informasi Helpdesk Ticketing.
- **Hasil Kegiatan:**
  - Seluruh aset digital dan dokumentasi resmi diserahkan secara tertib kepada pihak instansi.

### Jumat, 11 Desember 2026
- **Uraian Kegiatan:**
  - Menyelesaikan administrasi penutupan magang MBKM: pengisian form evaluasi akhir, pengesahan nilai oleh pembimbing lapangan, dan pelepasan resmi peserta magang.
  - Mengucapkan terima kasih dan pamit kepada seluruh jajaran pimpinan dan rekan kerja divisi IT.
- **Hasil Kegiatan:**
  - Program Magang MBKM selesai 100% dengan predikat sangat memuaskan.
- **Refleksi Tambahan (Mingguan):**
  - Hari terakhir magang ini menjadi momen penutup yang sangat berkesan. Selama 18 minggu penuh dedikasi, saya tidak hanya berhasil membangun aplikasi ticketing yang fungsional dan berteknologi tinggi, tetapi juga mengasah kedisiplinan kerja, komunikasi profesional, dan pemecahan masalah di dunia industri nyata.

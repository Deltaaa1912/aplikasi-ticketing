# LOGBOOK KEGIATAN HARIAN
### PROGRAM MAGANG MBKM UPN “VETERAN” JAKARTA
* **Nama:** Muhammad Fahmi Hamzah
* **NIM:** 2410511021
* **Program Studi:** S1 Informatika
* **Fakultas:** Ilmu Komputer
* **Tempat Magang:** Kementerian Hukum Direktorat Jenderal Kekayaan Intelektual (DJKI)
* **Pembimbing Lapangan:** Urim Carry Wilson Sitio, S. Kom., MMSI
* **Tanggal Mulai Magang:** 10 Agustus 2026
* **Tanggal Berakhir Magang:** 11 Desember 2026

---

### 🗓️ MINGGU 1 (10 – 14 Agustus 2026)
* **Senin, 10 Agustus 2026**
  * **Uraian Kegiatan:** Melakukan perkenalan dengan pimpinan divisi, pembimbing lapangan (Pak Urim), staf IT, serta orientasi lingkungan kerja di DJKI.
  * **Hasil Kegiatan:** Memahami struktur organisasi, peraturan kerja, dan alur penugasan magang.
* **Selasa, 11 Agustus 2026**
  * **Uraian Kegiatan:** Mempelajari konsep dasar Service Level Agreement (SLA) dalam tata kelola layanan helpdesk IT.
  * **Hasil Kegiatan:** Memahami batasan waktu respon dan penyelesaian insiden pada sistem IT pemerintah.
* **Rabu, 12 Agustus 2026**
  * **Uraian Kegiatan:** Mendalami parameter matriks prioritas SLA (Low, Medium, High, Urgent) yang berlaku di operasional DJKI.
  * **Hasil Kegiatan:** Catatan parameter SLA yang akan dijadikan acuan logika perhitungan pada aplikasi.
* **Kamis, 13 Agustus 2026**
  * **Uraian Kegiatan:** Mempelajari alur hidup (*lifecycle*) tiket penanganan insiden dan keterhubungannya dengan SLA.
  * **Hasil Kegiatan:** Diagram alur status tiket: *Open ➔ In Progress ➔ Resolved ➔ Closed*.
* **Jumat, 14 Agustus 2026**
  * **Uraian Kegiatan:** Menganalisis kendala proses penanganan tiket yang ada saat ini serta merumuskan kebutuhan otomatisasi sistem helpdesk.
  * **Hasil Kegiatan:** Dokumen resume kebutuhan awal pengembangan Aplikasi Ticketing.
  * **Refleksi Kegiatan:** *Memahami SLA memberikan gambaran bahwa kecepatan respon tim IT sangat menentukan efisiensi pelayanan publik di instansi pemerintah.*

---

### 🗓️ MINGGU 2 (17 – 21 Agustus 2026)
* **Senin, 17 Agustus 2026**
  * **Uraian Kegiatan:** Libur Nasional Peringatan Hari Kemerdekaan Republik Indonesia ke-81.
  * **Hasil Kegiatan:** Libur Nasional.
* **Selasa, 18 Agustus 2026**
  * **Uraian Kegiatan:** Menganalisis kebutuhan fungsional antarmuka pelapor (user portal) dan antarmuka pengelola (admin/teknisi PIC).
  * **Hasil Kegiatan:** Daftar modul utama sistem (Portal Lapor Publik, Chatbot, Web Admin, dan Broadcast Pool).
* **Rabu, 19 Agustus 2026**
  * **Uraian Kegiatan:** Merancang use case diagram dan activity diagram untuk alur pelaporan kendala tanpa login.
  * **Hasil Kegiatan:** Dokumen use case spesifikasi alur pengguna helpdesk.
* **Kamis, 20 Agustus 2026**
  * **Uraian Kegiatan:** Merancang Entity Relationship Diagram (ERD) basis data sistem tiket menggunakan primary key berbasis UUID.
  * **Hasil Kegiatan:** Diagram skema ERD untuk tabel `tickets`, `users`, `pics`, `manajemen_apps`, dan `trouble_categories`.
* **Jumat, 21 Agustus 2026**
  * **Uraian Kegiatan:** Melakukan review rancangan database dan relasi antar tabel bersama pembimbing lapangan.
  * **Hasil Kegiatan:** Persetujuan skema relasi database oleh pembimbing lapangan.
  * **Refleksi Kegiatan:** *Penggunaan UUID sangat tepat untuk nomor tiket publik agar nomor ID tidak mudah ditebak dan data transaksi lebih aman.*

---

### 🗓️ MINGGU 3 (24 – 28 Agustus 2026)
* **Senin, 24 Agustus 2026**
  * **Uraian Kegiatan:** Menyusun wireframe rancangan antarmuka publik dan dashboard admin di Figma.
  * **Hasil Kegiatan:** Mockup desain layout portal publik dan tabel daftar tiket.
* **Selasa, 25 Agustus 2026**
  * **Uraian Kegiatan:** Libur Nasional Kelahiran Nabi Muhammad SAW (Maulid Nabi).
  * **Hasil Kegiatan:** Libur Nasional.
* **Rabu, 26 Agustus 2026**
  * **Uraian Kegiatan:** Menyempurnakan rancangan kamus data (data dictionary) atribut tabel aplikasi, kategori kendala, dan PIC.
  * **Hasil Kegiatan:** Dokumen kamus data lengkap dengan tipe data dan batasan constraint.
* **Kamis, 27 Agustus 2026**
  * **Uraian Kegiatan:** Menyiapkan environment pengembangan: instalasi PHP 8.2, Composer, MySQL, serta inisialisasi framework Laravel 10.
  * **Hasil Kegiatan:** Proyek Laravel 10 terkonfigurasi dengan Git repository lokal.
* **Jumat, 28 Agustus 2026**
  * **Uraian Kegiatan:** Mengonfigurasi integrasi Tailwind CSS dan Alpine.js pada master layout Blade.
  * **Hasil Kegiatan:** Template dasar blade siap pakai dengan styling responsif.
  * **Refleksi Kegiatan:** *Persiapan environment dan desain mockup yang matang di awal sangat menghemat waktu coding pada tahap implementasi.*

---

### 🗓️ MINGGU 4 (31 Agustus – 4 September 2026)
* **Senin, 31 Agustus 2026**
  * **Uraian Kegiatan:** Membuat file migrasi database Laravel untuk tabel master: `departments`, `manajemen_apps`, dan `trouble_categories`.
  * **Hasil Kegiatan:** File migration tabel master data berhasil di-generate.
* **Selasa, 1 September 2026**
  * **Uraian Kegiatan:** Menjalankan migrasi database ke MySQL (`php artisan migrate`) dan mengonfigurasi trait `HasUuids` pada model Eloquent.
  * **Hasil Kegiatan:** Tabel master data terbentuk di database MySQL dengan struktur UUID.
* **Rabu, 2 September 2026**
  * **Uraian Kegiatan:** Membuat migrasi tabel `users`, penugasan `pics`, serta kebijakan `sla_policies`.
  * **Hasil Kegiatan:** Tabel relasi pengguna dan teknisi berhasil terhubung dengan foreign key.
* **Kamis, 3 September 2026**
  * **Uraian Kegiatan:** Membuat file migrasi tabel transaksi utama `tickets` dan audit trail `ticket_status_histories`.
  * **Hasil Kegiatan:** Seluruh skema database ticketing berhasil dimigrasikan tanpa error constraint.
* **Jumat, 4 September 2026**
  * **Uraian Kegiatan:** Menyusun file `TicketingSeeder.php` untuk menginjeksi data awal aplikasi DJKI, kategori masalah, dan akun PIC.
  * **Hasil Kegiatan:** Database terisi data pengujian melalui perintah `php artisan db:seed`.
  * **Refleksi Kegiatan:** *Melakukan migrasi terstruktur dengan seeder membuat proses reset dan pengujian database dapat dilakukan dalam hitungan detik.*

---

### 🗓️ MINGGU 5 (7 – 11 September 2026)
* **Senin, 7 September 2026**
  * **Uraian Kegiatan:** Membangun modul autentikasi multi-role (`AuthController.php`) untuk login Admin, PIC, dan Pengguna.
  * **Hasil Kegiatan:** Fitur login dengan enkripsi Bcrypt dan proteksi CSRF.
* **Selasa, 8 September 2026**
  * **Uraian Kegiatan:** Mengembangkan halaman Dashboard Web Admin (`DashboardController.php`) dengan kartu ringkasan metrik tiket.
  * **Hasil Kegiatan:** Halaman utama dashboard menampilkan metrik tiket Open, In Progress, dan Resolved.
* **Rabu, 9 September 2026**
  * **Uraian Kegiatan:** Mengembangkan modul CRUD Master Data Aplikasi (`ManajemenApp`) pada Web Admin.
  * **Hasil Kegiatan:** Admin dapat menambah, mengedit, dan menonaktifkan aplikasi yang didukung.
* **Kamis, 10 September 2026**
  * **Uraian Kegiatan:** Mengembangkan modul CRUD Kategori Kendala (`TroubleCategory`) lengkap dengan pengaturan SLA dan prioritas.
  * **Hasil Kegiatan:** Admin dapat mengatur target waktu penyelesaian untuk tiap jenis permasalahan.
* **Jumat, 11 September 2026**
  * **Uraian Kegiatan:** Mengembangkan modul CRUD Penugasan PIC dan pengaturan Manajemen Pengguna.
  * **Hasil Kegiatan:** Admin dapat memetakan teknisi PIC ke aplikasi yang menjadi tanggung jawabnya.
  * **Refleksi Kegiatan:** *Fitur master data dinamis sangat penting agar sistem tidak kaku saat terjadi penambahan aplikasi baru di lingkungan instansi.*

---

### 🗓️ MINGGU 6 (14 – 18 September 2026)
* **Senin, 14 September 2026**
  * **Uraian Kegiatan:** Mendesain antarmuka Portal Pelaporan Publik (`public/ticket-create.blade.php`) tanpa mewajibkan login pengguna.
  * **Hasil Kegiatan:** Halaman publik dengan hero banner informasi layanan helpdesk 24/7.
* **Selasa, 15 September 2026**
  * **Uraian Kegiatan:** Mengembangkan formulir pelaporan interaktif (Nama, Aplikasi, Kategori, Gedung, Lantai, dan Deskripsi).
  * **Hasil Kegiatan:** Form lapor interaktif menggunakan Alpine.js dengan validasi input frontend.
* **Rabu, 16 September 2026**
  * **Uraian Kegiatan:** Mengembangkan fitur upload lampiran gambar/screenshot bukti kendala ke Laravel File Storage.
  * **Hasil Kegiatan:** Bukti error berhasil diunggah dan tersimpan aman di server lokal.
* **Kamis, 17 September 2026**
  * **Uraian Kegiatan:** Mengembangkan generator nomor tiket otomatis berformat `TCK-YYYY-XXXX` di `PublicTicketController.php`.
  * **Hasil Kegiatan:** Setiap pelaporan otomatis mendapatkan nomor registrasi tiket unik.
* **Jumat, 18 September 2026**
  * **Uraian Kegiatan:** Mengembangkan fitur modal sukses pembuatan tiket yang menampilkan nomor tiket dan tombol salin.
  * **Hasil Kegiatan:** Pengguna mendapatkan konfirmasi nomor tiket yang siap dilacak statusnya.
  * **Refleksi Kegiatan:** *Kemudahan pelaporan tanpa registrasi password terbukti menurunkan resistensi pengguna saat ingin menyampaikan keluhan IT.*

---

### 🗓️ MINGGU 7 (21 – 25 September 2026)
* **Senin, 21 September 2026**
  * **Uraian Kegiatan:** Merancang antarmuka Chatbot Helpdesk di portal publik dengan Alpine.js.
  * **Hasil Kegiatan:** Komponen chat container dengan percakapan interaktif dan simulasi wizard langkah demi langkah.
* **Selasa, 22 September 2026**
  * **Uraian Kegiatan:** Mengembangkan tab Cek Status Tiket (`/cek-tiket`) agar pelapor dapat memantau penanganan kendalanya.
  * **Hasil Kegiatan:** Kartu detail status tiket menampilkan badge progres, nama PIC, dan waktu SLA.
* **Rabu, 23 September 2026**
  * **Uraian Kegiatan:** Mengembangkan fitur Live Chat diskusi dua arah antara Pelapor dan PIC pada tiket (`TicketMessageController.php`).
  * **Hasil Kegiatan:** Riwayat pesan klarifikasi kendala tersimpan rapi pada detail tiket.
* **Kamis, 24 September 2026**
  * **Uraian Kegiatan:** Merancang modul Knowledge Management / Pusat Bantuan (`KnowledgeController.php`).
  * **Hasil Kegiatan:** Skema database tabel artikel panduan dan dokumentasi solusi umum.
* **Jumat, 25 September 2026**
  * **Uraian Kegiatan:** Mengembangkan antarmuka pencarian artikel solusi mandiri pada modul Knowledge Management.
  * **Hasil Kegiatan:** Pengguna dapat mencari tutorial penanganan kendala umum sebelum membuat tiket.
  * **Refleksi Kegiatan:** *Fitur cek status dan live chat meningkatkan transparansi pelayanan IT, meminimalisir pertanyaan berulang mengenai progress perbaikan.*

---

### 🗓️ MINGGU 8 (28 September – 2 Oktober 2026)
* **Senin, 28 September 2026**
  * **Uraian Kegiatan:** Menyempurnakan modul Knowledge Management dengan fitur review dan persetujuan (approval) artikel oleh Admin.
  * **Hasil Kegiatan:** Artikel panduan terkurasi dengan baik sebelum dipublikasikan ke pengguna.
* **Selasa, 29 September 2026**
  * **Uraian Kegiatan:** Menambahkan fitur feedback pembaca ("Apakah artikel ini membantu?") pada Knowledge Management.
  * **Hasil Kegiatan:** Metrik penghitung artikel bermanfaat (*helpful count*) berfungsi.
* **Rabu, 30 September 2026**
  * **Uraian Kegiatan:** Mengembangkan tab Riwayat Tiket Pelapor berdasarkan identitas pelapor.
  * **Hasil Kegiatan:** Pelapor dapat meninjau seluruh tiket yang pernah ia buat sebelumnya.
* **Kamis, 1 Oktober 2026**
  * **Uraian Kegiatan:** Menambahkan fitur Penilaian Layanan (Rating Bintang 1-5 dan Ulasan) saat tiket berstatus `RESOLVED`.
  * **Hasil Kegiatan:** Form ulasan kepuasan teknisi tersimpan di database untuk evaluasi performa tim IT.
* **Jumat, 2 Oktober 2026**
  * **Uraian Kegiatan:** Melakukan pengujian alur modul Knowledge Management dan Feedback Pengguna.
  * **Hasil Kegiatan:** Modul Knowledge Management dan Feedback tuntas diuji tanpa kendala.
  * **Refleksi Kegiatan:** *Menyediakan artikel solusi mandiri dapat mengurangi beban kerja tim helpdesk untuk masalah sepele seperti reset cache browser.*

---

### 🗓️ MINGGU 9 (5 – 9 Oktober 2026)
* **Senin, 5 Oktober 2026**
  * **Uraian Kegiatan:** Merancang sistem alokasi penugasan tiket otomatis (Auto-Dispatching ala Gojek).
  * **Hasil Kegiatan:** Konsep penugasan tiket berbasis kehadiran online teknisi yang mengampu aplikasi terkait.
* **Selasa, 6 Oktober 2026**
  * **Uraian Kegiatan:** Mengembangkan fitur status kehadiran teknisi (*Online/Offline Presence*) saat login, logout, atau tombol toggle profil.
  * **Hasil Kegiatan:** Kolom `is_online` teknisi ter-update otomatis di database.
* **Rabu, 7 Oktober 2026**
  * **Uraian Kegiatan:** Mengembangkan halaman Broadcast Pool / Kolam Siaga Tiket pada dashboard PIC (`tickets/broadcast-pool`).
  * **Hasil Kegiatan:** Tiket berstatus `OPEN` otomatis tampil di daftar siaga teknisi yang sedang aktif online.
* **Kamis, 8 Oktober 2026**
  * **Uraian Kegiatan:** Mengembangkan tombol aksi "Accept Task" / "Claim Task" dengan proteksi lock database.
  * **Hasil Kegiatan:** Tiket yang diklaim langsung beralih status ke `IN_PROGRESS` di bawah tanggung jawab PIC terkait.
* **Jumat, 9 Oktober 2026**
  * **Uraian Kegiatan:** Menyusun dokumentasi teknis sistem awal (`DOKUMENTASI_SISTEM.md`) dan koleksi pengujian Postman API.
  * **Hasil Kegiatan:** Dokumentasi komprehensif arsitektur sistem dan endpoints API.
  * **Refleksi Kegiatan:** *Mekanisme auto-dispatch menghilangkan kebingungan pembagian tugas teknisi, tiket baru langsung terdistribusi kepada PIC yang siaga.*

---

### 🗓️ MINGGU 10 (12 – 16 Oktober 2026)
* **Senin, 12 Oktober 2026**
  * **Uraian Kegiatan:** Menghubungkan Chatbot ke AI Cloud melalui Google Gemini API (`AiChatbotController.php`).
  * **Hasil Kegiatan:** Endpoint `POST /api/v1/chatbot/chat` aktif melayani balasan percakapan cerdas.
* **Selasa, 13 Oktober 2026**
  * **Uraian Kegiatan:** Merancang System Prompt AI Helpdesk dengan Alur 3-Tahap: Troubleshooting Mandiri ➔ Pengumpulan Data ➔ Auto-Create Ticket.
  * **Hasil Kegiatan:** AI tidak membuat tiket secara terburu-buru, melainkan memberikan solusi awal terlebih dahulu.
* **Rabu, 14 Oktober 2026**
  * **Uraian Kegiatan:** Mengembangkan endpoint REST API `POST /api/v1/tickets/external-create` (`ApiTicketController.php`).
  * **Hasil Kegiatan:** Chatbot AI dapat menerbitkan tiket otomatis ke database sistem saat data pelapor telah lengkap.
* **Kamis, 15 Oktober 2026**
  * **Uraian Kegiatan:** Menyuntikkan master data aplikasi dan kategori kendala secara dinamis dari database ke konteks AI.
  * **Hasil Kegiatan:** Pilihan aplikasi pada balasan AI selalu sinkron dengan master data aktif di DJKI.
* **Jumat, 16 Oktober 2026**
  * **Uraian Kegiatan:** Melakukan simulasi percakapan end-to-end dari pelaporan kendala jaringan hingga terbit tiket `#TCK-2026-XXXX`.
  * **Hasil Kegiatan:** Integrasi AI Chatbot Helpdesk berhasil membuat tiket otomatis via API secara akurat.
  * **Refleksi Kegiatan:** *Mengintegrasikan LLM dengan REST API membuka potensi otomatisasi helpdesk tingkat lanjut yang sangat menghemat waktu teknisi.*

---

### 🗓️ MINGGU 11 (19 – 23 Oktober 2026)
* **Senin, 19 Oktober 2026**
  * **Uraian Kegiatan:** Memperbaiki pemetaan kategori AI: memastikan masalah wifi/internet/koneksi otomatis dipetakan ke `"Jaringan & Server"`.
  * **Hasil Kegiatan:** Akurasi klasifikasi kategori tiket oleh AI meningkat 100%.
* **Selasa, 20 Oktober 2026**
  * **Uraian Kegiatan:** Menghilangkan simbol markdown bintang (`**`) pada balasan bot dan mengubahnya menjadi format HTML bold bersih (`<b>...</b>`).
  * **Hasil Kegiatan:** Tampilan teks tebal pada balon obrolan web tampil rapi tanpa karakter mentah markdown.
* **Rabu, 21 Oktober 2026**
  * **Uraian Kegiatan:** Menambahkan penegasan bold otomatis pada poin pengumpulan data (Nama, Aplikasi, Gedung, dan Deskripsi).
  * **Hasil Kegiatan:** Poin isian yang diminta oleh AI tampil jelas dan menonjol bagi pengguna.
* **Kamis, 22 Oktober 2026**
  * **Uraian Kegiatan:** Mengonversi garis strip markdown (`---`) menjadi garis pembatas HTML horizontal tipis (`<hr>`).
  * **Hasil Kegiatan:** Pemisah paragraf pada pesan bot tampil estetis mengikuti tema kartu.
* **Jumat, 23 Oktober 2026**
  * **Uraian Kegiatan:** Melakukan pengujian responsivitas tampilan chatbot pada resolusi smartphone dan tablet.
  * **Hasil Kegiatan:** Chatbot AI nyaman digunakan di perangkat layar sentuh (*mobile friendly*).
  * **Refleksi Kegiatan:** *Detail kecil pada antarmuka seperti membersihkan karakter markdown mentah sangat berpengaruh terhadap kenyamanan dan kesan profesional pengguna.*

---

### 🗓️ MINGGU 12 (26 – 30 Oktober 2026)
* **Senin, 26 Oktober 2026**
  * **Uraian Kegiatan:** Menganalisis penyebab kendala timeout koneksi AI (`cURL error 28: Operation timed out`) pada log server.
  * **Hasil Kegiatan:** Ditemukan bahwa model AI awal terlalu berat saat antrean server Google sedang padat.
* **Selasa, 27 Oktober 2026**
  * **Uraian Kegiatan:** Melakukan benchmarking latensi beberapa model Google Gemini API (`gemini-3.5-flash`, `gemini-3.1-flash-lite`, `gemini-flash-latest`).
  * **Hasil Kegiatan:** Teridentifikasi model `gemini-3.5-flash` memiliki waktu respon tercepat (2–4 detik) dengan stabilitas 100%.
* **Rabu, 28 Oktober 2026**
  * **Uraian Kegiatan:** Mengimplementasikan per-model failover loop dengan `try-catch` dan batas `timeout(12)` di `AiChatbotController.php`.
  * **Hasil Kegiatan:** Jika satu model mengalami jeda, sistem otomatis berpindah ke model cadangan dalam hitungan milidetik.
* **Kamis, 29 Oktober 2026**
  * **Uraian Kegiatan:** Menambahkan fallback respons ramah pengguna jika terjadi pemadaman koneksi internet total.
  * **Hasil Kegiatan:** Sistem tidak lagi memunculkan halaman error 500, melainkan arahan alternatif yang santun.
* **Jumat, 30 Oktober 2026**
  * **Uraian Kegiatan:** Menguji ketahanan percakapan beruntun (*concurrency test*) pada endpoint chatbot.
  * **Hasil Kegiatan:** Percakapan AI berjalan lancar, cepat, dan bebas dari kendala timeout.
  * **Refleksi Kegiatan:** *Mekanisme failover dan pemilihan model yang tepat adalah kunci ketahanan sistem cloud agar layanan publik selalu siap melayani.*

---

### 🗓️ MINGGU 13 (2 – 6 November 2026)
* **Senin, 2 November 2026**
  * **Uraian Kegiatan:** Merancang modul analitik kepatuhan SLA (*SLA Compliance*) pada dashboard manajemen.
  * **Hasil Kegiatan:** Rumus penghitungan rasio tiket yang selesai sebelum melewati batas waktu resolusi.
* **Selasa, 3 November 2026**
  * **Uraian Kegiatan:** Mengembangkan visualisasi grafik tren pelaporan kendala menggunakan Chart.js.
  * **Hasil Kegiatan:** Grafik tren kendala mingguan dan diagram lingkaran aplikasi yang paling sering bermasalah.
* **Rabu, 4 November 2026**
  * **Uraian Kegiatan:** Mengembangkan tabel pemantauan produktivitas teknisi PIC (jumlah tiket selesai dan rata-rata rating).
  * **Hasil Kegiatan:** Dashboard kinerja teknisi yang transparan dan akuntabel.
* **Kamis, 5 November 2026**
  * **Uraian Kegiatan:** Mengembangkan filter laporan tiket berdasarkan rentang tanggal, departemen, dan tingkat prioritas.
  * **Hasil Kegiatan:** Kemudahan penyaringan data riwayat tiket untuk evaluasi berkala.
* **Jumat, 6 November 2026**
  * **Uraian Kegiatan:** Melakukan sinkronisasi data analitik dashboard dengan database transaksi nyata.
  * **Hasil Kegiatan:** Data statistik tampil akurat mencerminkan kondisi lapangan.
  * **Refleksi Kegiatan:** *Visualisasi data sangat membantu manajemen dalam mengambil keputusan strategis terkait alokasi teknisi dan perawatan server.*

---

### 🗓️ MINGGU 14 (9 – 13 November 2026)
* **Senin, 9 November 2026**
  * **Uraian Kegiatan:** Merancang fitur ekspor data rekapitulasi tiket ke dalam format spreadsheet Excel dan CSV.
  * **Hasil Kegiatan:** Library penanganan ekspor data terkonfigurasi pada controller laporan.
* **Selasa, 10 November 2026**
  * **Uraian Kegiatan:** Mengembangkan template unduhan file Excel rekap tiket dengan penataan header kolom yang rapi.
  * **Hasil Kegiatan:** File Excel rekapitulasi penanganan kendala siap diunduh oleh administrator.
* **Rabu, 11 November 2026**
  * **Uraian Kegiatan:** Mengembangkan fitur cetak lembar rincian tiket penugasan ke format PDF (*Print Friendly*).
  * **Hasil Kegiatan:** Dokumen surat tugas penanganan fisik kendala dapat dicetak rapi.
* **Kamis, 12 November 2026**
  * **Uraian Kegiatan:** Melakukan optimasi memori pada proses penarikan data dalam jumlah besar (*chunking query*).
  * **Hasil Kegiatan:** Ekspor ribuan data tiket berjalan mulus tanpa kendala memory limit.
* **Jumat, 13 November 2026**
  * **Uraian Kegiatan:** Memeriksa kesesuaian format laporan ekspor dengan standar tata naskah dinas DJKI.
  * **Hasil Kegiatan:** Format laporan disetujui oleh pembimbing lapangan.
  * **Refleksi Kegiatan:** *Kemampuan ekspor data ke Excel sangat penting karena menghubungkan aplikasi digital dengan kebutuhan arsip administratif instansi.*

---

### 🗓️ MINGGU 15 (16 – 20 November 2026)
* **Senin, 16 November 2026**
  * **Uraian Kegiatan:** Menyusun skenario pengujian fungsional sistem menggunakan metode Black Box Testing.
  * **Hasil Kegiatan:** Dokumen matriks uji fungsional 25 skenario fitur helpdesk.
* **Selasa, 17 November 2026**
  * **Uraian Kegiatan:** Melakukan pengujian Black Box pada modul Auth, Master Data, dan Form Pelaporan Publik.
  * **Hasil Kegiatan:** Seluruh validasi input dan penanganan error tervalidasi berjalan baik.
* **Rabu, 18 November 2026**
  * **Uraian Kegiatan:** Melaksanakan User Acceptance Testing (UAT) bersama calon pengguna perwakilan staf DJKI.
  * **Hasil Kegiatan:** Lembar kuesioner UAT dengan penilaian rata-rata sangat baik (4.8 / 5.0).
* **Kamis, 19 November 2026**
  * **Uraian Kegiatan:** Melakukan audit keamanan web: sanitasi input terhadap Cross-Site Scripting (XSS) dan SQL Injection.
  * **Hasil Kegiatan:** Penguatan keamanan pada seluruh input form dan kolom percakapan.
* **Jumat, 20 November 2026**
  * **Uraian Kegiatan:** Memverifikasi seluruh 62 rute Laravel menggunakan `php artisan route:list` dan membersihkan cache aplikasi.
  * **Hasil Kegiatan:** Sistem terkonfirmasi stabil (zero error) dan siap untuk tahap finalisasi.
  * **Refleksi Kegiatan:** *Pengujian langsung ke pengguna membuka sudut pandang nyata mengenai kemudahan penggunaan antarmuka di luar asumsi developer.*

---

### 🗓️ MINGGU 16 (23 – 27 November 2026)
* **Senin, 23 November 2026**
  * **Uraian Kegiatan:** Menyusun dokumentasi koleksi Postman API (`Ticketing_API_Collection.json`) untuk integrasi sistem.
  * **Hasil Kegiatan:** File JSON koleksi API lengkap dengan variabel environment dan contoh request.
* **Selasa, 24 November 2026**
  * **Uraian Kegiatan:** Menyusun Buku Panduan Pengoperasian Sistem untuk Administrator (*Manual Book Admin*).
  * **Hasil Kegiatan:** Panduan setup server, migrasi database, dan tata kelola akun pengguna.
* **Rabu, 25 November 2026**
  * **Uraian Kegiatan:** Menyusun Buku Panduan Pengoperasian untuk Teknisi PIC dan Pelapor Publik.
  * **Hasil Kegiatan:** Petunjuk praktis penanganan tiket, klaim order, dan konsultasi chatbot.
* **Kamis, 26 November 2026**
  * **Uraian Kegiatan:** Merapikan file konfigurasi `.gitignore` untuk mengecualikan folder `vendor` dan file `.env` dari repository.
  * **Hasil Kegiatan:** Repository Git tertata bersih, aman, dan siap diserahkan.
* **Jumat, 27 November 2026**
  * **Uraian Kegiatan:** Melakukan review kelengkapan berkas dokumentasi teknis bersama pembimbing lapangan.
  * **Hasil Kegiatan:** Berkas dokumentasi disetujui oleh pembimbing lapangan.
  * **Refleksi Kegiatan:** *Dokumentasi yang terstruktur dan lengkap adalah bukti integritas pengembang profesional agar sistem dapat dirawat berkelanjutan.*

---

### 🗓️ MINGGU 17 (30 November – 4 Desember 2026)
* **Senin, 30 November 2026**
  * **Uraian Kegiatan:** Menyusun Bab I (Pendahuluan) Laporan Akhir Magang MBKM: latar belakang DJKI, rumusan masalah, dan tujuan sistem.
  * **Hasil Kegiatan:** Naskah Bab I Laporan Akhir Magang.
* **Selasa, 1 Desember 2026**
  * **Uraian Kegiatan:** Menyusun Bab II (Landasan Teori): konsep ITSM, SLA, Laravel 10, Tailwind CSS, Alpine.js, dan LLM Gemini.
  * **Hasil Kegiatan:** Naskah Bab II lengkap dengan referensi akademis.
* **Rabu, 2 Desember 2026**
  * **Uraian Kegiatan:** Menyusun Bab III (Analisis dan Perancangan Sistem): diagram arsitektur, ERD, dan use case helpdesk.
  * **Hasil Kegiatan:** Naskah Bab III dengan lampiran diagram rekayasa perangkat lunak.
* **Kamis, 3 Desember 2026**
  * **Uraian Kegiatan:** Menyusun Bab IV (Implementasi dan Pengujian): penjabaran hasil implementasi dan tabel evaluasi UAT.
  * **Hasil Kegiatan:** Naskah Bab IV dengan tangkapan layar fitur sistem.
* **Jumat, 4 Desember 2026**
  * **Uraian Kegiatan:** Menyusun Bab V (Kesimpulan dan Saran) serta melakukan asistensi draft laporan ke dosen pembimbing.
  * **Hasil Kegiatan:** Draft lengkap Laporan Akhir Magang MBKM siap review.
  * **Refleksi Kegiatan:** *Menulis laporan komprehensif mengasah kemampuan menuangkan hasil rekayasa teknis ke dalam bahasa ilmiah yang terstruktur.*

---

### 🗓️ MINGGU 18 (7 – 11 Desember 2026)
* **Senin, 7 Desember 2026**
  * **Uraian Kegiatan:** Menyiapkan slide presentasi (PowerPoint) untuk sidang evaluasi dan demonstrasi aplikasi ticketing.
  * **Hasil Kegiatan:** Slide presentasi interaktif mencakup latar belakang, arsitektur, demo, dan kesimpulan.
* **Selasa, 8 Desember 2026**
  * **Uraian Kegiatan:** Melakukan gladi resik demonstrasi aplikasi (skenario pelaporan publik, chatbot AI, dan klaim tugas PIC).
  * **Hasil Kegiatan:** Skenario live demo teruji lancar tanpa kendala teknis.
* **Rabu, 9 Desember 2026**
  * **Uraian Kegiatan:** Melaksanakan Presentasi dan Demonstrasi Sistem di hadapan pembimbing lapangan dan tim IT DJKI.
  * **Hasil Kegiatan:** Presentasi sukses; aplikasi mendapatkan apresiasi tinggi atas fitur chatbot AI dan auto-dispatching-nya.
* **Kamis, 10 Desember 2026**
  * **Uraian Kegiatan:** Melakukan serah terima (*handover*) source code, database seeder, dan akun sistem kepada pimpinan tim IT DJKI.
  * **Hasil Kegiatan:** Penandatanganan Berita Acara Serah Terima Aplikasi Ticketing.
* **Jumat, 11 Desember 2026**
  * **Uraian Kegiatan:** Penyelesaian berkas administrasi penutupan magang MBKM, pengesahan nilai pembimbing, dan pelepasan resmi peserta magang.
  * **Hasil Kegiatan:** Program Magang MBKM di DJKI selesai 100% dengan sukses dan memuaskan.
  * **Refleksi Kegiatan:** *Program magang 18 minggu ini memberikan pengalaman industri yang sangat berharga dalam membangun aplikasi nyata yang memberi dampak positif bagi organisasi.*

---

```text
JAKARTA, 11 DESEMBER 2026

      Pembimbing Lapangan                                     Dosen Pembimbing
(Kementerian Hukum DJKI)                                   (UPN "Veteran" Jakarta)




Urim Carry Wilson Sitio, S. Kom., MMSI                  ( .................................... )
```

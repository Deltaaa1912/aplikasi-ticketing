# LAPORAN AKHIR KAMPUS BERDAMPAK (SESUAI LAMPIRAN II FORMAT TERBARU)

---

## HALAMAN SAMPUL

<div align="center">

### LAPORAN AKHIR KAMPUS BERDAMPAK

<br>

### JALUR PROGRAM: MAGANG  
### KATEGORI KEGIATAN: *PROJECT OFFLINE*

<br>

**RANCANG BANGUN APLIKASI TICKETING HELPDESK IT BERBASIS WEB DENGAN INTEGRASI CHATBOT AI GOOGLE GEMINI DAN AUTO-DISPATCHING PIC PADA DIREKTORAT TEKNOLOGI INFORMASI DIREKTORAT JENDERAL KEKAYAAN INTELEKTUAL (DJKI) KEMENTERIAN HUKUM RI**

<br>
<br>

*(Tempelkan Logo Universitas Pembangunan Nasional "Veteran" Jakarta di Sini)*

<br>
<br>

**MUHAMMAD FAHMI HAMZAH**  
**2410511021**

<br>
<br>
<br>

**PROGRAM STUDI S1 INFORMATIKA**  
**FAKULTAS ILMU KOMPUTER**  
**UNIVERSITAS PEMBANGUNAN NASIONAL “VETERAN” JAKARTA**  
**2026**

</div>

---

## BAGIAN AWAL

### A. HALAMAN PENGESAHAN

<div align="center">

### HALAMAN PENGESAHAN  
### LAPORAN AKHIR KAMPUS BERDAMPAK

</div>

<br>

* **Judul Kegiatan / Proyek:** Rancang Bangun Aplikasi Ticketing Helpdesk IT Berbasis Web dengan Integrasi Chatbot AI Google Gemini dan Auto-Dispatching PIC pada Direktorat Teknologi Informasi Direktorat Jenderal Kekayaan Intelektual (DJKI) Kementerian Hukum RI
* **Jalur Program:** Magang
* **Kategori Kegiatan:** *Project Offline*
* **Nama Mahasiswa:** Muhammad Fahmi Hamzah
* **NIM:** 2410511021
* **Program Studi / Fakultas:** S1 Informatika / Fakultas Ilmu Komputer
* **Mitra / Institusi:** Kementerian Hukum RI – Direktorat Jenderal Kekayaan Intelektual (DJKI)

<br>

Jakarta, 11 Desember 2026

| Menyetujui,<br>**Dosen Pembimbing** | Menyetujui,<br>**Pembimbing Lapangan / Mentor** |
| :---: | :---: |
| <br><br><br><br> | <br><br><br><br> |
| **( .................................................. )** | **Urim Carry Wilson Sitio, S.Kom., MMSI** |
| NIP/NIDN. ........................................ | NIP. .................................................. |

<br>

<div align="center">

Mengetahui,  
**Koordinator Program Studi S1 Informatika**  
Fakultas Ilmu Komputer UPN “Veteran” Jakarta

<br><br><br><br>

**( .................................................. )**  
NIP/NIDN. ........................................

</div>

---

### B. IDENTITAS KEGIATAN

| Komponen | Keterangan |
| :--- | :--- |
| **Nama Kegiatan** | Rancang Bangun Aplikasi Ticketing Helpdesk IT Berbasis Web dengan Integrasi Chatbot AI Google Gemini dan Auto-Dispatching PIC pada Direktorat Teknologi Informasi DJKI |
| **Jalur Program** | Magang |
| **Kategori Kegiatan** | *Project Offline* |
| **Bentuk Kegiatan** | Pengembangan Sistem Informasi & Rekayasa Perangkat Lunak (*Full-Stack Web & AI Development*) untuk Layanan Helpdesk IT Internal dan Aplikasi Publik DJKI |
| **Mitra/Institusi/Unit** | Kementerian Hukum Republik Indonesia – Direktorat Jenderal Kekayaan Intelektual (DJKI), Direktorat Teknologi Informasi |
| **Lokasi/Platform** | Gedung DJKI Kementerian Hukum RI, Jl. H.R. Rasuna Said Kav. 8–9, Kuningan Timur, Setiabudi, Jakarta Selatan 12940 *(Luring / Work From Office)* |
| **Periode Pelaksanaan** | 10 Agustus 2026 – 11 Desember 2026 |
| **Durasi Kegiatan** | 18 Minggu (90 Hari Kerja Efektif / 1 Semester) |
| **Beban Kegiatan** | Setara 20 SKS (± 720 – 900 Jam Kegiatan) |
| **Dosen Pembimbing** | *(Isi Nama Lengkap & Gelar Dosen Pembimbing)* |
| **Pembimbing Lapangan/Mentor** | Urim Carry Wilson Sitio, S.Kom., MMSI |

---

## BAGIAN ISI

## BAB I PENDAHULUAN

### A. Latar Belakang

Transformasi digital di lingkungan instansi pemerintah menuntut keandalan sistem informasi serta kecepatan penanganan gangguan teknis (*incident management*) agar pelayanan publik dapat berjalan tanpa hambatan. Perguruan tinggi melalui kebijakan **Kampus Berdampak** menyelenggarakan jalur program Magang Berbasis Proyek (*Project Offline*) guna memberikan pengalaman nyata bagi mahasiswa untuk terjun langsung memecahkan permasalahan riil di instansi mitra. Melalui program ini, mahasiswa Program Studi S1 Informatika Fakultas Ilmu Komputer Universitas Pembangunan Nasional “Veteran” Jakarta didorong untuk mentransformasikan pengetahuan teoretis di bidang rekayasa perangkat lunak, basis data, dan kecerdasan buatan menjadi produk inovasi teknologi yang berdampak langsung bagi institusi.

Direktorat Jenderal Kekayaan Intelektual (DJKI) Kementerian Hukum Republik Indonesia merupakan instansi pemerintah yang menyelenggarakan layanan pelindungan kekayaan intelektual berskala nasional. Di dalam struktur organisasinya, **Direktorat Teknologi Informasi** memegang peranan krusial dalam mengelola infrastruktur jaringan gedung serta mengoperasikan berbagai aplikasi layanan utama dan sistem internal, antara lain *e-HakCipta*, *e-Paten*, *e-Merek*, *Portal DJKI*, *SIMPEG* (Kepegawaian), *e-Office* (Persuratan), dan *Sistem Keuangan*. Mengingat tingginya intensitas penggunaan aplikasi tersebut oleh ratusan pegawai di enam direktorat teknis DJKI, setiap kendala teknis—mulai dari gangguan akses login, *bug* fitur aplikasi, hingga kendala jaringan—membutuhkan penanganan yang cepat, terukur, dan terkoordinasi.

Berdasarkan hasil observasi awal pada Direktorat Teknologi Informasi DJKI, proses penyampaian keluhan dan kendala teknis dari pegawai kepada tim teknisi (*Person In Charge* / PIC) sebelumnya masih menghadapi beberapa keterbatasan operasional. Pelaporan yang dilakukan secara konvensional atau melalui pesan instan tidak terstruktur menyulitkan pemantauan batas waktu penyelesaian layanan (*Service Level Agreement* / SLA), menyulitkan pembagian tugas teknisi yang sedang aktif berdinas, serta menyulitkan pelacakan riwayat perbaikan. Di samping itu, banyak kendala teknis tingkat dasar (*Tier-1 Support*), seperti permasalahan *cache* peramban atau kesalahan koneksi lokal, yang seharusnya dapat diselesaikan secara mandiri oleh pelapor apabila tersedia asisten panduan otomatis sebelum tiket diteruskan ke teknisi.

Menjawab permasalahan tersebut, penulis melaksanakan kegiatan Magang Kampus Berdampak dengan kategori *Project Offline* berupa rancang bangun **Aplikasi Ticketing Helpdesk IT Berbasis Web dengan Integrasi Chatbot AI Google Gemini dan Auto-Dispatching PIC**. Sistem ini dirancang menggunakan kerangka kerja Laravel 10, Tailwind CSS, Alpine.js, dan basis data MySQL berbasis UUID, serta menghadirkan tiga terobosan utama: (1) *Portal Pelaporan Publik Tanpa Login* (*Zero-Friction Reporting*) yang memudahkan pegawai melapor dan memantau tiket secara *real-time*, (2) mekanisme *Hybrid Auto-Dispatching & Broadcast Pool* ala aplikasi transportasi daring yang mendistribusikan tiket baru kepada teknisi PIC yang sedang berstatus *Online*, serta (3) asisten cerdas **Chatbot AI Helpdesk 3-Tahap** berbasis **Google Gemini API** yang memandu *troubleshooting* mandiri dan mengotomatisasi pembuatan tiket melalui *RESTful API* internal.

### B. Tujuan Kegiatan

Tujuan dari pelaksanaan kegiatan Magang Kampus Berdampak (*Project Offline*) di Direktorat Teknologi Informasi DJKI Kementerian Hukum RI ini adalah:

1. Menganalisis alur proses bisnis penanganan keluhan teknis (*IT Service Management*) serta merumuskan matriks kepatuhan *Service Level Agreement* (SLA) berdasarkan tingkat prioritas insiden (*Low, Medium, High, Urgent*) di lingkungan DJKI.
2. Merancang dan membangun **Aplikasi Ticketing Helpdesk IT Berbasis Web** yang memungkinkan pelaporan kendala tanpa hambatan login (*Zero-Friction Reporting*), pelacakan progres tiket (`TCK-YYYY-XXXX`), diskusi dua arah (*Live Chat*), serta evaluasi kepuasan layanan (*rating* bintang 1–5).
3. Mengimplementasikan algoritma pendistribusian tugas teknisi secara otomatis (*Auto-Dispatching & Broadcast Pool*) berdasarkan pemetaan keahlian aplikasi dan status kehadiran (*Online/Offline Presence*) teknisi PIC, disertai fitur verifikasi penyelesaian berjenjang oleh *Role Supervisi*.
4. Mengintegrasikan **Chatbot AI Helpdesk** menggunakan **Google Gemini API** dengan *System Prompt* Alur 3-Tahap (*Troubleshooting Mandiri ➔ Pengumpulan Data ➔ Auto-Create Ticket via REST API*) serta mekanisme *per-model fast failover* untuk menjamin kecepatan dan ketahanan layanan.
5. Menghasilkan paket sistem siap pakai yang dilengkapi modul *Knowledge Management*, *Dashboard Analitik SLA*, dokumentasi koleksi API (*Postman*), serta konfigurasi kontainerisasi *Docker* untuk mendukung operasional Direktorat Teknologi Informasi DJKI.

### C. Keterkaitan dengan CPL / CPMK

Pelaksanaan proyek pengembangan Aplikasi Ticketing Helpdesk IT Berbasis AI ini memiliki keterkaitan langsung dengan **Capaian Pembelajaran Lulusan (CPL)** dan **Capaian Pembelajaran Mata Kuliah (CPMK)** pada kurikulum Program Studi S1 Informatika Fakultas Ilmu Komputer UPN “Veteran” Jakarta, sebagaimana dijabarkan pada tabel berikut:

| Kode CPL / Bidang | Deskripsi Capaian Pembelajaran Lulusan (CPL) & CPMK Terkait | Bentuk Implementasi Nyata pada Proyek Magang di DJKI |
| :--- | :--- | :--- |
| **CPL-Sikap & Bela Negara** | Menunjukkan sikap bertanggung jawab, disiplin, beretika profesi, serta menginternalisasi nilai-nilai Bela Negara dalam pekerjaan di bidang informatika. | Mematuhi jam kerja dan tata tertib ASN di Kementerian Hukum RI, menjaga kerahasiaan data dan kredensial sistem DJKI, serta membangun sistem yang memperlancar pelayanan publik. |
| **CPL-Pengetahuan (Analisis & Desain Sistem)** | Menguasai konsep teoretis analisis kebutuhan perangkat lunak, pemodelan proses bisnis, dan perancangan arsitektur sistem informasi. | Menganalisis alur *Incident Management* & SLA DJKI, menyusun *Use Case Diagram*, *Activity Diagram*, serta merancang arsitektur MVC dan REST API. |
| **CPMK Basis Data & Manajemen Data** | Mampu merancang, mengimplementasikan, dan mengoptimasi basis data relasional yang aman dan terukur. | Merancang ERD 14 tabel berelasi dengan *Primary Key* berbasis **UUID v4** (`HasUuids`), membuat 14 file *Laravel Migration*, `TicketingSeeder.php` data DJKI, dan optimasi *Eager Loading*. |
| **CPMK Pemrograman Web Lanjut** | Mampu membangun aplikasi web *full-stack* yang interaktif, responsif, dan menerapkan arsitektur layanan web (*Web Services / REST API*). | Membangun backend dengan **Laravel 10**, antarmuka reaktif tanpa *reload* dengan **Alpine.js v3** & **Tailwind CSS**, serta membangun endpoint REST API internal (`/api/v1/...`). |
| **CPMK Kecerdasan Buatan (*Artificial Intelligence*)** | Mampu menerapkan model kecerdasan buatan dan pemrosesan bahasa alami (*NLP / LLM*) untuk menyelesaikan permasalahan otomatisasi sistem. | Mengintegrasikan **Google Gemini API (`v1beta`)**, merancang *System Prompt* Alur 3-Tahap, *JSON Action Trigger* (`AUTO_CREATE_TICKET`), dan *failover* model (`gemini-3.5-flash`). |
| **CPMK Keamanan Sistem & DevOps** | Mampu menerapkan mekanisme autentikasi, otorisasi berbasis peran (*RBAC*), validasi keamanan input, serta kontainerisasi aplikasi. | Menerapkan *Multi-Role Guard* (`admin`, `supervisi`, `pic`, `user`), proteksi CSRF, sanitasi XSS, *concurrency lock* saat klaim tiket, serta konfigurasi `Dockerfile` & `docker-compose.yml`. |

---

## BAB II PELAKSANAAN KEGIATAN

### A. Bentuk dan Tahapan Kegiatan

Kegiatan Kampus Berdampak ini dilaksanakan dalam bentuk **Magang Berbasis Proyek (*Project Offline*)** secara luring (*Work From Office*) di Direktorat Teknologi Informasi, Direktorat Jenderal Kekayaan Intelektual (DJKI) Kementerian Hukum RI selama **18 minggu (10 Agustus 2026 – 11 Desember 2026)** dengan jam kerja Senin s.d. Jumat pukul 08.00 – 16.00 WIB.

Metode pelaksanaan proyek mengadopsi siklus pengembangan perangkat lunak **Agile Scrum / Iterative Development** yang dibagi ke dalam 6 fase utama sebagai berikut:

```mermaid
flowchart LR
    P1["Fase 1 (Minggu 1-3)<br/>Analisis SLA, ERD UUID,<br/>& Setup Laravel 10"] --> P2["Fase 2 (Minggu 4-6)<br/>Migrasi DB, Seeder DJKI,<br/>Web Admin & Portal Publik"]
    P2 --> P3["Fase 3 (Minggu 7-9)<br/>Cek Status, Live Chat,<br/>Knowledge Base & Auto-Dispatch"]
    P3 --> P4["Fase 4 (Minggu 10-12)<br/>Integrasi Gemini AI 3-Tahap,<br/>REST API & Optimasi Failover"]
    P4 --> P5["Fase 5 (Minggu 13-15)<br/>Dashboard Analitik SLA,<br/>Verifikasi Supervisi & Uji UAT"]
    P5 --> P6["Fase 6 (Minggu 16-18)<br/>Dokumentasi API, Docker,<br/>Paparan & Serah Terima"]
```

Adapun rincian tahapan pelaksanaan kegiatan dari Minggu ke-1 hingga Minggu ke-18 adalah sebagai berikut:

1. **Tahap 1: Orientasi, Analisis Proses Bisnis SLA, dan Perancangan Basis Data (Minggu 1 – 3 | 10 – 28 Agustus 2026)**
   * Melakukan orientasi lingkungan kerja di Direktorat Teknologi Informasi DJKI bersama Pembimbing Lapangan.
   * Mempelajari tata kelola *Service Level Agreement* (SLA) berdasarkan matriks prioritas (*Urgent*: 60 menit, *High*: 240 menit, *Medium*: 480 menit, *Low*: 1440 menit) dan siklus hidup tiket (*Open ➔ Pending/In Progress ➔ Resolved ➔ Closed/Reopen*).
   * Merancang *Entity Relationship Diagram* (ERD) yang mencakup 14 tabel relasional berbasis UUID serta menyiapkan lingkungan pengembangan lokal (PHP 8.2, Composer, MySQL, Git, Laravel 10, Tailwind CSS, dan Alpine.js).
2. **Tahap 2: Implementasi Basis Data, Modul Web Admin, dan Portal Publik Tanpa Login (Minggu 4 – 6 | 31 Agustus – 18 September 2026)**
   * Menerjemahkan ERD menjadi 14 file migrasi Laravel dengan *trait* `HasUuids` dan menyusun `TicketingSeeder.php` yang memuat data 6 Direktorat DJKI, 8 aplikasi utama DJKI, kategori kendala, serta akun pengguna berdomain `@dgip.go.id`.
   * Membangun sistem autentikasi *Multi-Role* (`AuthController.php`) dan modul CRUD *Master Data* (`MasterDataController.php`).
   * Membangun **Portal Pelaporan Publik Tanpa Login** (`resources/views/public/ticket-create.blade.php` & `PublicTicketController.php`) lengkap dengan fitur unggah bukti gambar dan *generator* nomor tiket otomatis `TCK-YYYY-XXXX`.
3. **Tahap 3: Pengembangan Pelacakan Tiket, Live Chat, Knowledge Management, dan Auto-Dispatching PIC (Minggu 7 – 9 | 21 September – 9 Oktober 2026)**
   * Mengembangkan fitur **Cek Status Tiket**, **Riwayat Tiket Pelapor**, **Live Chat** diskusi dua arah antara Pelapor dan PIC (`TicketMessageController.php`), serta fitur penilaian **Rating Bintang 1–5 & Ulasan** setelah tiket diselesaikan.
   * Mengembangkan modul **Knowledge Management** (`KnowledgeController.php`) dengan alur kurasi/persetujuan artikel oleh Admin dan penghitung manfaat artikel (*helpful counter*).
   * Mengembangkan mekanisme **Auto-Dispatching PIC ala Gojek** berbasis status kehadiran (`is_online`), halaman **Broadcast Pool** (`tickets/broadcast-pool`), serta fitur **Accept Task / Claim Task** dengan penguncian basis data.
4. **Tahap 4: Integrasi Chatbot AI Google Gemini, REST API, dan Optimasi Failover (Minggu 10 – 12 | 12 – 30 Oktober 2026)**
   * Mengintegrasikan asisten virtual dengan **Google Gemini API (`v1beta`)** pada `AiChatbotController.php` dengan aturan *System Prompt* **Alur 3-Tahap** dan injeksi *Master Data* aplikasi/kategori secara dinamis.
   * Membangun endpoint **REST API** `POST /api/v1/tickets/external-create` (`ApiTicketController.php`) agar Chatbot AI dapat menerbitkan tiket secara otomatis saat data pelapor telah lengkap.
   * Membersihkan karakter *markdown* mentah (`**` dan `---`) menjadi format HTML (`<b>` dan `<hr>`), melakukan *benchmarking* latensi model AI, serta menerapkan *per-model failover loop* (`gemini-3.5-flash` ➔ `gemini-3.1-flash-lite` ➔ `gemini-flash-latest` ➔ `gemini-3.8-flash`) dengan batas `timeout(12)`.
5. **Tahap 5: Pengembangan Dashboard Analitik SLA, Role Supervisi, dan Pengujian Sistem (Minggu 13 – 15 | 2 – 20 November 2026)**
   * Mengembangkan **Dashboard Analitik Admin** (`DashboardController.php`) yang menampilkan metrik kepatuhan SLA per prioritas, grafik batang distribusi tiket per kategori, pantauan beban kerja PIC, serta monitoring petugas yang sedang *Online*.
   * Mengembangkan fitur verifikasi kualitas penyelesaian tiket oleh **Role Supervisi** (hak akses khusus untuk mengeksekusi status `Closed` atau `Reopen` pada tiket yang telah ditandai `Resolved` oleh PIC) serta tampilan cetak rincian tiket (*Print PDF*).
   * Melaksanakan pengujian fungsional *Black Box Testing* (25 skenario uji), *User Acceptance Testing* (UAT), dan audit keamanan *Role-Based Access Control* (RBAC).
6. **Tahap 6: Dokumentasi Sistem, Kontainerisasi Docker, Paparan Akhir, dan Serah Terima (Minggu 16 – 18 | 23 November – 11 Desember 2026)**
   * Menyusun koleksi pengujian Postman API (`Ticketing_API_Collection.json`), dokumentasi teknis sistem (`DOKUMENTASI_SISTEM.md`), serta mengintegrasikan konfigurasi *deployment* `Dockerfile`, `docker-compose.yml`, `nginx.conf`, dan `entrypoint.sh` pada repositori Git tim.
   * Menyusun Laporan Akhir Kampus Berdampak serta melaksanakan presentasi dan demonstrasi langsung (*live demo*) di hadapan Pembimbing Lapangan dan jajaran tim IT DJKI.

### B. Peran dan Tanggung Jawab

Selama melaksanakan kegiatan magang proyek di Direktorat Teknologi Informasi DJKI, penulis mengemban peran sebagai **Full-Stack Web & AI Developer** dengan tanggung jawab utama sebagai berikut:

1. **Perancangan Basis Data & Backend Engineering:**
   * Bertanggung jawab merancang dan mengelola skema 14 tabel basis data MySQL berbasis UUID serta membangun seluruh logika bisnis pada 10 *Controller* utama Laravel (`PublicTicketController`, `TicketController`, `AiChatbotController`, `ApiTicketController`, `DashboardController`, `MasterDataController`, `KnowledgeController`, `TicketMessageController`, `ProfileController`, dan `AuthController`).
   * Mengimplementasikan logika perhitungan sisa waktu SLA, aturan *Auto-Dispatching* teknisi PIC, serta pembatasan hak akses (*Authorization Guard*) antar-peran (`admin`, `supervisi`, `pic`, `user`).
2. **Pengembangan Antarmuka Pengguna (*Frontend UI/UX Engineering*):**
   * Bertanggung jawab membangun antarmuka pengguna yang modern, bersih, dan responsif menggunakan Tailwind CSS dan Alpine.js v3, baik pada halaman Portal Publik (`/`) maupun halaman internal Dashboard Admin, Dashboard PIC, Workspace Tiket, Knowledge Management, dan Master Data.
3. **Integrasi Kecerdasan Buatan (*AI Prompt & API Engineering*):**
   * Bertanggung jawab penuh atas integrasi layanan *cloud* **Google Gemini API** ke dalam modul Chatbot Helpdesk, termasuk penyusunan *System Prompt* 3-Tahap, pembuatan parser JSON otomatis ke REST API pembuatan tiket, pembersihan format teks HTML, serta optimasi *failover* dan *timeout* koneksi API.
4. **Kolaborasi Repositori, Pengujian, dan Dokumentasi Teknis:**
   * Bertanggung jawab melakukan sinkronisasi kode sumber pada repositori GitHub tim (cabang `mainfahmi`), menguji seluruh fitur menggunakan *Black Box Testing* dan Postman, serta menyusun dokumentasi teknis dan laporan kegiatan harian secara tertib.

### C. Pembimbingan dan Monitoring

Proses pembimbingan dan pemantauan (*monitoring*) selama kegiatan magang berlangsung secara terstruktur melalui sinergi antara Pembimbing Lapangan (*Mentor*) di instansi mitra dan Dosen Pembimbing di kampus:

1. **Pembimbingan dan Monitoring oleh Pembimbing Lapangan (Mentor DJKI):**
   * Pembimbingan teknis di lapangan dilakukan secara langsung oleh Bapak **Urim Carry Wilson Sitio, S.Kom., MMSI** di Direktorat Teknologi Informasi DJKI.
   * **Monitoring Harian & Mingguan:** Setiap awal minggu dilakukan pengarahan target pengembangan modul (*sprint planning*), dan setiap akhir minggu (hari Jumat) dilakukan *code review*, demonstrasi progres fitur, serta evaluasi kesesuaian alur aplikasi dengan kebutuhan operasional helpdesk DJKI.
   * **Evaluasi Rapat Paparan & Integrasi Tim:** Mentor memantau proses penggabungan kode (*Git Merge*), penyelarasan data seeder aplikasi resmi DJKI (`TicketingSeeder.php`), serta menguji langsung skenario pembuatan tiket otomatis melalui Chatbot AI dan klaim tugas oleh PIC.
2. **Pembimbingan dan Monitoring oleh Dosen Pembimbing Kampus:**
   * Pemantauan akademik dilakukan melalui pengisian **Logbook Kegiatan Harian** beserta tautan bukti dokumentasi (*Google Drive*) yang direkap setiap minggu, disertai refleksi pembelajaran setiap hari Jumat.
   * Dosen Pembimbing memberikan arahan terkait kesesuaian pelaksanaan proyek dengan Capaian Pembelajaran Lulusan (CPL/CPMK) serta membimbing sistematika penyusunan Laporan Akhir Kampus Berdampak.

### D. Kendala dan Penyelesaian

Dalam pelaksanaan proyek pembangunan Aplikasi Ticketing Helpdesk IT di DJKI, penulis menghadapi beberapa kendala teknis yang berhasil diselesaikan secara tuntas. Rincian kendala dan langkah penyelesaiannya disajikan pada tabel berikut:

| No | Kendala yang Dihadapi | Penyebab Teknis (*Root Cause*) | Langkah Penyelesaian yang Dilakukan |
| :---: | :--- | :--- | :--- |
| **1** | **Chatbot AI menerbitkan tiket secara prematur sebelum *troubleshooting* selesai & memicu *Error 500*** | 1. Logika *fallback* heuristik awal pada `parseAiReply()` terlalu sensitif terhadap kata kunci umum.<br>2. Kueri `TroubleCategory` di [`ApiTicketController.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Http/Controllers/ApiTicketController.php) memanggil kolom `status_aktif` yang tidak ada pada tabel `trouble_categories`. | 1. Merombak *System Prompt* di [`AiChatbotController.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Http/Controllers/AiChatbotController.php#L50-L74) menjadi aturan ketat **Alur 3-Tahap** dan menghapus *fallback* prematur.<br>2. Menghapus filter kolom `status_aktif` pada `TroubleCategory` serta menyuntikkan daftar aplikasi dan kategori resmi dari database langsung ke prompt AI. |
| **2** | **Koneksi ke Google Gemini API terkadang mengalami *Timeout* (`cURL error 28: Operation timed out after 30005 ms`)** | Model urutan pertama sebelumnya (`gemini-3.8-flash`) mengalami antrean tinggi di server Google hingga lebih dari 30 detik, dan belum terdapat blok `try-catch` di dalam perulangan model cadangan. | 1. Melakukan uji *benchmark* latensi antar-model Gemini API.<br>2. Mengubah urutan prioritas ke model tercepat `['gemini-3.5-flash', 'gemini-3.1-flash-lite', 'gemini-flash-latest', 'gemini-3.8-flash']` (waktu respons **2–4 detik**).<br>3. Menambahkan blok `try-catch (\Throwable $e)` dan batas `->timeout(12)` per model di [`AiChatbotController.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Http/Controllers/AiChatbotController.php#L121-L162) agar otomatis beralih ke model cadangan tanpa memutus sesi chat. |
| **3** | **Munculnya simbol bintang mentah (`**kata**`) dan garis (`---`) pada balon obrolan Chatbot** | Output bawaan LLM menggunakan sintaks *Markdown*, sedangkan komponen *chat bubble* di halaman web merender elemen HTML. | Menginstruksikan penggunaan tag HTML `<b>...</b>` pada *System Prompt* untuk judul poin pengumpulan data, serta menambahkan konversi *regex* otomatis di backend dan frontend (`formatChatMessage()`) untuk mengubah `**teks**` menjadi `<strong>teks</strong>` dan `---` menjadi `<hr>`. |
| **4** | **Konflik *Unrelated Histories* saat kolaborasi *Git Pull* dengan repositori tim & pembaruan Seeder DJKI** | Repositori lokal dan repositori tim (`diasmarzal/ticketing`) memiliki riwayat komit awal yang terpisah. | Melakukan penggabungan selektif (`git merge FETCH_HEAD --allow-unrelated-histories`) untuk mengambil konfigurasi Docker (`Dockerfile`, `docker-compose.yml`) dan `TicketingSeeder.php` versi DJKI sambil mempertahankan fitur Chatbot AI lokal, lalu menjalankan `php artisan migrate:fresh --seed` dan *push* ke cabang `mainfahmi`. |
| **5** | **Kendala lingkungan Windows: Ekstensi OpenSSL gagal terbaca saat `composer install` & `php artisan serve` gagal membuka port** | 1. File konfigurasi PHP bernama ganda (`php.ini.ini`).<br>2. PowerShell mengirimkan variabel `SystemRoot` dalam huruf campuran (*mixed-case*) yang tidak diteruskan oleh `ServeCommand` Laravel 10. | 1. Mengonfigurasi `C:\xampp\php\php.ini` bersih dengan `variables_order = "EGPCS"` serta mengaktifkan ekstensi `openssl`, `curl`, `mbstring`, `pdo_mysql`, dan `zip`.<br>2. Menambahkan `'SystemRoot'`, `'Path'`, `'TEMP'`, dan `'TMP'` ke `ServeCommand::$passthroughVariables` pada [`AppServiceProvider.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Providers/AppServiceProvider.php#L24-L32). |

---

## BAB III HASIL DAN CAPAIAN KEGIATAN

### A. Capaian Pembelajaran

Melalui pelaksanaan kegiatan Magang Kampus Berdampak (*Project Offline*) selama satu semester di Direktorat Teknologi Informasi DJKI Kementerian Hukum RI, penulis memperoleh dan mengembangkan capaian pembelajaran yang komprehensif meliputi:

1. **Penguasaan Pengetahuan (*Knowledge*):**
   * Memahami secara mendalam tata kelola layanan teknologi informasi (*IT Service Management*) di lingkungan instansi pemerintah, termasuk manajemen siklus hidup insiden, eskalasi berjenjang, dan perhitungan *Service Level Agreement* (SLA).
   * Memahami arsitektur integrasi *Large Language Model* (LLM) ke dalam sistem informasi transaksional menggunakan pola *Context Injection*, *Structured Prompting*, dan *API Action Trigger*.
2. **Keterampilan Teknis (*Hard Skills*):**
   * Mampu merancang dan mengelola basis data relasional berskala *enterprise* (14 tabel berelasi dengan UUID v4) menggunakan Laravel Eloquent ORM dan MySQL.
   * Mampu membangun aplikasi web *full-stack* reaktif menggunakan **Laravel 10**, **Tailwind CSS**, dan **Alpine.js v3** tanpa ketergantungan pada *page reload* yang berat.
   * Mampu membangun dan mengamankan komunikasi **RESTful API** internal serta mengimplementasikan mekanisme *fault-tolerant failover* pada panggilan API pihak ketiga (Google Gemini API).
   * Mampu mengelola kontrol versi kolaboratif dengan **Git/GitHub** dan memahami penyiapan kontainer produksi menggunakan **Docker & Nginx**.
3. **Sikap dan Kompetensi Nonteknis (*Soft Skills*):**
   * Mengembangkan kemampuan komunikasi profesional saat berdiskusi dengan Pembimbing Lapangan, staf pranata komputer, dan rekan tim pengembang.
   * Mengasah ketangguhan analitis (*analytical problem-solving*) dalam menelusuri *bug* dari log server dan menemukan solusi teknis yang presisi di bawah target waktu kerja.

---

### B. *Output*

Seluruh rencana luaran (*output*) kegiatan yang ditetapkan pada awal pelaksanaan magang telah berhasil direalisasikan **100%** sesuai dengan spesifikasi kebutuhan Direktorat Teknologi Informasi DJKI. Rincian kesesuaian antara *output* yang direncanakan dan *output* yang dihasilkan disajikan pada tabel berikut:

| No. | Output yang Direncanakan | Output yang Dihasilkan | Status / Keterangan |
| :---: | :--- | :--- | :--- |
| **1.** | Skema Basis Data Relasional Sistem Ticketing & Master Data DJKI | **14 Tabel Database MySQL Berbasis UUID (`HasUuids`)** beserta file migrasi dan [`TicketingSeeder.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/database/seeders/TicketingSeeder.php) yang memuat 6 Direktorat DJKI, 8 Aplikasi (*e-HakCipta, e-Paten, e-Merek, SIMPEG, e-Office*, dll.), 12 PIC (`@dgip.go.id`), dan kebijakan SLA. | **Tercapai 100%** *(Berfungsi & Teruji)* |
| **2.** | Modul Portal Pelaporan Publik Tanpa Login & Pelacakan Tiket | **Portal Publik *Zero-Friction Reporting*** ([`ticket-create.blade.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/resources/views/public/ticket-create.blade.php)) dengan generator nomor tiket `TCK-YYYY-XXXX`, unggah bukti foto, tab Cek Status Tiket, Riwayat Tiket Pelapor, *Live Chat*, dan Rating Bintang 1–5. | **Tercapai 100%** *(Berfungsi & Teruji)* |
| **3.** | Modul Asisten Virtual Chatbot AI Helpdesk & Pembuatan Tiket Otomatis | **Integrasi Chatbot AI Google Gemini 3-Tahap** ([`AiChatbotController.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Http/Controllers/AiChatbotController.php)) dengan fitur *Troubleshooting Mandiri*, validasi data pelapor berformat HTML *bold*, *fast failover* (`gemini-3.5-flash`, `timeout(12)`), dan *Auto-Create Ticket* via REST API ([`ApiTicketController.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Http/Controllers/ApiTicketController.php)). | **Tercapai 100%** *(Berfungsi & Teruji)* |
| **4.** | Sistem Distribusi Penugasan Teknisi Otomatis (*Auto-Dispatching*) | **Modul *Hybrid Auto-Dispatching & Broadcast Pool* Ala Gojek** ([`TicketController.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/app/Http/Controllers/TicketController.php)) berbasis kehadiran *Online/Offline* PIC, lengkap dengan tombol *Accept/Claim Task* berproteksi *database lock*. | **Tercapai 100%** *(Berfungsi & Teruji)* |
| **5.** | Modul Dashboard Analitik SLA, Multi-Role Workspace, & Knowledge Base | **Dashboard Analitik Admin, Supervisi, & PIC** ([`dashboard.blade.php`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/resources/views/dashboard.blade.php)) dengan grafik kepatuhan SLA, grafik kategori kendala, *Workspace* diskusi tiket, verifikasi *Close/Reopen* oleh Supervisi, CRUD Master Data, dan *Knowledge Management*. | **Tercapai 100%** *(Berfungsi & Teruji)* |
| **6.** | Paket Dokumentasi Teknis, Koleksi API, & Konfigurasi Kontainer Deployment | Dokumen arsitektur [`DOKUMENTASI_SISTEM.md`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/DOKUMENTASI_SISTEM.md), koleksi pengujian [`Ticketing_API_Collection.json`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/Ticketing_API_Collection.json), serta konfigurasi kontainer [`Dockerfile`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/Dockerfile) dan [`docker-compose.yml`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/docker-compose.yml). | **Tercapai 100%** *(Siap Deploy)* |

---

### C. *Evidence*

Daftar bukti pelaksanaan kegiatan (*evidence*) dan luaran proyek yang disampaikan sebagai lampiran laporan ini dirangkum pada tabel berikut:

| No. | Jenis Evidence | Bentuk / Keterangan | Lampiran / Tautan |
| :---: | :--- | :--- | :--- |
| **1.** | **Logbook / Catatan Aktivitas Harian** | Dokumen catatan aktivitas harian selama 18 minggu (90 hari kerja, 10 Agustus – 11 Desember 2026) lengkap dengan uraian kegiatan, hasil kegiatan, dan refleksi mingguan setiap hari Jumat. | Lampiran 1 & Berkas [`LOGBOOK_MAGANG.md`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/LOGBOOK_MAGANG.md) |
| **2.** | **Dokumentasi Visual Kegiatan & Antarmuka Aplikasi** | Kumpulan tangkapan layar (*screenshot*) seluruh modul Aplikasi Ticketing Helpdesk IT DJKI (Portal Publik, Chatbot AI Gemini, Broadcast Pool PIC, Workspace Tiket, Dashboard SLA, dan Master Data). | Lampiran 2 & Folder Dokumentasi Google Drive |
| **3.** | **Bukti Kehadiran dan Keterlibatan Tim** | Rekapitulasi kehadiran magang luring (*offline*) di Direktorat Teknologi Informasi DJKI serta riwayat kontribusi komit (*commit history*) pada repositori Git. | Lampiran 3 |
| **4.** | **Bukti Output / Source Code & Repositori Proyek** | Kode sumber lengkap aplikasi Laravel 10, skema ERD ([`erd_fixed.mermaid`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/erd_fixed.mermaid)), dokumentasi sistem ([`DOKUMENTASI_SISTEM.md`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/DOKUMENTASI_SISTEM.md)), dan koleksi API Postman ([`Ticketing_API_Collection.json`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/Ticketing_API_Collection.json)). | Lampiran 4 & Repositori GitHub: `https://github.com/diasmarzal/ticketing/tree/mainfahmi` |
| **5.** | **Bukti Penyerahan & Penilaian Pembimbing Lapangan** | Berita Acara Serah Terima Produk Aplikasi Ticketing dan Formulir Penilaian Kinerja Mahasiswa oleh Pembimbing Lapangan DJKI (Bapak Urim Carry Wilson Sitio, S.Kom., MMSI). | Lampiran 5 |
| **6.** | **Dokumen Pendukung Lainnya** | Surat Keterangan Magang, Surat Persetujuan Orang Tua, Pakta Integritas, serta Tabel Rekognisi SKS Program Sarjana. | Lampiran 6 |

---

### D. *Impact* / Manfaat Kegiatan

Pelaksanaan proyek rancang bangun Aplikasi Ticketing Helpdesk IT Berbasis AI ini menghasilkan dampak (*impact*), perubahan positif, dan kontribusi nyata bagi berbagai pemangku kepentingan:

1. **Dampak dan Manfaat bagi Mahasiswa:**
   * Meningkatkan kesiapan kerja (*employability*) melalui pengalaman nyata membangun produk teknologi dari nol hingga siap produksi di lingkungan kementerian.
   * Membentuk portofolio unggulan di bidang *Full-Stack Web Engineering* dan *Applied Generative AI* yang relevan dengan tuntutan industri teknologi terkini.
2. **Dampak dan Manfaat bagi Instansi Mitra (Direktorat Teknologi Informasi DJKI):**
   * **Transformasi Proses Bisnis Helpdesk:** Mengubah proses pelaporan kendala yang sebelumnya tidak terstruktur menjadi sistem digital terpusat dengan nomor tiket terstandar (`TCK-YYYY-XXXX`), jejak audit perubahan status (`ticket_status_histories`), dan pemantauan target SLA yang akurat.
   * **Efisiensi Waktu Teknisi melalui Filter AI Tahap Pertama:** Kehadiran Chatbot AI 3-Tahap dan modul *Knowledge Management* membantu menyaring kendala-kendala ringan agar dapat diselesaikan langsung oleh pelapor, sehingga teknisi PIC dapat memfokuskan waktu pada penanganan insiden infrastruktur dan aplikasi yang bersifat kritis.
   * **Pemerataan Beban Kerja Teknisi:** Mekanisme *Auto-Dispatching* dan *Broadcast Pool* memastikan tiket baru hanya dialokasikan kepada teknisi PIC yang mengampu aplikasi terkait dan sedang aktif bertugas (*Online*), menghilangkan penumpukan tiket pada teknisi yang sedang tidak di tempat.
3. **Dampak bagi Pengguna (Pegawai Lintas Direktorat DJKI) dan Masyarakat:**
   * Pegawai di 6 direktorat DJKI memperoleh saluran pelaporan kendala aplikasi yang sangat mudah tanpa perlu mengingat akun tambahan (*Zero-Friction Reporting*) serta dapat berdiskusi langsung dengan teknisi melalui *Live Chat*.
   * Dengan semakin cepatnya penanganan gangguan pada aplikasi pelayanan publik seperti *e-HakCipta*, *e-Paten*, dan *e-Merek*, masyarakat luas (pemohon kekayaan intelektual, pelaku UMKM, dan akademisi) turut merasakan manfaat berupa layanan kekayaan intelektual nasional yang lebih stabil dan minim *downtime*.

---

## BAB IV EVALUASI KEGIATAN

### A. Evaluasi Pelaksanaan

Secara keseluruhan, pelaksanaan kegiatan Magang Kampus Berdampak (*Project Offline*) di Direktorat Teknologi Informasi DJKI berjalan sangat baik dan selaras dengan rencana kegiatan yang telah disusun di awal semester. Evaluasi pelaksanaan ditinjau dari lima aspek utama meliputi:

1. **Aspek Waktu:**  
   Kegiatan dilaksanakan tepat waktu sesuai kalender akademik selama 18 minggu penuh (10 Agustus 2026 – 11 Desember 2026). Pembagian tahapan kerja (*milestone* mingguan) memungkinkan setiap modul selesai tepat pada waktunya, menyisakan waktu yang cukup pada bulan November dan Desember untuk pengujian menyeluruh (*Black Box & UAT*), kontainerisasi Docker, serta penyusunan laporan.
2. **Aspek Aktivitas:**  
   Seluruh aktivitas harian memiliki korelasi langsung dengan tujuan proyek. Aktivitas dimulai secara sistematis dari riset SLA dan perancangan ERD, dilanjutkan dengan implementasi backend-frontend, integrasi AI Google Gemini, hingga pengujian dan dokumentasi.
3. **Aspek Pembimbingan:**  
   Proses pembimbingan berjalan sangat kondusif. Pembimbing Lapangan (Bapak Urim Carry Wilson Sitio, S.Kom., MMSI) secara aktif memberikan masukan konstruktif, terutama terkait penyesuaian alur 3-tahap pada Chatbot AI agar tidak langsung membuat tiket pada pesan pertama, pemetaan kategori kendala otomatis, serta penyesuaian data seeder dengan unit kerja resmi DJKI.
4. **Aspek Koordinasi:**  
   Koordinasi teknis dengan rekan tim magang berjalan efektif, khususnya saat menyatukan kode aplikasi utama dengan konfigurasi kontainerisasi Docker dan penyelarasan cabang repositori GitHub (`mainfahmi`).
5. **Aspek Ketercapaian Kegiatan:**  
   Tingkat ketercapaian target luaran proyek mencapai **100%**. Berdasarkan pengujian fungsional *Black Box Testing* terhadap 25 skenario fitur utama, seluruh fungsi dinyatakan **100% Valid**, dan hasil evaluasi *User Acceptance Testing* (UAT) menunjukkan tingkat kepuasan pengguna rata-rata sebesar **4,85 dari skala 5,00 (97%)**.

### B. Refleksi Pembelajaran Mahasiswa

Selama 18 minggu menjalani kegiatan magang di Direktorat Teknologi Informasi DJKI, penulis mendapatkan pengalaman belajar yang sangat berharga yang tidak dapat diperoleh hanya dari ruang kelas. Penulis menyadari bahwa membangun perangkat lunak untuk instansi besar membutuhkan perhatian tinggi terhadap **pengalaman pengguna (*User Experience*)** dan **ketahanan sistem (*System Resilience*)**. Contohnya, keputusan merancang pelaporan publik tanpa login (*Zero-Friction Reporting*) lahir dari pemahaman empatik bahwa pegawai yang sedang kesulitan login ke aplikasi kantor tentu membutuhkan jalur bantuan yang instan dan tidak berbelit-belit.

Dalam menghadapi berbagai masalah teknis di lapangan, penulis belajar untuk menerapkan pendekatan ilmiah dan terukur. Ketika menghadapi masalah *timeout* pada integrasi Google Gemini API, penulis tidak sekadar menebak penyebabnya, melainkan menulis skrip *benchmarking* untuk mengukur waktu respons tiap model secara kuantitatif, lalu merancang arsitektur *per-model failover loop* dengan `try-catch` dan batas waktu `timeout(12)`. Begitu pula saat menghadapi kendala tampilan *markdown* mentah pada balon chat dan perbedaan variabel `SystemRoot` pada lingkungan Windows, penulis belajar untuk menelusuri kode sumber hingga ke tingkat *framework provider* dan *regex parser*. Pembelajaran ini membentuk mentalitas penulis sebagai seorang *problem solver* yang tangguh, teliti, dan adaptif terhadap teknologi baru.

### C. Refleksi Penerapan Nilai Bela Negara

Sebagai mahasiswa Universitas Pembangunan Nasional “Veteran” Jakarta yang menyandang identitas **Kampus Bela Negara**, penulis senantiasa menginternalisasi dan menerapkan lima nilai dasar Bela Negara selama melaksanakan kegiatan magang di Kementerian Hukum Republik Indonesia (DJKI). Berikut adalah refleksi beserta contoh perilaku konkret yang dilakukan penulis:

1. **Cinta Tanah Air:**  
   Diwujudkan melalui kebanggaan dan dedikasi penulis dalam membangun sistem teknologi informasi karya mandiri di dalam negeri untuk mendukung kelancaran operasional **Direktorat Jenderal Kekayaan Intelektual (DJKI)**—institusi negara yang bertugas melindungi karya intelektual, paten, merek, dan hak cipta anak bangsa. Penulis juga mengutamakan penggunaan Bahasa Indonesia yang baik, santun, dan profesional pada seluruh antarmuka aplikasi serta instruksi *System Prompt* Chatbot AI.
2. **Sadar Berbangsa dan Bernegara:**  
   Diwujudkan dengan mematuhi seluruh peraturan perundang-undangan, tata tertib kerja Aparatur Sipil Negara (ASN), jam kerja disiplin (08.00 – 16.00 WIB), serta etika birokrasi yang berlaku di lingkungan Kementerian Hukum Republik Indonesia. Penulis juga menjaga kerahasiaan data internal instansi dan menggunakan standar domain resmi (`@dgip.go.id`) pada penyusunan data simulasi sistem.
3. **Setia pada Pancasila sebagai Ideologi Negara:**  
   Diwujudkan melalui pengamalan nilai-nilai Pancasila dalam keseharian kerja: berdoa sebelum bekerja (Sila ke-1), bersikap sopan dan menghormati seluruh pegawai tanpa membedakan latar belakang (Sila ke-2), menjaga kekompakan dan persatuan dalam tim pengembang (Sila ke-3), mengedepankan musyawarah saat melakukan *review* rancangan aplikasi bersama Pembimbing Lapangan (Sila ke-4), serta merancang algoritma *Auto-Dispatching* tiket yang membagi beban kerja teknisi PIC secara adil dan transparan (Sila ke-5).
4. **Rela Berkorban untuk Bangsa dan Negara:**  
   Diwujudkan melalui kesungguhan penulis mencurahkan waktu, tenaga, dan pikiran untuk menyempurnakan fitur aplikasi, melakukan *debugging* dan pengujian ketahanan sistem secara menyeluruh demi memastikan aplikasi benar-benar stabil dan siap memberikan manfaat nyata bagi peningkatan layanan IT di DJKI.
5. **Memiliki Kemampuan Awal Bela Negara (Secara Fisik maupun Nonfisik/Keahlian Profesi):**  
   Di era digital, Bela Negara nonfisik bagi seorang mahasiswa Informatika diwujudkan melalui penguasaan iptek dan ketahanan siber. Penulis menerapkan kemampuan teknisnya untuk memperkuat keamanan aplikasi dari celah *Cross-Site Scripting* (XSS), *SQL Injection*, dan enumerasi ID (melalui penerapan UUID v4 serta *Role-Based Access Control*), sekaligus menjaga kesehatan fisik dan mental agar selalu siap berkontribusi secara prima selama 90 hari kerja magang.

---

## BAB V PENUTUP

### A. Kesimpulan

Berdasarkan pelaksanaan kegiatan Magang Kampus Berdampak (*Project Offline*) di Direktorat Teknologi Informasi, Direktorat Jenderal Kekayaan Intelektual (DJKI) Kementerian Hukum Republik Indonesia pada periode 10 Agustus 2026 hingga 11 Desember 2026, dapat disimpulkan bahwa:

1. Kegiatan magang berbasis proyek telah terlaksana dengan sukses (ketercapaian *output* **100%**) dan menghasilkan produk perangkat lunak **Aplikasi Ticketing Helpdesk IT Berbasis Web** yang relevan dengan kebutuhan operasional pengelolaan insiden TI di lingkungan DJKI.
2. Penerapan fitur **Portal Pelaporan Publik Tanpa Login (*Zero-Friction Reporting*)**, pelacakan status tiket *real-time*, *Live Chat*, dan *Knowledge Management* berhasil memangkas hambatan birokrasi pelaporan kendala teknis bagi pegawai lintas direktorat di DJKI.
3. Implementasi mekanisme **Hybrid Auto-Dispatching & Broadcast Pool PIC** berbasis status kehadiran (*Online/Offline Presence*) yang dipadukan dengan verifikasi berlapis oleh *Role Supervisi* serta *Dashboard Analitik SLA* menciptakan distribusi tugas teknisi yang adil, transparan, dan terukur.
4. Integrasi **Chatbot AI Helpdesk** menggunakan **Google Gemini API** dengan *System Prompt* Alur 3-Tahap serta arsitektur *per-model fast failover* (`gemini-3.5-flash` dengan batas `timeout(12)`) mampu memberikan solusi *troubleshooting* awal yang cepat (2–4 detik) sekaligus mengotomatisasi penerbitan tiket ke basis data melalui *RESTful API*.
5. Melalui kegiatan ini, penulis berhasil mencapai kompetensi akademik CPL/CPMK Program Studi S1 Informatika sekaligus mengaktualisasikan nilai-nilai Bela Negara secara konkret di lingkungan instansi pemerintah.

### B. Rekomendasi dan Tindak Lanjut

Sebagai langkah keberlanjutan (*follow-up*) dari hasil kegiatan magang ini, penulis merumuskan rekomendasi dan rencana tindak lanjut sebagai berikut:

1. **Rekomendasi Tindak Lanjut bagi Mitra (Direktorat Teknologi Informasi DJKI):**
   * **Deployment ke Server Internal DJKI:** Menjalankan paket kontainer `docker-compose.yml` yang telah disiapkan ke dalam infrastruktur *server on-premise* Direktorat Teknologi Informasi DJKI agar aplikasi dapat segera digunakan secara penuh oleh seluruh unit kerja.
   * **Integrasi WhatsApp / Telegram Notification Gateway:** Menghubungkan tabel `ticket_notifications` dengan layanan pesan instan resmi DJKI agar pemberitahuan tiket *Urgent* dan pembaruan status tiket langsung terkirim ke perangkat seluler PIC maupun pelapor.
   * **Otomatisasi AI ke Knowledge Base (*AI Auto-Summarization*):** Mengembangkan fitur lanjutan di mana riwayat penyelesaian tiket yang telah berstatus `CLOSED` otomatis dirangkum oleh Google Gemini AI menjadi draf artikel panduan baru pada menu *Knowledge Management*.
2. **Rekomendasi Tindak Lanjut bagi Program Studi S1 Informatika UPN “Veteran” Jakarta:**
   * Melanjutkan kerja sama penempatan mahasiswa Magang Kampus Berdampak di Direktorat Teknologi Informasi DJKI pada semester berikutnya untuk mengembangkan modul lanjutan (seperti integrasi *Single Sign-On* SIMPEG DJKI dan aplikasi *mobile* teknisi).
   * Menjadikan studi kasus integrasi *LLM Action Trigger* dan *Fault-Tolerant API Failover* pada proyek ini sebagai referensi pembelajaran praktis pada mata kuliah Pemrograman Web Lanjut dan Kecerdasan Buatan.

---

## LAMPIRAN

### Lampiran 1. Logbook / Catatan Aktivitas

> [!NOTE]
> Catatan aktivitas harian lengkap selama **90 hari kerja (10 Agustus 2026 – 11 Desember 2026)** tersimpan secara terperinci pada dokumen [`LOGBOOK_MAGANG.md`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/LOGBOOK_MAGANG.md). Tabel berikut merangkum rekapitulasi mingguan aktivitas magang penulis:

| Minggu Ke- | Periode Tanggal | Ringkasan Aktivitas Mingguan | Output Mingguan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **1** | 10 – 14 Ags 2026 | Orientasi Direktorat TI DJKI, analisis proses bisnis helpdesk, dan pendalaman parameter matriks prioritas SLA. | Dokumen analisis SLA & alur siklus hidup tiket. | Selesai |
| **2** | 17 – 21 Ags 2026 | Analisis kebutuhan fungsional, perancangan *Use Case*, *Activity Diagram*, dan ERD 14 tabel berbasis UUID. | Dokumen desain sistem & [`erd_fixed.mermaid`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/erd_fixed.mermaid). | Selesai |
| **3** | 24 – 28 Ags 2026 | Pembuatan *wireframe* UI, kamus data, instalasi PHP 8.2/MySQL, serta inisialisasi proyek Laravel 10 & Tailwind CSS. | Kerangka proyek Laravel 10 & *master layout* Blade. | Selesai |
| **4** | 31 Ags – 4 Sep 2026 | Pembuatan 14 file *Migration* berbasis `HasUuids`, model Eloquent, dan `TicketingSeeder.php` data DJKI. | Basis data MySQL `aplikasi_tiketing` siap pakai. | Selesai |
| **5** | 7 – 11 Sep 2026 | Pengembangan autentikasi *Multi-Role* (`AuthController`), *Dashboard Web Admin*, dan CRUD *Master Data*. | Modul Login, Dashboard Admin, & CRUD Master Data. | Selesai |
| **6** | 14 – 18 Sep 2026 | Pengembangan *Portal Pelaporan Publik Tanpa Login*, unggah foto bukti, dan generator nomor tiket `TCK-YYYY-XXXX`. | Halaman Portal Publik (`/`) tanpa wajib login. | Selesai |
| **7** | 21 – 25 Sep 2026 | Pengembangan UI Chatbot, tab *Cek Status Tiket*, *Live Chat* Pelapor–PIC, dan kerangka *Knowledge Management*. | Fitur Cek Status, Live Chat, & pusat artikel bantuan. | Selesai |
| **8** | 28 Sep – 2 Okt 2026 | Penyempurnaan *approval* artikel *Knowledge Management*, tab *Riwayat Tiket*, dan *Rating Bintang 1–5*. | Modul Knowledge Management & evaluasi kepuasan user. | Selesai |
| **9** | 5 – 9 Okt 2026 | Pengembangan *Auto-Dispatching PIC ala Gojek*, status *Online/Offline*, *Broadcast Pool*, dan *Accept/Claim Task*. | Sistem distribusi tiket otomatis ke PIC Online. | Selesai |
| **10** | 12 – 16 Okt 2026 | Integrasi **Google Gemini API** (`AiChatbotController`), *System Prompt* 3-Tahap, dan REST API `external-create`. | Pembuatan tiket otomatis oleh Chatbot AI via REST API. | Selesai |
| **11** | 19 – 23 Okt 2026 | Kalibrasi pemetaan kategori kendala AI, konversi simbol *markdown* `**` ke HTML `<b>`, & uji responsivitas *mobile*. | Tampilan percakapan Chatbot AI rapi & *mobile-friendly*. | Selesai |
| **12** | 26 – 30 Okt 2026 | Analisis *timeout* cURL 28, *benchmarking* `gemini-3.5-flash`, dan implementasi *failover loop* dengan `timeout(12)`. | Koneksi Chatbot AI cepat (2–4 dtk) & tahan *timeout*. | Selesai |
| **13** | 2 – 6 Nov 2026 | Pengembangan analitik kepatuhan SLA per prioritas, grafik batang kategori kendala, & panel beban kerja PIC. | Dashboard analitik manajemen & pantauan petugas online. | Selesai |
| **14** | 9 – 13 Nov 2026 | Pengembangan tabel rekapitulasi tiket, cetak rincian tiket (*Print PDF*), optimasi kueri, & verifikasi Supervisi. | Fitur laporan tiket, cetak PDF, & verifikasi Supervisi. | Selesai |
| **15** | 16 – 20 Nov 2026 | Pengujian *Black Box Testing* (25 skenario), pelaksanaan UAT, audit keamanan RBAC, & verifikasi 62 *route*. | Hasil uji Black Box 100% Valid & skor UAT 4,85 / 5,00. | Selesai |
| **16** | 23 – 27 Nov 2026 | Penyusunan koleksi Postman API (`Ticketing_API_Collection.json`), `DOKUMENTASI_SISTEM.md`, & konfigurasi Docker. | Dokumentasi sistem, koleksi API, & kontainer Docker. | Selesai |
| **17** | 30 Nov – 4 Des 2026 | Penyusunan naskah lengkap Laporan Akhir Kampus Berdampak & asistensi bersama pembimbing. | Naskah final Laporan Akhir Kampus Berdampak. | Selesai |
| **18** | 7 – 11 Des 2026 | Persiapan slide paparan, pelaksanaan presentasi & *live demo* di hadapan tim IT DJKI, & serah terima sistem. | Berita acara serah terima aplikasi & penutupan magang. | Selesai |

---

### Lampiran 2. Dokumentasi Kegiatan

*(Tempelkan tangkapan layar aplikasi dan foto kegiatan magang pada bagian ini saat dicetak ke Microsoft Word)*:

1. **Dokumentasi 1:** Tampilan Halaman Utama Portal Pelaporan Publik Tanpa Login (`http://127.0.0.1:8000`) dengan pilihan aplikasi resmi DJKI (*e-HakCipta, e-Paten, e-Merek, Portal DJKI, SIMPEG, e-Office, Sistem Keuangan*).
2. **Dokumentasi 2:** Tampilan Percakapan **Chatbot AI Helpdesk (Google Gemini API)** pada Tahap 1 (*Troubleshooting*), Tahap 2 (*Pengumpulan Data berformat Bold*), dan Tahap 3 (*Konfirmasi Tiket Otomatis via REST API*).
3. **Dokumentasi 3:** Tampilan Tab **Cek Status Tiket**, ruang diskusi **Live Chat** Pelapor–PIC, dan pengisian **Rating Bintang 1–5**.
4. **Dokumentasi 4:** Tampilan **Dashboard Analitik Admin** (`http://127.0.0.1:8000/dashboard`) yang memperlihatkan Kartu Metrik SLA, Grafik Batang Tiket per Kategori, Beban Kerja PIC, dan Monitoring Petugas Online.
5. **Dokumentasi 5:** Tampilan **Dashboard Petugas PIC**, sakelar status *Online/Offline*, halaman **Pool Tiket Masuk (*Broadcast Pool*)**, dan tombol **Accept Task / Claim Task**.
6. **Dokumentasi 6:** Tampilan **Manajemen Tiket & Mode Workspace** (`http://127.0.0.1:8000/tickets`) serta Banner Verifikasi **Role Supervisi**.
7. **Dokumentasi 7:** Foto pelaksanaan kegiatan kerja, diskusi pembimbingan bersama Mentor Bapak Urim Carry Wilson Sitio, S.Kom., MMSI, dan rapat paparan aplikasi di Direktorat Teknologi Informasi DJKI.

---

### Lampiran 3. Bukti Kehadiran atau Keterlibatan

* **Rekapitulasi Kehadiran:** 90 Hari Kerja Efektif (10 Agustus 2026 – 11 Desember 2026, Senin s.d. Jumat pukul 08.00 – 16.00 WIB, dikurangi 2 hari Libur Nasional tanggal 17 Agustus 2026 dan 25 Agustus 2026).
* **Bukti Keterlibatan Pengembangan Kode (*Git Repository*):**
  * **URL Repositori Tim:** `https://github.com/diasmarzal/ticketing`
  * **Cabang Kontribusi (*Branch*):** `mainfahmi`
  * *(Lampirkan hasil pindai daftar hadir / presensi magang DJKI pada halaman ini).*

---

### Lampiran 4. Bukti *Output* / Hasil Kegiatan

#### 1. Ringkasan Hasil Pengujian Fungsional (*Black Box Testing*)

| Kode Uji | Modul / Fitur yang Diuji | Skenario Pengujian | Hasil yang Diharapkan | Hasil Uji |
| :---: | :--- | :--- | :--- | :---: |
| **BB-01** | Portal Pelaporan Publik Tanpa Login | Mengirim form laporan kendala aplikasi DJKI dengan bukti gambar valid | Nomor tiket `TCK-2026-XXXX` terbit otomatis dan tersimpan di database | **Valid** |
| **BB-02** | Chatbot AI – Tahap 1 (*Troubleshooting*) | Mengirim pesan keluhan pertama (*"Tidak bisa login e-Paten"*) ke Chatbot AI | AI memberikan langkah solusi mandiri terlebih dahulu tanpa langsung membuat tiket | **Valid** |
| **BB-03** | Chatbot AI – Tahap 2 (*Data Collection*) | Menyampaikan bahwa kendala masih berlanjut dan meminta dibuatkan tiket | AI meminta detail Nama, Aplikasi, Gedung/Lantai, dan Deskripsi dengan label **tebal (`<b>`)** | **Valid** |
| **BB-04** | Chatbot AI – Tahap 3 (*Auto-Create API*) | Mengirimkan data pelapor lengkap pada percakapan Chatbot AI | Sistem memanggil `POST /api/v1/tickets/external-create` dan menerbitkan nomor tiket resmi | **Valid** |
| **BB-05** | Optimasi *Failover* Gemini API | Menguji responsivitas endpoint `/api/v1/chatbot/chat` secara beruntun | Model `gemini-3.5-flash` merespons dalam 2–4 detik; *failover* `timeout(12)` berjalan aktif | **Valid** |
| **BB-06** | *Auto-Dispatching* & *Broadcast Pool* PIC | Membuat tiket baru saat PIC aplikasi terkait sedang berstatus *Online* | Tiket otomatis terdistribusi ke antrean PIC Online dan dapat diklaim (*Claim Task*) | **Valid** |
| **BB-07** | Siklus Status Tiket & Verifikasi Supervisi | PIC mengubah status tiket ke `Resolved`, lalu Supervisi melakukan review | Hanya Supervisi/Admin yang dapat menutup tiket ke `Closed` atau membuka kembali ke `Reopen` | **Valid** |
| **BB-08** | *Live Chat* & *Rating* Layanan | Pelapor dan PIC berkirim pesan pada tiket, lalu pelapor memberi rating bintang 5 | Pesan chat tampil *real-time* dan nilai rating tersimpan di tabel `feedbacks` | **Valid** |

#### 2. Diagram *Entity Relationship Diagram* (ERD) Sistem Ticketing DJKI

```mermaid
erDiagram
    DEPARTMENTS ||--o{ USERS : "menaungi"
    USERS ||--o{ PICS : "menjadi"
    USERS ||--o{ TICKETS : "melapor"
    USERS ||--o{ TICKET_STATUS_HISTORIES : "mengubah"
    USERS ||--o{ TICKETS : "verifikasi (supervisi)"

    MANAJEMEN_APPS ||--o{ FEATURES : "punya fitur"
    MANAJEMEN_APPS ||--o{ TICKETS : "terkait"
    MANAJEMEN_APPS ||--o{ PICS : "ditangani oleh"

    TROUBLE_CATEGORIES ||--o{ TICKETS : "mengklasifikasi"
    SLA_POLICIES ||--o{ TICKETS : "diterapkan ke"
    FEATURES ||--o{ TICKETS : "terkait"
    PICS ||--o{ TICKETS : "menangani"

    TICKETS ||--o{ TICKET_ASSIGNMENT_LOGS : "punya log"
    PICS ||--o{ TICKET_ASSIGNMENT_LOGS : "ditugaskan"
    TICKETS ||--o{ TICKET_ATTACHMENTS : "punya lampiran"
    TICKETS ||--o{ TICKET_STATUS_HISTORIES : "punya riwayat"
    TICKETS ||--o{ TICKET_NOTIFICATIONS : "memicu"
    TICKETS ||--o{ TICKET_MESSAGES : "memiliki pesan chat"
    TICKETS ||--o| FEEDBACKS : "menerima rating"
```

---

### Lampiran 5. Bukti Penyerahan dan/atau Pemanfaatan *Output*

<div align="center">

**BERITA ACARA SERAH TERIMA HASIL PROYEK MAGANG KAMPUS BERDAMPAK**

</div>

Pada hari ini, **Kamis tanggal 10 Desember 2026**, bertempat di Direktorat Teknologi Informasi, Direktorat Jenderal Kekayaan Intelektual (DJKI) Kementerian Hukum Republik Indonesia, telah dilakukan penyerahan hasil proyek (*output*) kegiatan Magang Kampus Berdampak oleh:

* **Nama Mahasiswa:** Muhammad Fahmi Hamzah
* **NIM:** 2410511021
* **Program Studi / Universitas:** S1 Informatika / UPN “Veteran” Jakarta

Berupa produk perangkat lunak **Aplikasi Ticketing Helpdesk IT Berbasis Web dengan Integrasi Chatbot AI Google Gemini dan Auto-Dispatching PIC** (beserta kode sumber lengkap, basis data seeder DJKI, koleksi API Postman, dokumentasi sistem, dan konfigurasi kontainer Docker) kepada pihak instansi mitra:

* **Nama Pembimbing Lapangan / Mentor:** Urim Carry Wilson Sitio, S.Kom., MMSI
* **Unit Kerja:** Direktorat Teknologi Informasi – DJKI Kementerian Hukum RI

Demikian Berita Acara Serah Terima ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.

| Yang Menyerahkan,<br>**Mahasiswa Peserta Magang** | Yang Menerima,<br>**Pembimbing Lapangan / Mentor DJKI** |
| :---: | :---: |
| <br><br><br><br> | <br><br><br><br> |
| **Muhammad Fahmi Hamzah** | **Urim Carry Wilson Sitio, S.Kom., MMSI** |
| NIM. 2410511021 | NIP. .................................................. |

---

### Lampiran 6. Dokumen Pendukung Lainnya

1. **Dokumentasi Arsitektur & Panduan Pengoperasian Sistem:** Berkas [`DOKUMENTASI_SISTEM.md`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/DOKUMENTASI_SISTEM.md)
2. **Koleksi Pengujian RESTful API Postman:** Berkas [`Ticketing_API_Collection.json`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/Ticketing_API_Collection.json)
3. **Konfigurasi Kontainerisasi Deployment Server:** Berkas [`Dockerfile`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/Dockerfile), [`docker-compose.yml`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/docker-compose.yml), [`nginx.conf`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/nginx.conf), dan [`entrypoint.sh`](file:///c:/Users/fahmi/OneDrive/ドキュメント/Magang%20MBKM/AplikasiTicketing/entrypoint.sh)
4. *(Lampirkan hasil scan Surat Penerimaan Magang / Sertifikat Magang dan Formulir Nilai Pembimbing Lapangan pada bagian akhir ini).*

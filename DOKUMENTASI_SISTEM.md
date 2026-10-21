# 📖 Dokumentasi Lengkap Aplikasi Ticketing (Support & Helpdesk IT System)

---

## 📋 Daftar Isi
1. [Pendahuluan & Gambaran Umum Sistem](#1-pendahuluan--gambaran-umum-sistem)
2. [Arsitektur & Spesifikasi Teknis](#2-arsitektur--spesifikasi-teknis)
3. [Skema Basis Data & Master Data](#3-skema-basis-data--master-data)
4. [Fitur-Fitur Utama](#4-fitur-fitur-utama)
5. [Alur & Lifecycle Tiket (SLA & Auto-Dispatch)](#5-alur--lifecycle-tiket-sla--auto-dispatch)
6. [Integrasi Chatbot AI & REST API](#6-integrasi-chatbot-ai--rest-api)
7. [Dokumentasi Endpoints API](#7-dokumentasi-endpoints-api)
8. [Panduan Instalasi & Konfigurasi .env](#8-panduan-instalasi--konfigurasi-env)
9. [Panduan Demo & Skenario Pengujian](#9-panduan-demo--skenario-pengujian)

---

## 1. 📌 Pendahuluan & Gambaran Umum Sistem

**Aplikasi Ticketing Support & Helpdesk IT** adalah platform manajemen layanan dan pelaporan kendala IT berbasis web yang dirancang untuk mempercepat koordinasi antara pengguna (*user*) dengan Tim Penanggung Jawab (*Person in Charge / PIC*) IT.

### 🎯 Tujuan Utama Sistem:
- **Pelaporan Mudah & Tanpa Login**: Pengguna dapat menyampaikan kendala aplikasi/perangkat langsung melalui portal publik tanpa wajib membuat akun terlebih dahulu.
- **Asisten AI Chatbot Helpdesk (24/7)**: Menyediakan penanganan pertama (*first-line support*) berupa solusi *troubleshooting* mandiri sebelum tiket resmi dibuat.
- **Penerusan & Alokasi Otomatis (Auto-Dispatch Order)**: Mengalokasikan tiket baru secara otomatis ke PIC aktif (*online*) yang bertanggung jawab atas aplikasi tersebut dengan sistem notifikasi ala layanan order instan.
- **Monitoring SLA & Status Real-time**: Memantau durasi pengerjaan tiket sesuai *Service Level Agreement* (SLA) untuk memastikan penanganan tepat waktu.

---

## 2. 🏗️ Arsitektur & Spesifikasi Teknis

### Tech Stack Utama:
- **Backend Framework**: PHP 8.2+ / Laravel 10.x / 11.x
- **Frontend Engine**: Alpine.js v3 (Reactive Single Page Components)
- **Styling UI**: Tailwind CSS v3 (Custom Color Scheme & Responsive Design)
- **Database**: MySQL / MariaDB (Relational Database with UUIDs)
- **AI Engine**: Google Gemini API (`v1beta` models: `gemini-1.5-flash`, `gemini-2.0-flash`, `gemini-1.5-pro`) & OpenAI API (`gpt-4o-mini`)
- **Authentication**: Custom Authentication Guard (Multi-role: `admin`, `pic`, `user`)

```mermaid
flowchart TD
    User([Pelapor / Public User]) -->|1. Akses Portal| Portal[Portal Layanan Publik]
    User -->|2. Interaksi Chatbot| AIController[AiChatbotController]
    AIController -->|Query Master Data| Database[(MySQL Database)]
    AIController -->|API Call| Gemini[Google Gemini API]
    
    Portal -->|3. Buat Tiket Manual / AI| APIEngine[ApiTicketController / PublicTicketController]
    APIEngine -->|4. Auto Assign & Dispatch| Dispatcher[Order Dispatch System]
    Dispatcher -->|5. Tampilkan di Dashboard| PICDashboard[Dashboard Staff / PIC Online]
```

---

## 3. 🗄️ Skema Basis Data & Master Data

Entitas utama dalam basis data meliputi:

| Nama Tabel | Deskripsi & Fungsi | Key Fields |
| :--- | :--- | :--- |
| `tickets` | Menyimpan data utama tiket kendala | `id`, `ticket_number`, `user_id`, `apps_id`, `trouble_category_id`, `pic_id`, `status`, `priority`, `gedung`, `lantai`, `description` |
| `users` | Akun pengguna, PIC, dan Administrator | `id`, `nama`, `email`, `role`, `is_online`, `last_login_at` |
| `pics` | Pemetaan PIC terhadap aplikasi penanganan | `id`, `user_id`, `apps_id`, `status_aktif` |
| `manajemen_apps` | Master data aplikasi sistem yang didukung | `id`, `nama`, `deskripsi`, `status_aktif` |
| `trouble_categories` | Master data kategori masalah | `id`, `nama`, `deskripsi`, `target_sla_minutes`, `default_priority` |
| `features` | Master data sub-fitur dari tiap aplikasi | `id`, `apps_id`, `feature`, `status_aktif` |
| `sla_policies` | Kebijakan target waktu penanganan SLA | `id`, `priority`, `response_time_hours`, `resolution_time_hours` |
| `ticket_status_histories` | Audit trail perubahan status tiket | `id`, `ticket_id`, `user_id`, `status_old`, `status_new`, `catatan` |

---

## 4. 🚀 Fitur-Fitur Utama

### A. Portal Publik (Tanpa Login)
1. **Beranda Hero Section**: Banner informasi layanan helpdesk 24/7.
2. **Form Buat Tiket Publik**:
   - Pengisian Nama Pelapor & Email (Opsional).
   - Pemilihan Aplikasi, Kategori Masalah, Gedung & Lantai.
   - Deskripsi Kendala & Unggah Lampiran Foto/Screenshot.
3. **Cek Status Tiket**: Pencarian status tiket menggunakan Nomor Tiket (contoh: `TCK-2026-0001`).
4. **Riwayat Tiket**: Melihat riwayat tiket berdasarkan identitas pelapor.

### B. Chatbot AI Support Helpdesk
1. **Troubleshooting Mandiri**: Memberikan petunjuk penanganan awal sebelum tiket dibuat.
2. **Pengumpulan Data Otomatis**: Meminta data yang belum lengkap (Nama, Aplikasi, Lokasi Gedung/Lantai, Detail Masalah).
3. **Pemicu Tiket Otomatis (`AUTO_CREATE_TICKET`)**: Membuat tiket langsung via API jika pengguna mengonfirmasi butuh penanganan lanjut.
4. **Integration Presisi Master Data**: Memetakan kategori otomatis (contoh: masalah koneksi/wifi dipetakan ke `"Jaringan & Server"`).

### C. Dashboard Management Staff & Admin
1. **Ringkasan Metrik SLA**: Stat card tiket Open, In Progress, Resolved, dan Closed.
2. **Broadcast Pool & Claim Task (Ala Gojek)**:
   - PIC yang sedang **Online** mendapatkan notifikasi tiket baru.
   - Fitur **Accept Task** / **Claim Task** untuk mengambil tanggung jawab tiket.
3. **Status Presence Online/Offline PIC**: Sinkronisasi status kehadiran PIC saat login / logout / toggle online.
4. **Interaktif Thread Diskusi**: Komunikasi 2 arah antara Pelapor dan PIC di dalam tiket.

---

## 5. 🔄 Alur & Lifecycle Tiket (SLA & Auto-Dispatch)

```mermaid
stateDiagram-v2
    [*] --> OPEN: Pelapor / Chatbot AI membuat tiket
    OPEN --> IN_PROGRESS: PIC menerima / claim tiket (Accept Task)
    IN_PROGRESS --> RESOLVED: PIC menyelesaikan perbaikan kendala
    RESOLVED --> CLOSED: Pelapor / Admin mengonfirmasi penutupan
    IN_PROGRESS --> REASSIGNED: PIC mengalihkan ke PIC lain
    REASSIGNED --> IN_PROGRESS: PIC baru menerima tugas
```

### Penjelasan Status Tiket:
- **`OPEN`**: Tiket baru berhasil dibuat, menunggu konfirmasi atau pengambilan oleh PIC.
- **`IN_PROGRESS`**: Tiket telah diambil (*claimed*) oleh PIC dan sedang dalam penanganan.
- **`RESOLVED`**: Kendala telah selesai diperbaiki oleh PIC dan menunggu verifikasi pelapor.
- **`CLOSED`**: Tiket ditutup secara permanen.

---

## 6. 🤖 Integrasi Chatbot AI & REST API

Chatbot AI terhubung dengan REST API internal untuk melakukan verifikasi master data dan pembuatan tiket tanpa campur tangan manual.

### Diagram Sekuens Auto Ticket Creation AI:

```mermaid
sequenceDiagram
    autonumber
    actor User as Pengguna
    participant UI as Chatbot UI (Alpine.js)
    participant AI as AiChatbotController
    participant Gemini as Google Gemini API
    participant API as ApiTicketController
    participant DB as MySQL Database

    User->>UI: Kirim Pesan Kendala ("Wifi mati di lantai 3")
    UI->>AI: POST /api/v1/chatbot/chat
    AI->>DB: Query Active Apps & Categories
    AI->>Gemini: Request Prompt + Context Master Data
    Gemini-->>AI: Respon Troubleshooting + Form Pertanyaan
    AI-->>UI: Balasan Solusi Awal
    
    User->>UI: "Sudah coba restart tapi tetap gagal. Buatkan tiket. Nama Budi."
    UI->>AI: POST /api/v1/chatbot/chat (with history)
    AI->>Gemini: Request Prompt
    Gemini-->>AI: Text + AUTO_CREATE_TICKET JSON
    AI-->>UI: JSON {create_ticket: true, ticket_data: {...}}
    
    UI->>API: POST /api/v1/tickets/external-create
    API->>DB: Lookup/Create User & Match Category "Jaringan & Server"
    API->>DB: Save Ticket (TCK-2026-xxxx) & Dispatch to PIC Online
    DB-->>API: Ticket Created
    API-->>UI: Response Success + Ticket Number
    UI-->>User: Tampilkan Nomor Tiket & Link Cek Status
```

---

## 7. 🔌 Dokumentasi Endpoints API

### 1. Chatbot Live AI Engine
- **Endpoint**: `POST /api/v1/chatbot/chat`
- **Headers**: `Content-Type: application/json`

**Request Body JSON:**
```json
{
  "message": "Wifi terputus di Gedung Utama Lantai 3",
  "history": [
    { "sender": "user", "text": "Halo" },
    { "sender": "bot", "text": "Halo! Ada yang bisa dibantu?" }
  ]
}
```

**Response Success JSON (Troubleshooting Phase):**
```json
{
  "success": true,
  "reply": "Cobalah mematikan dan menyalakan kembali Wi-Fi perangkat Anda. Jika masih bermasalah, boleh infokan Nama Pelapor dan Nama Aplikasi yang terganggu?",
  "create_ticket": false,
  "ticket_data": null
}
```

**Response Success JSON (Auto Create Trigger Phase):**
```json
{
  "success": true,
  "reply": "Baik Budi, data laporan Anda telah lengkap. Saya buatkan tiket sekarang...",
  "create_ticket": true,
  "ticket_data": {
    "nama_pelapor": "Budi",
    "app_name": "Portal MBKM",
    "kategori_nama": "Jaringan & Server",
    "gedung": "Gedung Utama",
    "lantai": "Lantai 3",
    "description": "Kendala Wi-Fi terputus di meja kerja."
  }
}
```

---

### 2. External Create Ticket API
- **Endpoint**: `POST /api/v1/tickets/external-create`
- **Headers**: `Content-Type: application/json`

**Request Body JSON:**
```json
{
  "nama_pelapor": "Budi Santoso",
  "email_pelapor": "budi@example.com",
  "app_name": "Portal MBKM",
  "kategori_nama": "Jaringan & Server",
  "gedung": "Gedung Utama (Kantor Pusat)",
  "lantai": "Lantai 3",
  "description": "User gagal terhubung ke jaringan internal server.",
  "priority": "medium"
}
```

**Response Success JSON (200 OK):**
```json
{
  "success": true,
  "message": "Tiket berhasil dibuat via API Chatbot Layanan!",
  "data": {
    "ticket_number": "TCK-2026-0012",
    "pelapor": "Budi Santoso",
    "app": "Portal MBKM",
    "category": "Jaringan & Server",
    "gedung": "Gedung Utama (Kantor Pusat)",
    "lantai": "Lantai 3",
    "assigned_pic": "Andi Support",
    "status": "OPEN",
    "created_at": "2026-10-08 13:15:00"
  }
}
```

---

## 8. ⚙️ Panduan Instalasi & Konfigurasi .env

### Persyaratan Sistem:
- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 8.0 / MariaDB >= 10.4
- Extension PHP: `pdo`, `mbstring`, `openssl`, `curl`, `json`

### Langkah-Langkah Installation:

1. **Clone / Buka Repository Workspace**:
   ```bash
   cd "AplikasiTicketing"
   ```

2. **Install Depedensi Composer**:
   ```bash
   composer install
   ```

3. **Konfigurasi File Environment `.env`**:
   Salin `.env.example` menjadi `.env` dan atur variabel kunci berikut:
   ```env
   APP_NAME="Aplikasi Ticketing"
   APP_ENV=local
   APP_KEY=base64:...
   APP_URL=http://localhost:8000

   # KONEKSI DATABASE
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_aplikasi_ticketing
   DB_USERNAME=root
   DB_PASSWORD=

   # KONFIGURASI AI CHATBOT ENGINE
   AI_CHATBOT_PROVIDER=gemini # 'gemini' atau 'openai'
   GEMINI_API_KEY=sk_...your_gemini_api_key_here...
   OPENAI_API_KEY=sk_...your_openai_api_key_here...
   ```

4. **Jalankan Migrasi & Database Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser melalui URL: `http://127.0.0.1:8000`

---

## 9. 🎭 Panduan Demo & Skenario Pengujian

### Skenario 1: Pelaporan Kendala Mandiri (Publik)
1. Buka `http://127.0.0.1:8000`.
2. Klik tab **Buat Tiket**.
3. Isi data: Nama Pelapor, Pilih Aplikasi, Kategori, Lokasi Gedung/Lantai, dan Deskripsi.
4. Klik **Kirim Laporan**.
5. Catat Nomor Tiket yang muncul (contoh: `TCK-2026-0005`).
6. Pindah ke tab **Cek Status**, masukkan Nomor Tiket tersebut untuk melihat status penanganan.

### Skenario 2: Simulasi Penanganan AI Chatbot Support
1. Klik tab **🤖 Chatbot AI Support**.
2. Ketik pesan awal: *"Sistem Payroll saya bermasalah tidak bisa unduh slip gaji"*.
3. Perhatikan balasan AI yang memberikan petunjuk *troubleshooting* (Tahap 1).
4. Balas: *"Sudah dicoba tapi masih gagal. Tolong buatkan tiket. Nama saya Herman, Gedung 2 lantai 7."*
5. AI akan memproses data dan menerbitkannya menjadi tiket resmi via REST API (Tahap 3).
6. Nomor Tiket akan ditampilkan secara interaktif lengkap dengan tombol **Cek Status Tiket Ini**.

### Skenario 3: Login PIC & Accept Task (Auto-Dispatch)
1. Login sebagai PIC/Admin di `http://127.0.0.1:8000/login`.
2. Aktifkan status **Online** pada toggle profil header.
3. Buka Dashboard Admin. Tiket baru dari pelapor/AI akan masuk di **Broadcast Pool / Tiket Masuk**.
4. Klik tombol **Accept Task / Claim Task**.
5. Ubah status tiket menjadi `IN_PROGRESS` atau `RESOLVED` dan berikan balasan solusi pada thread diskusi.

---

> 💡 **Dokumentasi ini disusun sebagai acuan teknis, panduan pengujian, dan materi presentasi/demonstrasi sistem.**

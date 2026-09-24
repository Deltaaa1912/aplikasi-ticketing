<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\KnowledgeArticle;
use Illuminate\Support\Str;

$admin = User::where('role', 'admin')->first() ?? User::first();
if (!$admin) {
    echo "No admin user found.\n";
    exit(1);
}

$samples = [
    [
        'title' => 'Struktur Tim TI & Matrix Contact Officer / PIC Sub-Sistem 2026',
        'jenis_bank_data' => 'sdm',
        'summary' => 'Daftar personel TI, bidang keahlian, nomor kontak darurat (on-call), dan pembagian penanganan aplikasi.',
        'content' => "### BANK DATA SDM TI 2026\n\n1. Tim Infrastructure & Network:\n- Ahmad Dahlan (Sr. Network Eng) - ext 401\n- Budi Santoso (SysAdmin Server) - ext 402\n\n2. Tim Software & Database:\n- Rahmat Hidayat (Lead Dev) - ext 403\n- Dewi Lestari (DBA & Integration) - ext 404\n\n3. Contact Center On-Call 24/7:\n- Duty Officer: 0812-9988-7766",
        'tags' => 'SDM, PIC, Contact, Tim TI, Struktur',
        'status' => 'published',
    ],
    [
        'title' => 'Inventaris Topologi Server, Data Center & Network Core Router',
        'jenis_bank_data' => 'infrastruktur',
        'summary' => 'Spesifikasi fisik server, IP address management (IPAM), VLAN subnetting, dan lokasi rak data center.',
        'content' => "### BANK DATA INFRASTRUKTUR TI\n\n- Primary Data Center: Lantai 3 Ruang DC-A\n- Main Firewall: FortiGate 200F (HA Active-Passive)\n- Core Switch: Cisco Catalyst 9300 (24 Port SFP+)\n- Server Node 1: Dell PowerEdge R750 (64 Cores, 256GB RAM, IP: 192.168.10.11)\n- Backup Server: Synology NAS RackStation RS3621 (48TB Storage)",
        'tags' => 'Server, Network, Data Center, IPAM, Hardware',
        'status' => 'published',
    ],
    [
        'title' => 'Daftar Lisensi Software, API Services & Database Master Schema',
        'jenis_bank_data' => 'software',
        'summary' => 'Katalog lisensi software aktif, repository Git, environment endpoint API, dan relasi tabel database utama.',
        'content' => "### BANK DATA SOFTWARE TI\n\n1. Lisensi Software & OS:\n- Windows Server 2022 Datacenter\n- VMware vSphere 7.0 Enterprise Plus (Expired: Dec 2027)\n\n2. Service & API Endpoint:\n- Auth SSO Service: https://sso.internal.local/api/v1\n- Ticketing Integration API: https://ticket.internal.local/api/v2\n\n3. Database Postgres Cluster: Port 5432 (Master-Replica)",
        'tags' => 'Software, License, API, Database, Schema',
        'status' => 'published',
    ],
    [
        'title' => 'SOP Penanganan Insiden Keamanan Cyber & Standard Maintenance TI',
        'jenis_bank_data' => 'dokumentasi',
        'summary' => 'Standard Operating Procedure (SOP) resmi untuk jadwal maintenance rutin, mitigasi insiden cyber, dan backup recovery.',
        'content' => "### DOKUMENTASI & SOP TI\n\n- SOP-TI-001: Prosedur Backup & Restore Database (Setiap Hari Pukul 01:00 WIB)\n- SOP-TI-002: Penanganan Insiden DDoS & Ransomware Mitigation\n- SOP-TI-003: Pengajuan Akses Hak User Baru & Deprovisioning Karyawan Offboarding\n- Schedule Maintenance Window: Setiap Sabtu Minggu ke-2 Pukul 23:00 - 03:00 WIB",
        'tags' => 'SOP, Maintenance, Security, Cyber, Policy',
        'status' => 'published',
    ],
];

foreach ($samples as $s) {
    $slug = Str::slug($s['title']);
    KnowledgeArticle::updateOrCreate(
        ['slug' => $slug],
        array_merge($s, [
            'user_id' => $admin->id,
            'views_count' => rand(15, 120),
            'helpful_count' => rand(5, 40),
            'created_by' => $admin->id,
        ])
    );
}

echo "Sample Bank Data TI seeded successfully!\n";

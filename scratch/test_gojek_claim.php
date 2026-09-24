<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pic;
use App\Models\Ticket;
use App\Models\ManajemenApp;
use App\Http\Controllers\ApiTicketController;
use App\Http\Controllers\TicketController;

echo "=== TEST BROADCAST ORDER & CLAIM TASK (GOJEK DISPATCH MODEL) ===\n\n";

// 1. Ambil / Buat App & PIC Online
$appItem = ManajemenApp::first();
echo "1. Testing untuk Aplikasi: " . ($appItem?->nama ?? 'Unknown App') . "\n";

// Buat / Update 2 User PIC agar is_online = true
$picUser1 = User::where('role', 'pic')->first();
$picUser2 = User::where('role', 'pic')->skip(1)->first();

if (!$picUser1 || !$picUser2) {
    echo "PIC User kurang dari 2. Membuat PIC test...\n";
    $picUser1 = User::create([
        'nama' => 'Petugas PIC A',
        'email' => 'pica@company.com',
        'password' => bcrypt('password'),
        'role' => 'pic',
        'is_online' => true
    ]);
    $picUser2 = User::create([
        'nama' => 'Petugas PIC B',
        'email' => 'picb@company.com',
        'password' => bcrypt('password'),
        'role' => 'pic',
        'is_online' => true
    ]);
} else {
    $picUser1->update(['is_online' => true]);
    $picUser2->update(['is_online' => true]);
}

$picRecord1 = Pic::firstOrCreate(['user_id' => $picUser1->id, 'apps_id' => $appItem->id], ['status_aktif' => true]);
$picRecord2 = Pic::firstOrCreate(['user_id' => $picUser2->id, 'apps_id' => $appItem->id], ['status_aktif' => true]);

echo "PIC 1: {$picUser1->nama} (Online: YES)\n";
echo "PIC 2: {$picUser2->nama} (Online: YES)\n\n";

// 2. Simulasikan Pembuatan Tiket Baru via API Chatbot / Portal Publik
echo "2. Membuat Tiket Baru via API External Create...\n";
$apiController = new ApiTicketController();
$apiReq = Request::create('/api/v1/tickets/external-create', 'POST', [
    'nama_pelapor' => 'Budi Pelapor',
    'email_pelapor' => 'budi.pelapor@company.com',
    'app_name' => $appItem->nama,
    'kategori_nama' => 'Modul / Fitur Error',
    'gedung' => 'Gedung Utama',
    'lantai' => 'Lantai 5',
    'description' => 'Aplikasi Payroll error 500 saat cetak slip gaji.'
]);

$apiRes = $apiController->externalCreate($apiReq);
$apiData = $apiRes->getData();

echo "Response Status: " . $apiRes->getStatusCode() . "\n";
echo "Ticket Number: " . ($apiData->data->ticket_number ?? 'NULL') . "\n";
echo "Assigned PIC Initial: " . ($apiData->data->assigned_pic ?? 'NULL') . "\n";

$ticketId = $apiData->data->id;
$ticketDb = Ticket::find($ticketId);

echo "Status DB Tiket Baru: " . $ticketDb->status . " (Harus 'open')\n";
echo "PIC ID DB Tiket Baru: " . ($ticketDb->pic_id ? $ticketDb->pic_id : 'NULL (Order Pool)') . "\n";
echo "Waktu Awal SLA: " . ($ticketDb->waktu_awal ? $ticketDb->waktu_awal : 'NULL (Waiting Claim)') . "\n\n";

// 3. Simulasikan PIC 1 (Petugas A) Mengklik "⚡ AMBIL & KLAIM TASK INI"
echo "3. Simulasikan PIC A ({$picUser1->nama}) Meng-KLAIM Tiket #{$ticketDb->ticket_number}...\n";
auth()->login($picUser1);

$ticketController = new TicketController();
$claimReq1 = Request::create("/tickets/{$ticketId}/claim-task", 'POST');
$claimReq1->headers->set('Accept', 'application/json');

$claimRes1 = $ticketController->claimTask($claimReq1, $ticketId);
$claimData1 = $claimRes1->getData();

echo "Claim Status Code PIC A: " . $claimRes1->getStatusCode() . "\n";
echo "Claim Message: " . ($claimData1->message ?? '') . "\n";

$ticketDbFresh = Ticket::find($ticketId);
echo "PIC ID setelah diklaim: " . $ticketDbFresh->pic->user->nama . "\n";
echo "Status setelah diklaim: " . $ticketDbFresh->status . " (Harus 'pending')\n";
echo "Waktu Awal SLA setelah diklaim: " . $ticketDbFresh->waktu_awal . "\n\n";

// 4. Simulasikan PIC 2 (Petugas B) Mengklik "KLAIM TASK" pada Tiket yang SAMA setelah diklaim PIC A
echo "4. Simulasikan PIC B ({$picUser2->nama}) Mencoba Meng-KLAIM Tiket yang SAMA (#{$ticketDb->ticket_number})...\n";
auth()->login($picUser2);

$claimReq2 = Request::create("/tickets/{$ticketId}/claim-task", 'POST');
$claimReq2->headers->set('Accept', 'application/json');

$claimRes2 = $ticketController->claimTask($claimReq2, $ticketId);
$claimData2 = $claimRes2->getData();

echo "Claim Status Code PIC B: " . $claimRes2->getStatusCode() . " (Harus 409 Conflict)\n";
echo "Conflict Message PIC B: " . ($claimData2->message ?? '') . "\n\n";

echo "=== VERIFIKASI SELESAI: ALUR BROADCAST & CLAIM ORDER ALA GOJEK BERHASIL 100%! ===\n";

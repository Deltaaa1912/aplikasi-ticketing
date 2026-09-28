<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TroubleCategory;
use App\Models\ManajemenApp;
use App\Models\Feature;
use App\Models\Pic;
use App\Models\User;
use App\Models\SlaPolicy;
use App\Models\TicketStatusHistory;
use App\Models\TicketAssignmentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApiTicketController extends Controller
{
    /**
     * Endpoint API External Create Ticket (Menerima parameter dari Chatbot / Apps Layanan)
     * POST /api/v1/tickets/external-create
     */
    public function externalCreate(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'nullable|string|max:255',
            'email_pelapor' => 'nullable|email|max:255',
            'apps_id' => 'nullable|string',
            'app_name' => 'nullable|string',
            'trouble_category_id' => 'nullable|string',
            'kategori_nama' => 'nullable|string',
            'feature_id' => 'nullable|string',
            'fitur_nama' => 'nullable|string',
            'gedung' => 'nullable|string|max:255',
            'lantai' => 'nullable|string|max:255',
            'description' => 'required|string',
            'priority' => 'nullable|in:low,medium,high,urgent',
        ]);

        // 1. CARI ATAU BUAT AKUN PELAPOR
        $namaPelapor = trim($validated['nama_pelapor'] ?? 'Pelapor Chatbot');
        $emailPelapor = !empty($validated['email_pelapor']) ? trim($validated['email_pelapor']) : null;

        $user = null;
        if ($emailPelapor) {
            $user = User::where('email', $emailPelapor)->first();
        }
        if (!$user && $namaPelapor) {
            $user = User::where('nama', 'LIKE', $namaPelapor)->first();
        }
        if (!$user) {
            $user = User::create([
                'nama' => $namaPelapor,
                'email' => $emailPelapor,
                'password' => \Illuminate\Support\Facades\Hash::make(Str::random(32)),
                'role' => 'user',
            ]);
        }

        // 2. PETAKAN APLIKASI (INTEGRASI MASTER DATA)
        $app = null;
        if (!empty($validated['apps_id'])) {
            $app = ManajemenApp::find($validated['apps_id']);
        }
        if (!$app && !empty($validated['app_name'])) {
            $appNameInput = trim($validated['app_name']);
            $app = ManajemenApp::where('nama', 'LIKE', "%{$appNameInput}%")->first();
        }
        if (!$app) {
            // Jika aplikasi tidak ditemukan di Master Data, petakan ke 'Lainnya / Umum'
            $app = ManajemenApp::where('nama', 'LIKE', '%Lainnya%')
                ->orWhere('nama', 'LIKE', '%Umum%')
                ->first() 
                ?? ManajemenApp::where('status_aktif', true)->first() 
                ?? ManajemenApp::first();
        }

        // 3. PETAKAN KATEGORI TROUBLE (INTEGRASI MASTER DATA)
        $category = null;
        if (!empty($validated['trouble_category_id'])) {
            $category = TroubleCategory::find($validated['trouble_category_id']);
        }
        if (!$category && !empty($validated['kategori_nama'])) {
            $catNameInput = trim($validated['kategori_nama']);
            $category = TroubleCategory::where('nama', 'LIKE', "%{$catNameInput}%")->first();
        }
        if (!$category) {
            // Jika kategori kendala tidak ditemukan di Master Data, petakan ke 'Lainnya'
            $category = TroubleCategory::where('nama', 'LIKE', '%Lainnya%')
                ->orWhere('nama', 'LIKE', '%Umum%')
                ->first() 
                ?? TroubleCategory::where('status_aktif', true)->first() 
                ?? TroubleCategory::first();
        }

        // 4. PETAKAN FITUR (OPSIONAL)
        $feature = null;
        if (!empty($validated['feature_id'])) {
            $feature = Feature::find($validated['feature_id']);
        }
        if (!$feature && !empty($validated['fitur_nama']) && $app) {
            $fiturInput = trim($validated['fitur_nama']);
            $feature = Feature::where('apps_id', $app->id)->where('feature', 'LIKE', "%{$fiturInput}%")->first();
        }

        // 5. ANALISA AWAL PRIORITAS & SLA POLICY
        $priority = $validated['priority'] ?? $category?->default_priority ?? 'medium';
        $slaPolicy = SlaPolicy::where('priority', $priority)->first();

        // 6. IDENTIFIKASI PETUGAS PIC ONLINE UNTUK BROADCAST ORDER DISPATCH (ALA GOJEK)
        $onlineCandidatePics = Pic::where('status_aktif', true)
            ->where(function($q) use ($app) {
                if ($app) {
                    $q->where('apps_id', $app->id)->orWhereNull('apps_id');
                }
            })
            ->whereHas('user', function($u) {
                $u->where('is_online', true);
            })
            ->with('user')
            ->get();

        $onlineCount = $onlineCandidatePics->count();
        $onlinePicNames = $onlineCandidatePics->map(fn($p) => $p->user?->nama)->filter()->implode(', ');

        // 7. GENERATE NOMOR TIKET (TCK-YEAR-XXXX)
        $year = date('Y');
        $latestTicket = Ticket::withTrashed()
            ->where('ticket_number', 'like', "TCK-{$year}-%")
            ->orderByRaw("CAST(SUBSTRING_INDEX(ticket_number, '-', -1) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($latestTicket) {
            $lastNumber = (int) substr($latestTicket->ticket_number, strrpos($latestTicket->ticket_number, '-') + 1);
            $nextNumber = $lastNumber + 1;
        }

        do {
            $ticketNumber = 'TCK-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = Ticket::withTrashed()->where('ticket_number', $ticketNumber)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        // 8. OLAHKAN GEDUNG & LANTAI SECARA PINTAR (EKSTRAKSI ANGKA LANTAI)
        $gedungRaw = !empty($validated['gedung']) ? trim($validated['gedung']) : 'Gedung Utama';
        $lantaiRaw = !empty($validated['lantai']) ? trim($validated['lantai']) : null;

        $finalLantai = 'Lantai 1';
        if ($lantaiRaw && preg_match('/(?:lantai|lt\.?)\s*(\d+)|^\s*(\d+)\s*$/i', $lantaiRaw, $matches)) {
            $num = !empty($matches[1]) ? $matches[1] : $matches[2];
            $finalLantai = 'Lantai ' . $num;
        } elseif ($lantaiRaw && strtolower($lantaiRaw) !== 'lantai 1') {
            $finalLantai = Str::startsWith(strtolower($lantaiRaw), 'lantai') ? ucfirst($lantaiRaw) : 'Lantai ' . $lantaiRaw;
        } elseif (preg_match('/(?:lantai|lt\.?)\s*(\d+)/i', $gedungRaw, $matches)) {
            $finalLantai = 'Lantai ' . $matches[1];
        }

        // 9. SIMPAN TIKET BARU DENGAN STATUS 'OPEN' DAN PIC_ID = NULL (BROADCAST ORDER POOL)
        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $user->id,
            'pic_id' => null, // NULL = Unassigned Broadcast Order Pool (Siap diklaim oleh PIC online)
            'trouble_category_id' => $category?->id,
            'apps_id' => $app?->id,
            'feature_id' => $feature?->id,
            'gedung' => $gedungRaw,
            'lantai' => $finalLantai,
            'sla_policy_id' => $slaPolicy?->id,
            'priority' => $priority,
            'description' => $validated['description'],
            'kanal_pelaporan' => 'chatbot_ai',
            'status' => 'open',
            'waktu_awal' => null, // SLA Timer aktif saat PIC pertama kali melakukan Claim Task
        ]);

        // 9. RIWAYAT STATUS & ASSIGNMENT LOG (BROADCAST LOG)
        $broadcastNote = $onlineCount > 0
            ? "Tiket otomatis di-broadcast ke {$onlineCount} PIC Online ({$onlinePicNames}) via Order Pool Helpdesk."
            : "Tiket dimasukkan ke Broadcast Order Pool (Belum ada PIC online saat ini).";

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'old_status' => null,
            'new_status' => 'open',
            'changed_by' => $user->id,
            'note' => $broadcastNote,
            'created_at' => Carbon::now(),
        ]);

        $freshTicket = $ticket->fresh(['user', 'pic.user', 'app', 'category', 'feature', 'slaPolicy']);

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil dibuat via API Chatbot Layanan.',
            'data' => [
                'ticket_number' => $freshTicket->ticket_number,
                'id' => $freshTicket->id,
                'status' => $freshTicket->status,
                'pelapor' => $freshTicket->user?->nama,
                'email_pelapor' => $freshTicket->user?->email,
                'app' => $freshTicket->app?->nama,
                'category' => $freshTicket->category?->nama,
                'feature' => $freshTicket->feature?->feature ?? 'Umum',
                'priority' => $freshTicket->priority,
                'assigned_pic' => $freshTicket->pic?->user?->nama ?? 'Belum ada PIC',
                'gedung' => $freshTicket->gedung,
                'lantai' => $freshTicket->lantai,
                'created_at' => $freshTicket->created_at->format('Y-m-d H:i:s'),
                'need_pic_acceptance' => true,
            ]
        ], 201);
    }
}

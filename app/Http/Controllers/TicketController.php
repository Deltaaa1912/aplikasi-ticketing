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

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'pic.user', 'app', 'category', 'feature', 'slaPolicy', 'feedback']);

        if ($request->filled('status') && $request->status !== 'Semua status') {
            $query->where('status', strtolower($request->status));
        }

        if ($request->filled('priority') && $request->priority !== 'Semua prioritas') {
            $query->where('priority', strtolower($request->priority));
        }

        if ($request->filled('app_id')) {
            $query->where('apps_id', $request->app_id);
        }

        // PENCARIAN : Nomor Tiket, Nama Aplikasi, Nama Fitur, Kategori, Pelapor, PIC, Deskripsi, Status, Prioritas
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('app', function($a) use ($search) {
                      $a->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('category', function($c) use ($search) {
                      $c->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('feature', function($f) use ($search) {
                      $f->where('feature', 'like', "%{$search}%");
                  })
                  ->orWhereHas('pic.user', function($pu) use ($search) {
                      $pu->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // PENGURUTAN HIRARKI BERDASARKAN ROLE:
        if (auth()->user()?->role === 'supervisi') {
            // Role Supervisi: Utamakan tiket berstatus 'resolved' dan 'unresolved' di paling atas list
            $query->orderByRaw("
                CASE 
                    WHEN status = 'resolved' THEN 0
                    WHEN status = 'unresolved' THEN 1
                    WHEN status = 'closed' THEN 3
                    ELSE 2
                END
            ");
        } elseif (auth()->user()?->role === 'pic') {
            $userPicIds = Pic::where('user_id', auth()->id())->pluck('id')->toArray();
            if (!empty($userPicIds)) {
                $escapedIds = implode("','", array_map('addslashes', $userPicIds));
                $query->orderByRaw("
                    CASE 
                        WHEN pic_id IN ('{$escapedIds}') AND status != 'closed' THEN 0
                        WHEN pic_id IN ('{$escapedIds}') AND status = 'closed' THEN 1
                        ELSE 2
                    END
                ");
            } else {
                $query->orderByRaw("CASE WHEN status = 'closed' THEN 1 ELSE 0 END");
            }
        } else {
            $query->orderByRaw("CASE WHEN status = 'closed' THEN 1 ELSE 0 END");
        }

        // PENGURUTAN (SORTING): Terbaru / Terlama / Prioritas
        $sort = $request->get('sort', 'latest');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'priority_desc') {
            $query->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')");
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $tickets = $query->paginate(10)->withQueryString();
        $apps = ManajemenApp::all();
        $categories = TroubleCategory::all();
        $features = Feature::all();
        $pics = Pic::with(['user', 'app'])->where('status_aktif', true)->get();
        $users = User::all();
        $userAssignedAppIds = [];
        if (auth()->user()?->role === 'pic') {
            $userAssignedAppIds = Pic::where('user_id', auth()->id())
                ->where('status_aktif', true)
                ->pluck('apps_id')
                ->filter()
                ->map(fn($id) => (string)$id)
                ->toArray();
        }

        $resolvedCount = Ticket::where('status', 'resolved')->count();

        // BROADCAST ORDER POOL (TICKET OPEN DENGAN PIC_ID = NULL ALA GOJEK DISPATCH)
        $broadcastPoolQuery = Ticket::with(['user', 'app', 'category', 'feature', 'slaPolicy'])
            ->whereNull('pic_id')
            ->where('status', 'open');

        if (auth()->user()?->role === 'pic') {
            if (!empty($userAssignedAppIds)) {
                $broadcastPoolQuery->where(function($q) use ($userAssignedAppIds) {
                    $q->whereIn('apps_id', $userAssignedAppIds)->orWhereNull('apps_id');
                });
            }
        }

        $broadcastTickets = $broadcastPoolQuery->orderBy('created_at', 'desc')->get();
        $broadcastCount = $broadcastTickets->count();

        return view('tickets.index', compact('tickets', 'apps', 'categories', 'features', 'pics', 'users', 'userAssignedAppIds', 'resolvedCount', 'broadcastTickets', 'broadcastCount'));
    }

    public function show(Request $request, $id)
    {
        $ticket = Ticket::with(['user', 'pic.user', 'app', 'category', 'feature', 'slaPolicy', 'feedback', 'statusHistories.user'])
            ->where('id', $id)
            ->orWhere('ticket_number', $id)
            ->first();

        if (!$ticket) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Tiket tidak ditemukan.'], 404);
            }
            return redirect()->route('tickets.index')->with('error', 'Tiket tidak ditemukan.');
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'ticket' => $ticket
            ]);
        }

        return redirect()->route('tickets.index', ['open_workspace' => $ticket->ticket_number]);
    }

    public function store(Request $request)
    {
        if (auth()->user()?->role !== 'admin') {
            return redirect()->back()->with('error', 'Akses Ditolak! Hanya Admin yang diizinkan untuk membuat tiket baru.');
        }

        $validated = $request->validate([
            'user_id' => 'nullable|uuid|exists:users,id',
            'nama_pelapor' => 'nullable|string|max:255',
            'apps_id' => 'required|uuid',
            'trouble_category_id' => 'required|uuid',
            'feature_id' => 'nullable|uuid',
            'gedung' => 'required|string|max:255',
            'lantai' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high,urgent',
            'pic_id' => 'nullable|uuid',
            'description' => 'required|string',
        ]);

        $userId = $validated['user_id'] ?? null;
        if (!$userId) {
            $namaInput = trim($request->input('nama_pelapor') ?? '');
            if ($namaInput === '') {
                return redirect()->back()->withInput()->with('error', 'Nama Pelapor / User wajib diisi!');
            }
            $existingUser = \App\Models\User::where('nama', 'LIKE', $namaInput)->first();
            if (!$existingUser) {
                $existingUser = \App\Models\User::create([
                    'nama' => $namaInput,
                    'email' => null,
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(32)),
                    'role' => 'user',
                ]);
            }
            $userId = $existingUser->id;
        }

        $slaPolicy = SlaPolicy::where('priority', $validated['priority'])->first();
        
        // Tentukan PIC: Jika manual dipilih gunakan pic_id, jika tidak cari PIC otomatis untuk aplikasi tersebut
        $selectedPicId = !empty($validated['pic_id']) ? $validated['pic_id'] : null;
        $assignmentMethod = 'manual';

        if (!$selectedPicId) {
            // Otomatis cari PIC aktif pada aplikasi ini yang belum ada tugas (0) atau baru 1 tugas aktif (< 2).
            // Jika PIC sudah memegang 2 tiket atau lebih, alihkan otomatis ke PIC lain pada aplikasi yang sama.
            $availablePics = Pic::where('status_aktif', true)
                ->where(function($q) use ($validated) {
                    $q->where('apps_id', $validated['apps_id'])
                      ->orWhereNull('apps_id');
                })
                ->withCount(['tickets as active_tickets_count' => function ($q) {
                    $q->whereNotIn('status', ['closed', 'resolved']);
                }])
                ->orderBy('active_tickets_count', 'asc')
                ->get();

            // Utamakan PIC yang beban tiket aktifnya 0 atau 1 (< 2)
            $autoPic = $availablePics->first(fn($p) => $p->active_tickets_count < 2);

            // Fallback: Jika semua PIC sudah memegang >= 2 tiket, alihkan ke PIC dengan tiket aktif tersedikit
            if (!$autoPic) {
                $autoPic = $availablePics->first();
            }

            $selectedPicId = $autoPic?->id;
            $assignmentMethod = 'otomatis';
        }

        $ticketNumber = ManajemenApp::generateTicketNumber($validated['apps_id']);

        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $userId,
            'pic_id' => $selectedPicId,
            'trouble_category_id' => $validated['trouble_category_id'],
            'apps_id' => $validated['apps_id'],
            'feature_id' => $validated['feature_id'] ?? null,
            'gedung' => $validated['gedung'] ?? null,
            'lantai' => $validated['lantai'] ?? null,
            'sla_policy_id' => $slaPolicy?->id,
            'priority' => $validated['priority'],
            'description' => $validated['description'],
            'kanal_pelaporan' => 'internal_desk',
            'status' => 'open',
            'waktu_awal' => Carbon::now(),
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'old_status' => null,
            'new_status' => 'open',
            'changed_by' => $userId,
            'note' => 'Tiket baru dibuat',
            'created_at' => Carbon::now(),
        ]);

        if ($selectedPicId) {
            TicketAssignmentLog::create([
                'ticket_id' => $ticket->id,
                'assigned_to' => $selectedPicId,
                'method' => $assignmentMethod,
                'created_at' => Carbon::now(),
            ]);
        }

        return redirect()->back()->with('success', "Tiket {$ticketNumber} berhasil disimpan!");
    }

    /**
     * Klaim Task dari Broadcast Order Pool (Model Gojek / Grab Dispatch - First-Come First-Served)
     */
    public function claimTask(Request $request, $id)
    {
        $user = auth()->user();

        if ($user?->role !== 'pic' && $user?->role !== 'admin' && $user?->role !== 'supervisi') {
            $msg = 'Akses Ditolak! Hanya petugas PIC / Admin yang diizinkan meng-klaim tugas.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->back()->with('error', $msg);
        }

        try {
            $result = \DB::transaction(function () use ($id, $user) {
                // Lock row for update to prevent race conditions / double claiming
                $ticket = Ticket::where('id', $id)->lockForUpdate()->first();

                if (!$ticket) {
                    return ['success' => false, 'code' => 404, 'message' => 'Tiket tidak ditemukan.'];
                }

                if (!empty($ticket->pic_id) || $ticket->status !== 'open') {
                    $claimedByName = $ticket->pic?->user?->nama ?? 'petugas lain';
                    return [
                        'success' => false,
                        'code' => 409,
                        'message' => "Waduh, tiket #{$ticket->ticket_number} ini baru saja diambil & diklaim oleh PIC {$claimedByName}!"
                    ];
                }

                // Cari Pic ID pengguna ini yang sesuai dengan aplikasi tiket ini
                $picRecord = Pic::where('user_id', $user->id)
                    ->where('status_aktif', true)
                    ->where(function ($q) use ($ticket) {
                        $q->where('apps_id', $ticket->apps_id)->orWhereNull('apps_id');
                    })
                    ->first();

                if (!$picRecord && $user->role === 'pic') {
                    return ['success' => false, 'code' => 403, 'message' => 'Akses Ditolak! Anda tidak terdaftar sebagai PIC untuk aplikasi tiket ini, sehingga tidak dapat melakukan Claim Task.'];
                }

                if (!$picRecord) {
                    $picRecord = Pic::where('user_id', $user->id)->first();
                }

                $picIdToAssign = $picRecord?->id;

                // Lock & Assign
                $oldStatus = $ticket->status;
                $ticket->pic_id = $picIdToAssign;
                $ticket->status = 'pending';
                $ticket->waktu_awal = Carbon::now();
                $ticket->save();

                TicketStatusHistory::create([
                    'ticket_id' => $ticket->id,
                    'old_status' => $oldStatus,
                    'new_status' => 'pending',
                    'changed_by' => $user->id,
                    'note' => "Petugas {$user->nama} meng-klaim & mengambil task dari Broadcast Order Pool. Jam SLA resmi aktif.",
                    'created_at' => Carbon::now(),
                ]);

                if ($picIdToAssign) {
                    TicketAssignmentLog::create([
                        'ticket_id' => $ticket->id,
                        'assigned_to' => $picIdToAssign,
                        'method' => 'otomatis',
                        'created_at' => Carbon::now(),
                    ]);
                }

                return [
                    'success' => true,
                    'message' => "🎉 Berhasil! Anda resmi mengambil & meng-klaim Tiket #{$ticket->ticket_number}. Timer SLA mulai berjalan!",
                    'ticket' => $ticket->fresh(['user', 'pic.user', 'app', 'category', 'feature', 'slaPolicy', 'feedback', 'statusHistories.user'])
                ];
            });

            if (!$result['success']) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json($result, $result['code'] ?? 400);
                }
                return redirect()->back()->with('error', $result['message']);
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json($result);
            }

            return redirect()->back()->with('success', $result['message']);

        } catch (\Exception $e) {
            \Log::error('Claim task error: ' . $e->getMessage());
            $msg = 'Terjadi kesalahan sistem saat meng-klaim tiket.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            return redirect()->back()->with('error', $msg);
        }
    }

    /**
     * Endpoint API untuk memuat Broadcast Order Pool tiket unassigned
     */
    public function broadcastPool(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $query = Ticket::with(['user', 'app', 'category', 'feature', 'slaPolicy'])
            ->whereNull('pic_id')
            ->where('status', 'open');

        if ($user->role === 'pic') {
            $myAppIds = Pic::where('user_id', $user->id)
                ->where('status_aktif', true)
                ->pluck('apps_id')
                ->filter()
                ->toArray();

            if (!empty($myAppIds)) {
                $query->where(function ($q) use ($myAppIds) {
                    $q->whereIn('apps_id', $myAppIds)->orWhereNull('apps_id');
                });
            }
        }

        $broadcastTickets = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'count' => $broadcastTickets->count(),
            'tickets' => $broadcastTickets
        ]);
    }

    /**
     * Konfirmasi Penerimaan Tugas (Accept Task) oleh PIC
     */
    public function acceptTask(Request $request, $id)
    {
        $user = auth()->user();
        $ticket = Ticket::findOrFail($id);

        if ($user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;
            if (!$isMyTicket) {
                $msg = 'Akses Ditolak! Anda hanya dapat mengonfirmasi tiket yang ditugaskan kepada Anda.';
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->back()->with('error', $msg);
            }
        }

        $oldStatus = $ticket->status;
        $ticket->status = 'pending';
        $ticket->waktu_awal = Carbon::now();
        $ticket->save();

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'old_status' => $oldStatus,
            'new_status' => 'pending',
            'changed_by' => auth()->id(),
            'note' => "Petugas " . ($user->nama ?? 'PIC') . " mengonfirmasi & menerima penanganan tiket ini.",
            'created_at' => Carbon::now(),
        ]);

        $updatedTicket = $ticket->fresh(['user', 'pic.user', 'app', 'category', 'feature', 'slaPolicy', 'feedback', 'statusHistories.user']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Tiket {$ticket->ticket_number} berhasil dikonfirmasi dan mulai ditangani!",
                'ticket' => $updatedTicket
            ]);
        }

        return redirect()->back()->with('success', "Tiket {$ticket->ticket_number} berhasil dikonfirmasi dan mulai ditangani!");
    }

    public function updateStatus(Request $request, $id)
    {
        $user = auth()->user();
        if ($user?->role === 'user') {
            $msg = 'Akses Ditolak! Pengguna dengan role User/Pelapor hanya memiliki hak akses untuk melihat tiket.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->back()->with('error', $msg);
        }

        $ticket = Ticket::findOrFail($id);

        if ($user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;

            if (!$isMyTicket) {
                $msg = 'Akses Ditolak! Anda hanya dapat meng-update status tiket yang ditugaskan secara langsung kepada Anda.';
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->back()->with('error', $msg);
            }

            if ($ticket->status === 'closed') {
                $msg = 'Akses Ditolak! Tiket yang sudah ditutup (Closed) tidak dapat di-update oleh PIC, kecuali dibuka kembali (Reopen) oleh Supervisi.';
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->back()->with('error', $msg);
            }

            if (in_array($request->status, ['closed', 'reopen'])) {
                $msg = 'Akses Ditolak! PIC tidak diizinkan untuk melakukan Close atau Reopen tiket.';
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->back()->with('error', $msg);
            }
        }

        if ($user?->role === 'supervisi') {
            if (!in_array(strtolower($ticket->status), ['resolved', 'unresolved'])) {
                $msg = 'Akses Ditolak! Supervisi hanya dapat meng-update status (Close/Reopen) pada tiket yang berstatus Resolved atau Unresolved.';
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->back()->with('error', $msg);
            }

            if (!in_array($request->status, ['closed', 'reopen'])) {
                $msg = 'Akses Ditolak! Role Supervisi hanya diizinkan untuk melakukan penanganan Close atau Reopen tiket.';
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->back()->with('error', $msg);
            }
        }

        $validated = $request->validate([
            'status' => 'required|in:open,pending,resolved,unresolved,escalated,closed,reopen',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'pic_id' => 'nullable|uuid',
            'note' => 'nullable|string',
        ]);

        $oldStatus = $ticket->status;
        $ticket->status = $validated['status'];

        if (!empty($validated['priority']) && $ticket->priority !== $validated['priority']) {
            $ticket->priority = $validated['priority'];
            $slaPolicy = SlaPolicy::where('priority', $validated['priority'])->first();
            if ($slaPolicy) {
                $ticket->sla_policy_id = $slaPolicy->id;
            }
        }

        if ($user?->role !== 'pic' && !empty($validated['pic_id']) && $ticket->pic_id !== $validated['pic_id']) {
            $ticket->pic_id = $validated['pic_id'];
            TicketAssignmentLog::create([
                'ticket_id' => $ticket->id,
                'assigned_to' => $validated['pic_id'],
                'method' => 'manual',
                'created_at' => Carbon::now(),
            ]);
        }

        if (in_array($validated['status'], ['resolved', 'closed'])) {
            $ticket->waktu_selesai = Carbon::now();
            if ($validated['status'] === 'closed') {
                $ticket->closed_at = Carbon::now();
                \App\Models\TicketNotification::create([
                    'ticket_id' => $ticket->id,
                    'recipient' => $ticket->user?->email ?? $ticket->user?->nama ?? 'Pelapor',
                    'channel' => 'database',
                    'event_type' => 'feedback_request',
                    'send_at' => Carbon::now(),
                    'status' => 'sent',
                ]);
            }
        } else {
            $ticket->waktu_selesai = null;
            $ticket->closed_at = null;
        }

        $ticket->save();

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'old_status' => $oldStatus,
            'new_status' => $validated['status'],
            'changed_by' => auth()->id() ?? $ticket->user_id,
            'note' => $validated['note'] ?? "Perubahan status dari {$oldStatus} ke {$validated['status']}",
            'created_at' => Carbon::now(),
        ]);

        $updatedTicket = $ticket->fresh(['user', 'pic.user', 'app', 'category', 'feature', 'slaPolicy', 'feedback', 'statusHistories.user']);

        // Kirim notifikasi email ke pelapor saat tiket berstatus Resolved atau Closed
        if (in_array($validated['status'], ['resolved', 'closed']) && $oldStatus !== $validated['status']) {
            $recipientEmail = $updatedTicket->reporter_email ?: $updatedTicket->user?->email;
            if ($recipientEmail && filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
                $mailStatus = 'sent';
                try {
                    \Illuminate\Support\Facades\Mail::to($recipientEmail)
                        ->send(new \App\Mail\TicketCompletedMail($updatedTicket, $validated['note'] ?? null));
                } catch (\Throwable $e) {
                    $mailStatus = 'failed';
                    \Illuminate\Support\Facades\Log::warning("Gagal mengirim email notifikasi tiket {$updatedTicket->ticket_number} ke {$recipientEmail}: " . $e->getMessage());
                }

                \App\Models\TicketNotification::create([
                    'ticket_id' => $updatedTicket->id,
                    'recipient' => $recipientEmail,
                    'channel' => 'mail',
                    'event_type' => 'ticket_' . $validated['status'],
                    'send_at' => Carbon::now(),
                    'status' => $mailStatus,
                ]);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Status tiket {$ticket->ticket_number} berhasil diperbarui!",
                'ticket' => $updatedTicket
            ]);
        }

        return redirect()->back()->with('success', "Status tiket {$ticket->ticket_number} berhasil diperbarui!");
    }

    public function activeList()
    {
        $user = auth()->user();
        $query = Ticket::with(['user', 'pic.user', 'app'])
            ->whereNotIn('status', ['closed']);

        $userPicIds = Pic::where('user_id', $user->id)->pluck('id')->toArray();

        if (!empty($userPicIds)) {
            $query->whereIn('pic_id', $userPicIds);
        } else {
            // Strict filter: only tickets where assigned PIC belongs to this user
            $query->whereHas('pic', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $tickets = $query->orderBy('updated_at', 'desc')->limit(20)->get();

        return response()->json([
            'success' => true,
            'tickets' => $tickets
        ]);
    }
}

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
use App\Models\Feedback;
use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PublicTicketController extends Controller
{
    public function index()
    {
        $apps = ManajemenApp::where('status_aktif', true)->orderBy('nama', 'asc')->get();
        $features = Feature::where('status_aktif', true)->orderBy('feature', 'asc')->get();
        $categories = TroubleCategory::all();
        $users = User::with('department')->where('status_aktif', true)->get();
        $portalSetting = PortalSetting::current();
        $portalAvailability = $portalSetting->evaluateAvailability();

        return view('public.ticket-create', compact('apps', 'features', 'categories', 'users', 'portalSetting', 'portalAvailability'));
    }

    public function store(Request $request)
    {
        $portalAvailability = PortalSetting::current()->evaluateAvailability();
        if (!$portalAvailability['is_open']) {
            return response()->json([
                'success' => false,
                'message' => $portalAvailability['message'],
                'availability' => $portalAvailability,
            ], 403);
        }
        $validated = $request->validate([
            'user_id' => 'nullable|uuid|exists:users,id',
            'nama_pelapor' => 'nullable|string|max:255',
            'email_pelapor' => 'nullable|email|max:255',
            'apps_id' => 'required|uuid|exists:manajemen_apps,id',
            'trouble_category_id' => 'required|uuid|exists:trouble_categories,id',
            'feature_id' => 'nullable|uuid|exists:features,id',
            'gedung' => 'required|string|max:255',
            'lantai' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $reporterEmail = trim((string)($validated['email_pelapor'] ?? '')) ?: null;

        $userId = $validated['user_id'] ?? null;
        if ($userId) {
            $selectedUser = User::find($userId);
            if ($selectedUser) {
                if (!$reporterEmail && !empty($selectedUser->email)) {
                    $reporterEmail = $selectedUser->email;
                } elseif ($reporterEmail && empty($selectedUser->email)) {
                    $emailTaken = User::withTrashed()->where('email', $reporterEmail)->where('id', '!=', $selectedUser->id)->exists();
                    if (!$emailTaken) {
                        $selectedUser->update(['email' => $reporterEmail]);
                    }
                }
            }
        } else {
            $namaInput = trim($request->input('nama_pelapor') ?? $request->input('searchPelapor') ?? 'Pelapor Umum');
            if (!$namaInput) {
                $namaInput = 'Pelapor Umum';
            }
            // Cari user berdasarkan email/nama atau buat user pelapor baru
            $user = $reporterEmail ? User::where('email', $reporterEmail)->first() : null;
            if (!$user) {
                $user = User::where('nama', 'LIKE', $namaInput)->first();
            }
            if (!$user) {
                $emailForUser = ($reporterEmail && !User::withTrashed()->where('email', $reporterEmail)->exists()) ? $reporterEmail : null;
                $user = User::create([
                    'nama' => $namaInput,
                    'email' => $emailForUser,
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(32)), // Random hash, tidak bisa login
                    'role' => 'user',
                ]);
            } elseif ($reporterEmail && empty($user->email)) {
                $emailTaken = User::withTrashed()->where('email', $reporterEmail)->where('id', '!=', $user->id)->exists();
                if (!$emailTaken) {
                    $user->update(['email' => $reporterEmail]);
                }
            } elseif (!$reporterEmail && !empty($user->email)) {
                $reporterEmail = $user->email;
            }
            $userId = $user->id;
        }

        $category = TroubleCategory::find($validated['trouble_category_id']);
        $priority = $category?->default_priority ?? 'medium';
        $slaPolicy = SlaPolicy::where('priority', $priority)->first();

        // Broadcast Order Pool (Ala Gojek/Grab):
        // Tiket baru masuk dengan status 'open' & pic_id = null agar dapat di-broadcast ke PIC yang sedang Online.
        $onlineCandidatePics = Pic::where('status_aktif', true)
            ->where(function($q) use ($validated) {
                $q->where('apps_id', $validated['apps_id'])
                  ->orWhereNull('apps_id');
            })
            ->whereHas('user', function($u) {
                $u->where('is_online', true);
            })
            ->with('user')
            ->get();

        $onlineCount = $onlineCandidatePics->count();

        // Generate Ticket Number sesuai Kode Tiket Aplikasi (contoh: TCK-WDJKI-2026-0001)
        $ticketNumber = ManajemenApp::generateTicketNumber($validated['apps_id']);

        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $userId,
            'reporter_email' => $reporterEmail,
            'pic_id' => null, // NULL = Broadcast Order Pool (Siap diklaim PIC Online)
            'trouble_category_id' => $validated['trouble_category_id'],
            'apps_id' => $validated['apps_id'],
            'feature_id' => $validated['feature_id'] ?? null,
            'gedung' => $validated['gedung'] ?? null,
            'lantai' => $validated['lantai'] ?? null,
            'sla_policy_id' => $slaPolicy?->id,
            'priority' => $priority,
            'description' => $validated['description'],
            'kanal_pelaporan' => 'web_portal',
            'status' => 'open',
            'waktu_awal' => null, // Timer SLA aktif saat PIC melakukan Claim Task
        ]);

        $note = $onlineCount > 0
            ? "Tiket baru di-broadcast ke {$onlineCount} PIC Online via Order Pool Helpdesk."
            : "Tiket baru dimasukkan ke Order Pool (Belum ada PIC online saat ini).";

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'old_status' => null,
            'new_status' => 'open',
            'changed_by' => $userId,
            'note' => $note,
            'created_at' => Carbon::now(),
        ]);

        $ticket->load(['user', 'app', 'category', 'feature']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Tiket {$ticketNumber} berhasil dilaporkan!",
                'ticket' => $ticket
            ]);
        }

        return redirect()->back()->with('success_ticket', [
            'ticket_number' => $ticketNumber,
            'pelapor' => $ticket->user->nama ?? 'Pelapor',
            'app' => $ticket->app->nama ?? '-',
            'kategori' => $ticket->category->nama ?? '-',
            'waktu' => $ticket->created_at->format('d M Y, H:i')
        ]);
    }

    public function checkStatus(Request $request, $ticket_number = null)
    {
        $queryNumber = $ticket_number ?? $request->get('ticket_number');
        $appId = $request->get('app_id');

        if (!$queryNumber) {
            return response()->json(['success' => false, 'message' => 'Silakan masukkan nomor tiket yang ingin dicari.'], 400);
        }

        $cleanQuery = trim($queryNumber);
        $paddedDigits = ctype_digit($cleanQuery) ? str_pad($cleanQuery, 4, '0', STR_PAD_LEFT) : null;

        // 1. Cari tiket sesuai aplikasi yang dipilih terlebih dahulu
        $ticket = null;
        if (!empty($appId)) {
            $ticketQuery = Ticket::with(['user.department', 'app', 'category', 'feature', 'pic.user', 'statusHistories.user', 'feedback'])
                ->where('apps_id', $appId)
                ->where(function ($q) use ($cleanQuery, $paddedDigits) {
                    $q->where('ticket_number', 'LIKE', "%{$cleanQuery}%")
                      ->orWhere('id', $cleanQuery);
                    if ($paddedDigits) {
                        $q->orWhere('ticket_number', 'LIKE', "%-{$paddedDigits}");
                    }
                });

            $ticket = $ticketQuery->orderBy('created_at', 'desc')->first();
        }

        // 2. Fallback pintar: Jika user mengetik/paste Nomor Tiket Lengkap (misal TCK-IP-2026-0001) namun dropdown aplikasi berbeda,
        // tetap cari berdasarkan nomor tiket lengkapnya agar langsung ketemu dan sinkron otomatis!
        if (!$ticket) {
            $ticket = Ticket::with(['user.department', 'app', 'category', 'feature', 'pic.user', 'statusHistories.user', 'feedback'])
                ->where(function ($q) use ($cleanQuery, $paddedDigits) {
                    $q->where('ticket_number', $cleanQuery)
                      ->orWhere('ticket_number', 'LIKE', "%{$cleanQuery}%")
                      ->orWhere('id', $cleanQuery);
                    if ($paddedDigits) {
                        $q->orWhere('ticket_number', 'LIKE', "%-{$paddedDigits}");
                    }
                })
                ->orderBy('created_at', 'desc')
                ->first();
        }

        if (!$ticket) {
            $selectedApp = !empty($appId) ? ManajemenApp::find($appId) : null;
            if ($selectedApp) {
                $prefix = $selectedApp->kode_tiket ?: ManajemenApp::generateAutoCode($selectedApp->nama);
                return response()->json([
                    'success' => false,
                    'message' => "Nomor tiket '{$cleanQuery}' pada aplikasi {$selectedApp->nama} tidak ditemukan (Contoh format tiket aplikasi ini: {$prefix}-0001)."
                ], 404);
            }
            return response()->json(['success' => false, 'message' => "Nomor tiket '{$cleanQuery}' tidak ditemukan dalam sistem."], 404);
        }

        return response()->json([
            'success' => true,
            'ticket' => [
                'id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'status' => $ticket->status,
                'priority' => $ticket->priority,
                'gedung' => $ticket->gedung ?? '-',
                'lantai' => $ticket->lantai ?? '-',
                'description' => $ticket->description,
                'created_at' => $ticket->created_at ? Carbon::parse($ticket->created_at)->format('d M Y, H:i') : '-',
                'user' => [
                    'nama' => $ticket->user?->nama ?? 'Pelapor',
                    'department' => $ticket->user?->department?->nama ?? '-'
                ],
                'app' => [
                    'id' => $ticket->app?->id,
                    'nama' => $ticket->app?->nama ?? '-',
                    'kode_tiket' => $ticket->app?->kode_tiket ?? 'TCK',
                    'deskripsi' => $ticket->app?->deskripsi ?? '-'
                ],
                'category' => [
                    'nama' => $ticket->category?->nama ?? '-'
                ],
                'feature' => [
                    'feature' => $ticket->feature?->feature ?? null
                ],
                'pic' => $ticket->pic ? [
                    'nama' => $ticket->pic->user?->nama ?? 'PIC Terkait',
                    'email' => $ticket->pic->user?->email ?? ''
                ] : null,
                'feedback' => $ticket->feedback ? [
                    'rating' => $ticket->feedback->rating,
                    'comment' => $ticket->feedback->comment,
                    'created_at' => $ticket->feedback->created_at ? Carbon::parse($ticket->feedback->created_at)->format('d M Y, H:i') : '-'
                ] : null,
                'status_histories' => $ticket->statusHistories->map(function($h) {
                    return [
                        'new_status' => $h->new_status,
                        'note' => $h->note,
                        'created_at' => $h->created_at ? Carbon::parse($h->created_at)->format('d M Y, H:i') : '-'
                    ];
                })
            ]
        ]);
    }

    public function submitFeedback(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|uuid|exists:tickets,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ((int) $validated['rating'] <= 3 && empty(trim($validated['comment'] ?? ''))) {
            return response()->json([
                'success' => false,
                'message' => 'Untuk penilaian bintang 3 ke bawah, Anda wajib mengisi ulasan/review terlebih dahulu.'
            ], 422);
        }

        $ticket = Ticket::findOrFail($validated['ticket_id']);

        if (!in_array($ticket->status, ['resolved', 'closed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Rating dan ulasan hanya dapat diberikan apabila tiket sudah berstatus Selesai (Resolved/Closed).'
            ], 422);
        }

        if ($ticket->feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Anda telah memberikan rating untuk tiket ini sebelumnya.'
            ], 422);
        }

        $feedback = Feedback::create([
            'ticket_id' => $ticket->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih! Rating & ulasan Anda berhasil disimpan.',
            'feedback' => [
                'rating' => $feedback->rating,
                'comment' => $feedback->comment,
                'created_at' => Carbon::parse($feedback->created_at)->format('d M Y, H:i')
            ]
        ]);
    }

    public function getHistory(Request $request, $user_id = null)
    {
        $targetUserId = $user_id ?? $request->get('user_id');

        if (!$targetUserId) {
            return response()->json(['success' => false, 'message' => 'Silakan pilih Nama Pelapor terlebih dahulu.'], 400);
        }

        $user = User::with('department')->find($targetUserId);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Data Pelapor tidak ditemukan.'], 404);
        }

        $tickets = Ticket::with(['app', 'category', 'feature', 'pic.user', 'feedback'])
            ->where('user_id', $targetUserId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'email' => $user->email,
                'department' => $user->department?->nama ?? '-'
            ],
            'total_tickets' => $tickets->count(),
            'active_tickets' => $tickets->whereNotIn('status', ['resolved', 'closed'])->count(),
            'closed_tickets' => $tickets->whereIn('status', ['resolved', 'closed'])->count(),
            'tickets' => $tickets->map(function($t) {
                return [
                    'id' => $t->id,
                    'ticket_number' => $t->ticket_number,
                    'status' => $t->status,
                    'priority' => $t->priority,
                    'gedung' => $t->gedung ?? '-',
                    'lantai' => $t->lantai ?? '-',
                    'description' => $t->description,
                    'created_at' => $t->created_at ? Carbon::parse($t->created_at)->format('d M Y, H:i') : '-',
                    'app' => [
                        'nama' => $t->app?->nama ?? '-'
                    ],
                    'category' => [
                        'nama' => $t->category?->nama ?? '-'
                    ],
                    'feature' => [
                        'feature' => $t->feature?->feature ?? null
                    ],
                    'pic' => $t->pic ? [
                        'nama' => $t->pic->user?->nama ?? 'PIC Terkait',
                    ] : null,
                    'feedback' => $t->feedback ? [
                        'rating' => $t->feedback->rating,
                        'comment' => $t->feedback->comment
                    ] : null
                ];
            })
        ]);
    }
}

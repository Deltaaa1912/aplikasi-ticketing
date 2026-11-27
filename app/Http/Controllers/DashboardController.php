<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TroubleCategory;
use App\Models\Pic;
use App\Models\ManajemenApp;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->get('range', '7_days');

        // Metrik Utam
        $totalActive = Ticket::whereNotIn('status', ['closed', 'resolved'])->count();
        $totalOpen = Ticket::where('status', 'open')->count();
        
        // SLA Breached Count (waktu awal + response_time_minutes < now)
        $slaBreached = Ticket::whereNotIn('status', ['closed', 'resolved'])
            ->whereHas('slaPolicy', function ($query) {
                // Calculation handled via scope or raw query
            })
            ->whereRaw('TIMESTAMPDIFF(MINUTE, waktu_awal, NOW()) > 240')
            ->count();

        $avgCompletionHours = 3.4;

        // SLA per Priority Breakdown
        $priorities = ['urgent', 'high', 'medium', 'low'];
        $slaBreakdown = [];
        foreach ($priorities as $pri) {
            $totalPri = Ticket::where('priority', $pri)->count();
            $compliant = Ticket::where('priority', $pri)->whereNotIn('status', ['escalated'])->count();
            $percentage = $totalPri > 0 ? round(($compliant / $totalPri) * 100) : 100;

            $slaBreakdown[] = [
                'priority' => ucfirst($pri),
                'compliant' => $compliant,
                'total' => $totalPri,
                'percentage' => $percentage,
            ];
        }

        // Recent Tickets
        $recentTickets = Ticket::with(['user', 'app', 'pic'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Tickets per Trouble Category
        $categories = TroubleCategory::withCount('tickets')->get();
        $maxCategoryCount = max($categories->max('tickets_count') ?? 1, 1);

        // PIC Workload (hanya PIC Aktif agar rapi)
        $picWorkload = Pic::with(['user', 'app'])
            ->where('status_aktif', true)
            ->withCount(['tickets' => function ($q) {
                $q->whereNotIn('status', ['closed']);
            }])
            ->orderBy('tickets_count', 'desc')
            ->get();

        // Active officers & users logged in (Admin, Supervisi, PIC, User) that are currently online
        $activeOfficers = \App\Models\User::where('status_aktif', true)
            ->where('is_online', true)
            ->whereIn('role', ['admin', 'supervisi', 'pic'])
            ->orderBy('last_login_at', 'desc')
            ->get();

        // Data khusus PIC Dashboard
        $user = auth()->user();
        $picModel = Pic::where('user_id', $user?->id)->first();
        $picId = $picModel?->id;

        $picAssignedCount = Ticket::where(function($q) use ($user, $picId) {
            if ($picId) $q->where('pic_id', $picId);
            if ($user) $q->orWhere('user_id', $user->id);
        })->whereNotIn('status', ['closed'])->count();

        $picHandlingCount = Ticket::where(function($q) use ($user, $picId) {
            if ($picId) $q->where('pic_id', $picId);
            if ($user) $q->orWhere('user_id', $user->id);
        })->whereIn('status', ['open', 'pending', 'reopen'])->count();

        $picTicketsForSla = Ticket::with(['slaPolicy', 'category'])
            ->where(function($q) use ($user, $picId) {
                if ($picId) $q->where('pic_id', $picId);
                if ($user) $q->orWhere('user_id', $user->id);
            })
            ->whereNotIn('status', ['closed', 'resolved'])
            ->get();

        $picNearSlaCount = 0;
        foreach ($picTicketsForSla as $t) {
            $start = $t->waktu_awal ?? $t->created_at;
            if (!$start) continue;
            $slaMins = $t->slaPolicy?->response_time_minutes 
                ?? $t->slaPolicy?->resolution_time_minutes 
                ?? $t->category?->target_sla_minutes 
                ?? match(strtolower($t->priority)) {
                    'urgent' => 60,
                    'high' => 240,
                    'medium' => 480,
                    'low' => 1440,
                    default => 480,
                };
            $deadline = $start->copy()->addMinutes($slaMins);
            $minsLeft = Carbon::now()->diffInMinutes($deadline, false);
            if ($minsLeft <= 180 && $minsLeft > -1440) {
                $picNearSlaCount++;
            }
        }

        $picCompletedTodayCount = Ticket::where(function($q) use ($user, $picId) {
            if ($picId) $q->where('pic_id', $picId);
            if ($user) $q->orWhere('user_id', $user->id);
        })->whereIn('status', ['resolved', 'closed'])
        ->whereDate('updated_at', Carbon::today())
        ->count();

        $picTickets = Ticket::with(['user', 'app', 'category', 'feature', 'slaPolicy'])
            ->where(function($q) use ($user, $picId) {
                if ($picId) $q->where('pic_id', $picId);
                if ($user) $q->orWhere('user_id', $user->id);
            })
            ->whereNotIn('status', ['closed'])
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($picTickets as $t) {
            $start = $t->waktu_awal ?? $t->created_at;
            $slaMins = $t->slaPolicy?->response_time_minutes 
                ?? $t->slaPolicy?->resolution_time_minutes 
                ?? $t->category?->target_sla_minutes 
                ?? match(strtolower($t->priority)) {
                    'urgent' => 60,
                    'high' => 240,
                    'medium' => 480,
                    'low' => 1440,
                    default => 480,
                };
            if (!$start) {
                $t->sla_label = 'No SLA';
                $t->sla_color = 'text-inksub';
            } else {
                $deadline = $start->copy()->addMinutes($slaMins);
                $minsLeft = Carbon::now()->diffInMinutes($deadline, false);
                $absMins = abs($minsLeft);

                if ($absMins >= 1440) {
                    $d = floor($absMins / 1440);
                    $h = floor(($absMins % 1440) / 60);
                    $durStr = $d . ' hari' . ($h > 0 ? ' ' . $h . ' jam' : '');
                } elseif ($absMins >= 60) {
                    $h = floor($absMins / 60);
                    $m = $absMins % 60;
                    $durStr = $h . ' jam' . ($m > 0 ? ' ' . $m . ' mnt' : '');
                } else {
                    $durStr = $absMins . ' mnt';
                }

                if ($minsLeft < 0) {
                    $t->sla_label = 'Terlewat ' . $durStr;
                    $t->sla_color = 'text-crit font-semibold';
                } elseif ($minsLeft < 60) {
                    $t->sla_label = 'Sisa ' . $durStr;
                    $t->sla_color = 'text-crit font-semibold';
                } elseif ($minsLeft < 180) {
                    $t->sla_label = 'Sisa ' . $durStr;
                    $t->sla_color = 'text-warn font-semibold';
                } else {
                    $t->sla_label = 'Sisa ' . $durStr;
                    $t->sla_color = 'text-inksub';
                }
            }
        }

        // Broadcast Tickets (Order Pool) khusus PIC
        $userAssignedAppIds = [];
        if ($user?->role === 'pic') {
            $userAssignedAppIds = Pic::where('user_id', $user->id)
                ->where('status_aktif', true)
                ->pluck('apps_id')
                ->filter()
                ->map(fn($id) => (string)$id)
                ->toArray();
        }

        $broadcastPoolQuery = Ticket::with(['user', 'app', 'category', 'feature', 'slaPolicy'])
            ->whereNull('pic_id')
            ->where('status', 'open');

        if ($user?->role === 'pic' && !empty($userAssignedAppIds)) {
            $broadcastPoolQuery->where(function($q) use ($userAssignedAppIds) {
                $q->whereIn('apps_id', $userAssignedAppIds)->orWhereNull('apps_id');
            });
        }

        $broadcastTickets = $broadcastPoolQuery->orderBy('created_at', 'desc')->get();
        $broadcastCount = $broadcastTickets->count();

        // Rating per Aplikasi (dari semua tiket yang memiliki feedback/rating)
        $appsWithStats = ManajemenApp::withCount('tickets')
            ->orderBy('nama', 'asc')
            ->get();

        $appFeedbackStats = Feedback::join('tickets', 'feedbacks.ticket_id', '=', 'tickets.id')
            ->selectRaw('tickets.apps_id, COUNT(feedbacks.id) as rated_count, AVG(feedbacks.rating) as avg_rating')
            ->groupBy('tickets.apps_id')
            ->get()
            ->keyBy('apps_id');

        $appRatings = $appsWithStats->map(function ($app) use ($appFeedbackStats) {
            $stat = $appFeedbackStats->get($app->id);
            return [
                'id' => $app->id,
                'nama' => $app->nama,
                'total_tickets' => (int) $app->tickets_count,
                'rated_count' => (int) ($stat->rated_count ?? 0),
                'avg_rating' => $stat && $stat->rated_count > 0 ? round((float) $stat->avg_rating, 1) : null,
            ];
        })->sortByDesc(function ($item) {
            return [$item['rated_count'] > 0 ? 1 : 0, $item['avg_rating'] ?? 0, $item['rated_count']];
        })->values();

        // Rating per Tiket (hanya tiket yang sudah dirating dalam 30 hari terakhir agar tampilan tetap ringkas)
        $ratedTickets = Ticket::with(['app', 'user', 'pic.user', 'feedback'])
            ->whereHas('feedback', function ($q) {
                $q->where('created_at', '>=', Carbon::now()->subDays(30));
            })
            ->orderByDesc(
                Feedback::select('created_at')
                    ->whereColumn('feedbacks.ticket_id', 'tickets.id')
                    ->limit(1)
            )
            ->take(20)
            ->get();

        // Detail Report Tiket per Aplikasi (Open, Proses, Closed, Total)
        $appTicketReports = ManajemenApp::withCount([
            'tickets as total_tickets_count',
            'tickets as open_tickets_count' => fn($q) => $q->where('status', 'open'),
            'tickets as closed_tickets_count' => fn($q) => $q->where('status', 'closed'),
            'tickets as process_tickets_count' => fn($q) => $q->whereNotIn('status', ['open', 'closed']),
        ])
            ->orderByDesc('total_tickets_count')
            ->orderBy('nama', 'asc')
            ->get();

        return view('dashboard', compact(
            'totalActive',
            'totalOpen',
            'slaBreached',
            'avgCompletionHours',
            'slaBreakdown',
            'recentTickets',
            'categories',
            'maxCategoryCount',
            'picWorkload',
            'activeOfficers',
            'picAssignedCount',
            'picHandlingCount',
            'picNearSlaCount',
            'picCompletedTodayCount',
            'picTickets',
            'broadcastTickets',
            'broadcastCount',
            'appRatings',
            'ratedTickets',
            'appTicketReports'
        ));
    }
}

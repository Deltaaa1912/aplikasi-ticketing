<?php

namespace App\Services;

use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Models\TicketStatusHistory;
use App\Models\TicketNotification;
use Carbon\Carbon;

class SlaService
{
    /**
     * Resolve SLA Policy based on ticket priority.
     */
    public function resolveSlaPolicy(string $priority): ?SlaPolicy
    {
        return SlaPolicy::where('priority', strtolower($priority))->first();
    }

    /**
     * Check if a ticket has breached its SLA resolution timeframe.
     */
    public function isBreached(Ticket $ticket): bool
    {
        if (in_array($ticket->status, ['resolved', 'closed'])) {
            return false;
        }

        $start = $ticket->waktu_awal ?? $ticket->created_at;
        if (!$start) {
            return false;
        }

        $slaMins = $ticket->slaPolicy?->response_time_minutes 
            ?? $ticket->slaPolicy?->resolution_time_minutes 
            ?? $ticket->category?->target_sla_minutes 
            ?? match(strtolower($ticket->priority)) {
                'urgent' => 60,
                'high' => 240,
                'medium' => 480,
                'low' => 1440,
                default => 480,
            };

        $deadline = $start->copy()->addMinutes($slaMins);
        return Carbon::now()->greaterThan($deadline);
    }

    /**
     * Check active tickets and automatically escalate those that have breached SLA.
     */
    public function checkAndEscalateBreachedTickets(): int
    {
        $activeTickets = Ticket::with(['slaPolicy', 'category', 'pic.user'])
            ->whereIn('status', ['open', 'pending'])
            ->get();

        $escalatedCount = 0;

        foreach ($activeTickets as $ticket) {
            if ($this->isBreached($ticket)) {
                $oldStatus = $ticket->status;
                $ticket->update([
                    'status' => 'escalated'
                ]);

                $changedBy = $ticket->pic?->user_id 
                    ?? $ticket->user_id 
                    ?? \App\Models\User::where('role', 'admin')->first()?->id
                    ?? \App\Models\User::first()?->id;

                TicketStatusHistory::create([
                    'ticket_id' => $ticket->id,
                    'old_status' => $oldStatus,
                    'new_status' => 'escalated',
                    'changed_by' => $changedBy,
                    'note' => 'Sistem Otomatis: Tiket dieskalasi karena melebihi batas waktu SLA.',
                    'created_at' => Carbon::now(),
                ]);

                $recipient = $ticket->pic?->user?->email 
                    ?? $ticket->pic?->user?->nama 
                    ?? $ticket->user?->email 
                    ?? $ticket->user?->nama 
                    ?? 'System Admin';

                TicketNotification::create([
                    'ticket_id' => $ticket->id,
                    'recipient' => $recipient,
                    'channel' => 'database',
                    'event_type' => 'sla_breach',
                    'send_at' => Carbon::now(),
                    'status' => 'sent',
                ]);

                $escalatedCount++;
            }
        }

        return $escalatedCount;
    }
}

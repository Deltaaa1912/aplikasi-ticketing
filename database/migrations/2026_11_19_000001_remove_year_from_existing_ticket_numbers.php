<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Ticket;
use App\Models\ManajemenApp;

return new class extends Migration
{
    public function up(): void
    {
        $tickets = Ticket::withTrashed()->with('app')->orderBy('created_at', 'asc')->get();
        $counters = [];

        foreach ($tickets as $ticket) {
            $app = $ticket->app;
            $prefix = $app && !empty($app->kode_tiket)
                ? $app->kode_tiket
                : ($app ? ManajemenApp::generateAutoCode($app->nama) : 'TCK');

            $prefix = strtoupper(preg_replace('/-(20\d{2}|XXXX|\d{4})+$/i', '', rtrim($prefix, '-')));
            if (empty($prefix)) {
                $prefix = 'TCK';
            }

            if (!isset($counters[$prefix])) {
                $counters[$prefix] = 1;
            } else {
                $counters[$prefix]++;
            }

            do {
                $newTicketNumber = $prefix . '-' . str_pad($counters[$prefix], 4, '0', STR_PAD_LEFT);
                $collision = Ticket::withTrashed()
                    ->where('ticket_number', $newTicketNumber)
                    ->where('id', '!=', $ticket->id)
                    ->exists();
                if ($collision) {
                    $counters[$prefix]++;
                }
            } while ($collision);

            if ($ticket->ticket_number !== $newTicketNumber) {
                $ticket->update(['ticket_number' => $newTicketNumber]);
            }
        }
    }

    public function down(): void
    {
        // Tidak perlu dikembalikan ke format lama
    }
};

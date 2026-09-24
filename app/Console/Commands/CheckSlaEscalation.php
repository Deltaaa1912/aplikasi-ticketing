<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SlaService;

class CheckSlaEscalation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:check-sla';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Periksa tiket aktif yang melebihi SLA dan ubah statusnya menjadi escalated otomatis';

    /**
     * Execute the console command.
     */
    public function handle(SlaService $slaService)
    {
        $this->info('Mulai pengecekan SLA tiket...');
        $count = $slaService->checkAndEscalateBreachedTickets();
        $this->info("Pengecekan selesai. {$count} tiket berhasil diekalasi.");
        return Command::SUCCESS;
    }
}

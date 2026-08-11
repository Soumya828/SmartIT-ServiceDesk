<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Services\SlaService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

class CheckTicketSla extends Command
{
    protected $signature = 'tickets:check-sla';
    protected $description = 'Check open tickets for response and resolution SLA breaches';

    public function handle(SlaService $slaService): int
    {
        $checked = 0;
        $breached = 0;

        Ticket::query()
            ->whereHas('status', fn ($query) => $query->where('is_closed', false))
            ->with(['status', 'priority'])
            ->chunkById(100, function (Collection $tickets) use ($slaService, &$checked, &$breached): void {
                foreach ($tickets as $ticket) {
                    $checked++;
                    if ($slaService->checkTicket($ticket)) {
                        $breached++;
                    }
                }
            });

        $this->info("Checked {$checked} open ticket(s); {$breached} ticket(s) breached SLA.");

        return self::SUCCESS;
    }
}

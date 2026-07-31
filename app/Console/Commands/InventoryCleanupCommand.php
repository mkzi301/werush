<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domains\Inventory\Services\InventoryService;
use Illuminate\Console\Command;

class InventoryCleanupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find and release expired inventory reservations.';

    /**
     * Execute the console command.
     */
    public function handle(InventoryService $inventoryService): int
    {
        $this->info('Scanning for expired inventory reservations...');

        $releasedCount = $inventoryService->expireReservations();

        $this->info("Successfully released {$releasedCount} expired inventory reservation(s).");

        return Command::SUCCESS;
    }
}

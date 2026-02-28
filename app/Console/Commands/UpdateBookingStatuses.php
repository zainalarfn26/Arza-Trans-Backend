<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Bookings;
use Carbon\Carbon;

class UpdateBookingStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:update-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically update booking statuses based on dates and payment status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting automatic booking status updates...');
        
        $today = Carbon::today();
        $now = Carbon::now();

        // 1. Auto-complete bookings yang sudah melewati end_date
        $completedCount = Bookings::where('status', Bookings::STATUS_CONFIRMED)
            ->where('end_date', '<', $today)
            ->update(['status' => Bookings::STATUS_COMPLETED]);

        $this->info("✓ Completed {$completedCount} bookings that passed their end date.");

        // 2. Auto-cancel unpaid bookings yang sudah lewat 24 jam
        $cancelledCount = Bookings::where('status', Bookings::STATUS_PENDING)
            ->whereDoesntHave('payment')
            ->where('created_at', '<', $now->copy()->subHours(24))
            ->update(['status' => Bookings::STATUS_CANCELLED]);

        $this->info("✓ Cancelled {$cancelledCount} unpaid bookings older than 24 hours.");

        // 3. Auto-cancel confirmed bookings yang start_date sudah lewat tapi tidak ada payment
        $expiredCount = Bookings::where('status', Bookings::STATUS_PENDING)
            ->where('start_date', '<', $today)
            ->whereDoesntHave('payment')
            ->update(['status' => Bookings::STATUS_CANCELLED]);

        $this->info("✓ Cancelled {$expiredCount} pending bookings with past start dates.");

        $this->info('✓ Booking status update completed successfully!');
        
        return 0;
    }
}

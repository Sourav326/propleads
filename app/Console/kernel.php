<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\ProcessDripCampaigns::class,
        Commands\SendVisitReminders::class,
        Commands\ScoreLeads::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Process drip campaigns every hour
        $schedule->command('campaigns:process-drips')->hourly();
        
        // Send visit reminders every 15 minutes
        $schedule->command('visits:send-reminders')->everyFifteenMinutes();
        
        // Score leads daily at 2 AM
        $schedule->command('leads:score')->dailyAt('02:00');
        
        // Clean up old logs daily at 3 AM
        $schedule->command('model:prune')->dailyAt('03:00');
        

        
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
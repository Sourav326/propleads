<?php

namespace App\Console\Commands;

use App\Models\Visit;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendVisitReminders extends Command
{
    protected $signature = 'visits:send-reminders';
    protected $description = 'Send reminders for upcoming visits';

    public function handle(NotificationService $notification)
    {
        $this->info('Starting to send visit reminders...');

        // Send 24-hour reminders
        $this->send24HourReminders($notification);

        // Send 2-hour reminders
        $this->send2HourReminders($notification);

        $this->info('Reminders sent successfully!');
    }

    private function send24HourReminders($notification)
    {
        $tomorrow = Carbon::tomorrow();
        
        $visits = Visit::with(['lead', 'property', 'agent'])
            ->whereDate('scheduled_at', $tomorrow)
            ->whereIn('status', ['scheduled', 'rescheduled'])
            ->where('reminder_sent_24h', false)
            ->get();

        $this->info("Found {$visits->count()} visits for 24-hour reminders");

        foreach ($visits as $visit) {
            $notification->sendVisitReminder24h($visit);
            $visit->update(['reminder_sent_24h' => true]);
        }
    }

    private function send2HourReminders($notification)
    {
        $twoHoursFromNow = now()->addHours(2);
        
        $visits = Visit::with(['lead', 'property', 'agent'])
            ->whereDate('scheduled_at', today())
            ->whereIn('status', ['scheduled', 'rescheduled'])
            ->where('scheduled_at', '<=', $twoHoursFromNow)
            ->where('scheduled_at', '>', now())
            ->where('reminder_sent_2h', false)
            ->get();

        $this->info("Found {$visits->count()} visits for 2-hour reminders");

        foreach ($visits as $visit) {
            $notification->sendVisitReminder2h($visit);
            $visit->update(['reminder_sent_2h' => true]);
        }
    }
}
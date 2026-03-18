<?php

namespace App\Console\Commands;

use App\Mail\ApprovalReminder;
use App\Models\SuratPermintaan;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendApprovalReminders extends Command
{
    protected $signature = 'approval:send-reminders';
    protected $description = 'Send reminder emails for pending approvals';

    public function handle()
    {
        $reminderDays = Setting::get('notification_reminder_days', 3);
        $enableEmail = Setting::get('enable_email_notifications', true);

        if (!$enableEmail) {
            $this->info('Email notifications are disabled in settings');
            return 0;
        }

        // Get pending SPs for Manager
        $pendingForManager = SuratPermintaan::where('status', 'dalam_proses_approval')
            ->whereNull('approved_by_manager')
            ->whereDate('created_at', '<=', now()->subDays($reminderDays))
            ->get();

        $managers = User::role('manager')->get();
        foreach ($managers as $user) {
            if ($pendingForManager->count() > 0) {
                Mail::to($user->email)->send(new ApprovalReminder($pendingForManager, $user));
                $this->info("Sent reminder to {$user->name} ({$pendingForManager->count()} pending)");
            }
        }

        $this->info('Approval reminders sent successfully!');
        return 0;
    }
}

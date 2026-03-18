<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $pendingApprovals;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct($pendingApprovals, $user)
    {
        $this->pendingApprovals = $pendingApprovals;
        $this->user = $user;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Pending Approvals Reminder')
                    ->view('emails.approval-reminder');
    }
}

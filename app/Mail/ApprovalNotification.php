<?php

namespace App\Mail;

use App\Models\SuratPermintaan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $suratPermintaan;
    public $actionType;
    public $actionBy;
    public $note;

    /**
     * Create a new message instance.
     */
    public function __construct(SuratPermintaan $suratPermintaan, string $actionType, string $actionBy, ?string $note = null)
    {
        $this->suratPermintaan = $suratPermintaan;
        $this->actionType = $actionType;
        $this->actionBy = $actionBy;
        $this->note = $note;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = match($this->actionType) {
            'approved' => 'Approval Notification - ' . $this->suratPermintaan->nomor_sp,
            'rejected' => 'Rejection Notification - ' . $this->suratPermintaan->nomor_sp,
            'revised' => 'Revision Request - ' . $this->suratPermintaan->nomor_sp,
            'submitted' => 'New SP Submitted - ' . $this->suratPermintaan->nomor_sp,
            default => 'Notification - ' . $this->suratPermintaan->nomor_sp,
        };

        return $this->subject($subject)
                    ->view('emails.approval-notification')
                    ->with([
                        'sp' => $this->suratPermintaan,
                        'action' => $this->actionType,
                        'user' => $this->actionBy,
                        'note' => $this->note,
                    ]);
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Deadline;

class DeadlineAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $deadline;

    public function __construct(Deadline $deadline)
    {
        $this->deadline = $deadline;
    }

    public function build()
    {
        return $this->subject('Alerta de Vencimento')
                    ->markdown('emails.deadline_alert')
                    ->with(['deadline' => $this->deadline]);
    }
}

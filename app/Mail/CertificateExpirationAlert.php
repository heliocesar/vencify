<?php

namespace App\Mail;

use App\Models\ClientCertificate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CertificateExpirationAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $certificate;
    public $days;

    public function __construct(ClientCertificate $certificate, $days)
    {
        $this->certificate = $certificate;
        $this->days = $days;
    }

    public function build()
    {
        return $this->subject("⚠️ AVISO: Certificado Digital vencendo em {$this->days} dias")
                    ->view('emails.certificate_alert');
    }
}
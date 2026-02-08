<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class SendInvoiceToClient extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function build()
    {
        $email = $this->markdown('emails.invoice_sent')
            ->subject("Nota Fiscal {$this->invoice->number} - {$this->invoice->client->name}");

        if ($this->invoice->xml_path && Storage::disk('public')->exists($this->invoice->xml_path)) {
            $email->attachFromStorageDisk('public', $this->invoice->xml_path, 'nota-' . $this->invoice->number . '.xml');
        }

        if ($this->invoice->pdf_path && Storage::disk('public')->exists($this->invoice->pdf_path)) {
            $email->attachFromStorageDisk('public', $this->invoice->pdf_path, 'nota-' . $this->invoice->number . '.pdf');
        }

        return $email;
    }
}

<?php

namespace App\Mail;

use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // 1. Importar a interface
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class SendClientDocuments extends Mailable implements ShouldQueue // 2. Implementar aqui
{
    use Queueable, SerializesModels;

    public $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function build()
    {
        $email = $this->markdown('emails.client_documents')
            ->subject("Documentos Disponíveis: {$this->client->name}");

        foreach ($this->client->documents as $doc) {
            if (Storage::disk('public')->exists($doc->file_path)) {
                $email->attachFromStorageDisk('public', $doc->file_path, $doc->name);
            }
        }

        return $email;
    }
}

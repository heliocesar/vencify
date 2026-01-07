<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ClientCertificate;
use App\Mail\CertificateExpirationAlert;
use Illuminate\Support\Facades\Mail;

class CheckCertificateExpirations extends Command
{
    // O nome que você usará para rodar manualmente se quiser testar
    protected $signature = 'certificates:check-expiration';
    protected $description = 'Verifica certificados vencendo em 15 e 7 dias e envia alertas.';

    public function handle()
    {
        $daysToCheck = [15, 7];

        foreach ($daysToCheck as $day) {
            $targetDate = now()->addDays($day)->format('Y-m-d');

            $certificates = ClientCertificate::with(['client.office'])
                ->whereDate('expires_at', $targetDate)
                ->get();

            foreach ($certificates as $cert) {
                // E-mail do Cliente
                if ($cert->client->email) {
                    Mail::to($cert->client->email)->send(new CertificateExpirationAlert($cert, $day));
                }

                // E-mail do Contador (Escritório) - Pegando o e-mail do dono do escritório
                // Assumindo que seu Office ou User tenha um e-mail de contato
                $officeEmail = $cert->client->office->users()->first()->email ?? null;
                
                if ($officeEmail) {
                    Mail::to($officeEmail)->send(new CertificateExpirationAlert($cert, $day));
                }

                $this->info("Alerta de {$day} dias enviado para: " . $cert->client->name);
            }
        }
    }
}
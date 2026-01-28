<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Deadline;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Mail;
use App\Mail\DeadlineAlertMail;
use Carbon\Carbon;

class SendDeadlineAlerts extends Command
{
    protected $signature = 'alerts:send';
    protected $description = 'Dispara alertas inteligentes de vencimentos via e-mail';

    // app/Console/Commands/SendDeadlineAlerts.php

    public function handle()
    {
        $today = Carbon::today();
        $sentCount = 0;
        $intervals = [0, 1, 3, 7];

        foreach ($intervals as $days) {
            $targetDate = $today->copy()->addDays($days);

            $deadlines = Deadline::with(['client.office'])
                ->where('status', 'pending')
                ->whereDate('due_date', $targetDate)
                ->get();

            foreach ($deadlines as $deadline) {
                $alreadySentToday = NotificationLog::where('deadline_id', $deadline->id)
                    ->whereDate('sent_at', $today)
                    ->exists();

                if ($alreadySentToday) continue;

                // BUSCA O CONTATO DO ESCRITÓRIO
                $office = $deadline->client->office;
                $officeEmail = $office->email;
                $officeZap = $office->whatsapp;

                if (!$officeEmail) {
                    $this->error("Escritório {$office->name} não possui e-mail cadastrado.");
                    continue;
                }

                try {
                    $this->info("Tentando enviar para: '{$officeEmail}'"); // Adicione isso aqui
                    // 1. DISPARO DE E-MAIL
                    Mail::to($officeEmail)->send(new DeadlineAlertMail($deadline));

                    // 2. LOG DE NOTIFICAÇÃO
                    NotificationLog::create([
                        'deadline_id' => $deadline->id,
                        'channel' => 'email',
                        'sent_at' => now(),
                    ]);

                    // 3. DISPARO DE WHATSAPP (Lógica de link ou API)
                    if ($officeZap) {
                        $this->sendWhatsAppAlert($officeZap, $deadline);
                        NotificationLog::create([
                            'deadline_id' => $deadline->id,
                            'channel' => 'whatsapp',
                            'sent_at' => now(),
                        ]);
                    }

                    $sentCount++;
                    $this->info("✅ Alerta enviado para o escritório: {$office->name}");
                } catch (\Exception $e) {
                    $this->error("❌ Falha: " . $e->getMessage());
                }
            }
        }
        return 0;
    }

    // Método auxiliar para formatar a mensagem de Zap
    private function sendWhatsAppAlert($number, $deadline)
    {
        $message = "*ALERTA DE VENCIMENTO - VENCIFY*\n\n";
        $message .= "O cliente *{$deadline->client->name}* possui uma pendência:\n";
        $message .= "📌 *Serviço:* {$deadline->title}\n";
        $message .= "📅 *Vence em:* " . Carbon::parse($deadline->due_date)->format('d/m/Y') . "\n";
        $message .= "💰 *Valor:* R$ " . number_format($deadline->amount, 2, ',', '.') . "\n\n";
        $message .= "Verifique no sistema.";

        // Se você usa uma API (Evolution, Evolution, etc), o código de disparo entra aqui.
        // Se for apenas log, você pode registrar no console:
        $this->line("Zap enviado para {$number}: " . $message);
    }
}

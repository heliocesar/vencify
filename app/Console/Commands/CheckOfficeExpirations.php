<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Office;
use Carbon\Carbon;

class CheckOfficeExpirations extends Command
{
    // O nome que você usará para rodar manualmente
    protected $signature = 'office:check-expirations';

    protected $description = 'Verifica escritórios expirados e desativa o acesso';

    public function handle()
    {
        // Busca escritórios ativos cuja data de expiração já passou (é anterior a "agora")
        $expiredOffices = Office::where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $count = $expiredOffices->count();

        foreach ($expiredOffices as $office) {
            $office->update(['is_active' => false]);
            $this->info("Escritório desativado: {$office->name}");
        }

        $this->info("Total de {$count} escritórios foram processados e desativados.");
    }
}

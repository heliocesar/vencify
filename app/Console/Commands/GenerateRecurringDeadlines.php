<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\Deadline;

class GenerateRecurringDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deadlines:generate-recurring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gera vencimentos recorrentes do mês com ajuste para dia útil';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // 1. Pega vencimentos recorrentes criados no mês anterior
        $lastMonth = now()->subMonth();

        $recurringDeadlines = Deadline::where('is_recurring', true)
            ->whereMonth('due_date', $lastMonth->month)
            ->whereYear('due_date', $lastMonth->year)
            ->get();

        foreach ($recurringDeadlines as $oldDeadline) {
            // 2. Calcula a nova data (mesmo dia, mas no mês atual)
            $newDueDate = Carbon::parse($oldDeadline->due_date)->addMonthNoOverflow();
            $newDueDate = $this->adjustToBusinessDay($newDueDate);

            $alreadyExists = Deadline::where('client_id', $oldDeadline->client_id)
                ->where('type', $oldDeadline->type)
                ->whereDate('due_date', $newDueDate)
                ->exists();

            if ($alreadyExists) {
                continue;
            }

            // 3. Cria o novo registro clonando os dados
            $newDeadline = $oldDeadline->replicate(); // Clona o objeto
            $newDeadline->due_date = $newDueDate;
            $newDeadline->status = 'pending'; // Sempre começa pendente
            $newDeadline->save();

            $this->info("Vencimento recriado para: " . $oldDeadline->client->name);
        }
    }

    private function adjustToBusinessDay(Carbon $date): Carbon
    {
        while ($date->isWeekend()) {
            $date->addDay();
        }

        return $date;
    }
}

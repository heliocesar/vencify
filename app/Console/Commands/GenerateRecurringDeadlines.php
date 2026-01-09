<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateRecurringDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        $recurringDeadlines = \App\Models\Deadline::where('is_recurring', true)
            ->whereMonth('due_date', $lastMonth->month)
            ->whereYear('due_date', $lastMonth->year)
            ->get();

        foreach ($recurringDeadlines as $oldDeadline) {
            // 2. Calcula a nova data (mesmo dia, mas no mês atual)
            $newDueDate = \Carbon\Carbon::parse($oldDeadline->due_date)->addMonth();

            // 3. Cria o novo registro clonando os dados
            $newDeadline = $oldDeadline->replicate(); // Clona o objeto
            $newDeadline->due_date = $newDueDate;
            $newDeadline->status = 'pending'; // Sempre começa pendente
            $newDeadline->save();

            $this->info("Vencimento recriado para: " . $oldDeadline->client->name);
        }
    }
}

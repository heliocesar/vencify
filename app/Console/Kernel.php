<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Roda todo dia às 08:00 da manhã
        // $schedule->command('alerts:send')->everyMinute();
        $schedule->command('alerts:send')->dailyAt('08:00');
        // Executa a verificação todos os dias à meia-noite
        $schedule->command('office:check-expirations')->daily();
        // Roda o comando todos os dias às 08:00 da manhã
        $schedule->command('certificates:check-expiration')->dailyAt('08:00');
        // Roda todo dia 01 do mês à meia-noite
        $schedule->command('deadlines:generate-recurring')->monthlyOn(1, '00:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}

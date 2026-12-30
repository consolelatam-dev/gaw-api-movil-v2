<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\NotificationRunAppCommand::class
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Backups (to Google Drive)
        $schedule->command('notification:app')->cron('1 05,21 * * *');
        $schedule->command('backup:clean')->cron('1 */4 * * *');
        $schedule->command('backup:run --only-db')->cron('1 */4 * * *');
        // Sin withoutOverlapping(): si el proceso muere, su candado queda puesto y no saldría ningún aviso más.
        // No hace falta: cada corrida aparta los suyos en la tabla avisos
        $schedule->command('movil:enviar-avisos')->everyMinute()->when(function () {
            return config('movil.avisos_de_pago');
        });
        // Aparte del de pagos, para que ninguno espere al otro. Tampoco lleva candado, por lo mismo
        $schedule->command('movil:enviar-avisos-de-chat')->everyMinute()->when(function () {
            return config('movil.chat');
        });
        //$schedule->command('notification:app')->everyMinute();
        //$schedule->command('notification:app')->cron('59 05,21 * * *');
        //$schedule->command('backup:clean')->cron('*/20 06-22 * * *');
        //$schedule->command('backup:run --only-db')->cron('*/20 06-22 * * *');
        //$schedule->command('backup:clean')->dailyAt('01:30');
        //$schedule->command('backup:run')->dailyAt('01:35');
        // $schedule->command('inspire')
        //          ->hourly();
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        require base_path('routes/console.php');
    }
}

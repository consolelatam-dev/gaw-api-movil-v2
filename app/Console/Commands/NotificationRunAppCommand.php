<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\NotificationAppRunMail;
use Mail;

class NotificationRunAppCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:app';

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
     * @return mixed
     */
    public function handle()
    {
        $name = "Funcionando";
        \Log::info("Aplicacion funcionando... " . \Carbon\Carbon::now());
        Mail::to('genarolapoyeu@gmail.com', 'prueba')
                        ->send(new NotificationAppRunMail($name));
    }
}

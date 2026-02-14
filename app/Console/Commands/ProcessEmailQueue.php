<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProcessEmailQueue extends Command
{
    /**
     * Comando personalizado para procesar la cola de emails.
     * Ejecuta el worker una sola vez.
     */
    protected $signature = 'emails:process';
    protected $description = 'Procesa la cola de emails pendientes';

    public function handle()
    {
        $this->info('Procesando cola de emails...');
        Artisan::call('queue:work', ['--once' => true]);
        $this->info('Cola procesada.');
    }
}
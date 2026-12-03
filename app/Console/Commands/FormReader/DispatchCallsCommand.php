<?php

namespace App\Console\Commands\FormReader;

use App\Jobs\Callbot\DispatchPendingCallsJob;
use Illuminate\Console\Command;
use Throwable;

/**
 * Ejecuta el despachador manualmente (útil para pruebas):
 *   php artisan callbot:dispatch          -> lo encola
 *   php artisan callbot:dispatch --sync   -> lo ejecuta en este proceso
 */
class DispatchCallsCommand extends Command
{
    protected $signature = 'callbot:dispatch {--sync : Ejecutar sin pasar por la cola}';

    protected $description = 'Despacha los llamados pendientes';

    public function handle(): int
    {
        try {
            $this->option('sync')
                ? DispatchPendingCallsJob::dispatchSync()
                : DispatchPendingCallsJob::dispatch();

            $this->info('Despachador ejecutado.');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}

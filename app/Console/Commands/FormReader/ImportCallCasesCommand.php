<?php

namespace App\Console\Commands\FormReader;

use App\Models\CallScript;
use App\Services\Callbot\CallCaseService;
use Illuminate\Console\Command;
use Throwable;

/**
 * Genera casos de llamado a partir de la tabla de deudores existente.
 *
 *   php artisan callbot:import-cases --script=MORA_30
 *   php artisan callbot:import-cases --dry-run
 */
class ImportCallCasesCommand extends Command
{
    protected $signature = 'callbot:import-cases
                            {--script= : Código del guion a asignar (por defecto, el primer guion activo)}
                            {--dry-run : Solo muestra cuántos casos se crearían}';

    protected $description = 'Crea casos de cobranza telefónica para los deudores morosos sin caso abierto';

    public function handle(CallCaseService $service): int
    {
        try {
            $scriptId = null;

            if ($code = $this->option('script')) {
                $script = CallScript::active()->where('code', $code)->first();

                if (! $script) {
                    $this->error("No existe un guion activo con código {$code}");

                    return self::FAILURE;
                }
                $scriptId = $script->id;
            }

            $stats = $service->importFromDebtors($scriptId, (bool) $this->option('dry-run'));

            $this->table(['Creados', 'Omitidos', 'Errores'], [[$stats['created'], $stats['skipped'], $stats['errors']]]);

            if ($this->option('dry-run')) {
                $this->warn('Modo simulación: no se guardó ningún caso.');
            }

            return $stats['errors'] > 0 ? self::FAILURE : self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Error al importar: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}

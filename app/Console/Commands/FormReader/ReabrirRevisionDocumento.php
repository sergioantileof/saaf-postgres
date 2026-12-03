<?php

namespace App\Console\Commands\FormReader;

use App\Models\FormDocument;
use App\Services\FormReader\Revisiones\FormReviewWorkflow;
use Illuminate\Console\Command;
use Throwable;

/**
 * Uso administrativo: reabre la última revisión de un documento finalizado
 * (por ejemplo, si se cerró por error). La revisión anulada queda en el historial de la BD.
 *
 *   php artisan form-reader:revision-reabrir {uuid}
 */
class ReabrirRevisionDocumento extends Command
{
    protected $signature = 'form-reader:revision-reabrir {documento : UUID del documento}';

    protected $description = 'Anula la última revisión cerrada de un documento y lo deja editable';

    public function handle(FormReviewWorkflow $flujo): int
    {
        try {
            $doc = FormDocument::where('uuid', $this->argument('documento'))->firstOrFail();
            $flujo->reabrir($doc);
            $doc->refresh();
            $this->info("Documento reabierto: revisiones cerradas {$doc->revisiones_cerradas} de {$doc->revisionesRequeridas()} · estado {$doc->status->label()}.");

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}

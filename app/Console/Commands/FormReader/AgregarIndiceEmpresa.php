<?php

namespace App\Console\Commands\FormReader;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Catalogos\IndiceEmpresa;
use Illuminate\Console\Command;
use Throwable;

/**
 * Agrega el campo "Indice Empresa" a documentos ya leídos (los nuevos lo reciben al
 * procesarse). No modifica documentos que ya tienen el campo.
 *
 *   php artisan form-reader:indice-empresa                       # todos los documentos sin el campo
 *   php artisan form-reader:indice-empresa --documento=34        # sólo ese documento (id), se puede repetir
 *   php artisan form-reader:indice-empresa --incluir-finalizados # también los que completaron sus revisiones
 *   php artisan form-reader:indice-empresa --simular             # sólo cuenta, no graba
 */
class AgregarIndiceEmpresa extends Command
{
    protected $signature = 'form-reader:indice-empresa
        {--documento=* : id del documento (form_documents.id)}
        {--incluir-finalizados : Agregar también a documentos con todas sus revisiones cerradas}
        {--simular : Mostrar cuántos documentos se modificarían, sin grabar}';

    protected $description = 'Agrega el campo "Indice Empresa" (índice del empleador en via_cobro) a los documentos ya leídos';

    public function handle(IndiceEmpresa $indice): int
    {
        $ids = array_values(array_filter(array_map('intval', (array) $this->option('documento'))));
        $simular = (bool) $this->option('simular');
        $finalizados = (bool) $this->option('incluir-finalizados');

        $conCampo = FormField::query()->where('key', IndiceEmpresa::KEY)->distinct()->pluck('form_document_id')->all();

        $agregados = $omitidos = $errores = 0;

        try {
            FormDocument::query()
                ->when($ids !== [], fn ($q) => $q->whereIn('id', $ids))
                ->whereNotIn('id', $conCampo)
                ->orderBy('id')
                ->chunkById(200, function ($documentos) use ($indice, $simular, $finalizados, &$agregados, &$omitidos, &$errores) {
                    foreach ($documentos as $documento) {
                        if ($documento->status->isInProgress() || ! $documento->fields()->exists()
                            || ($documento->estaBloqueado() && ! $finalizados)) {
                            $omitidos++;
                            continue;
                        }
                        if ($simular) {
                            $agregados++;
                            continue;
                        }
                        if ($indice->asegurar($documento)) {
                            $documento->refreshConfidenceStats();
                            $agregados++;
                        } else {
                            $errores++;
                        }
                    }
                });
        } catch (Throwable $e) {
            $this->error('Error: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf('%s: %d · omitidos (en proceso, sin campos o finalizados): %d · con error: %d%s',
            $simular ? 'Se agregaría a' : 'Campo agregado a', $agregados, $omitidos, $errores,
            $simular ? ' (simulación)' : ''));
        if ($errores > 0) {
            $this->warn('Revise storage/logs/laravel.log ("No se pudo agregar el campo Indice Empresa").');
        }

        return $errores > 0 ? self::FAILURE : self::SUCCESS;
    }
}

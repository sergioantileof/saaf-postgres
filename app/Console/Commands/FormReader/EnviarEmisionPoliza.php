<?php

namespace App\Console\Commands\FormReader;

use App\Enums\FormDocumentStatus;
use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use App\Services\FormReader\Cotizacion\CotizacionJsonBuilder;
use App\Services\FormReader\Cotizacion\EmisionPolizaApi;
use Illuminate\Console\Command;
use Throwable;

/**
 * Envía (o reenvía) el JSON Cotización a la API Emisión Póliza.
 *
 *   php artisan form-reader:emision-poliza-enviar --documento=UUID     # uno o varios (UUID o id), se puede repetir
 *   php artisan form-reader:emision-poliza-enviar --pendientes         # documentos Revisado sin envío exitoso
 *   php artisan form-reader:emision-poliza-enviar --pendientes --simular   # muestra cuáles enviaría y sus avisos
 *   php artisan form-reader:emision-poliza-enviar --documento=UUID --forzar # envía aunque api.enviar_con_errores = false
 *
 * Reenviar el mismo documento usa el mismo IdentificadorExterno (para la API es un reintento).
 * Requiere api.habilitado = true, salvo con --simular.
 */
class EnviarEmisionPoliza extends Command
{
    protected $signature = 'form-reader:emision-poliza-enviar
        {--documento=* : UUID o id del documento (se puede repetir)}
        {--pendientes : Documentos Revisado sin ningún envío exitoso}
        {--forzar : Enviar aunque el JSON tenga datos faltantes}
        {--simular : No enviar; sólo mostrar los documentos y los avisos del JSON}';

    protected $description = 'Envía el JSON Cotización del OCR a la API Emisión Póliza (recurso Cotizacion/guardar-partner)';

    public function handle(EmisionPolizaApi $api): int
    {
        $simular = (bool) $this->option('simular');
        if (! $simular && ! $api->habilitada()) {
            $this->error('El envío está deshabilitado: configure api.habilitado = true (configuraciones, grupo form_reader_cotizacion).');

            return self::FAILURE;
        }

        $documentos = $this->documentos();
        if ($documentos === []) {
            $this->warn('No hay documentos para enviar.');

            return self::SUCCESS;
        }

        $resumen = [];
        foreach ($documentos as $document) {
            try {
                if ($simular) {
                    $errores = (array) (app(CotizacionJsonBuilder::class)->build($document)['Errores'] ?? []);
                    $resumen[] = [$document->id, $document->original_name, 'simulado', '', count($errores).' aviso(s)'];
                    foreach ($errores as $e) {
                        $this->line("  · [{$document->id}] {$e}");
                    }
                    continue;
                }

                $envio = $api->enviar($document, null, FormCotizacionEnvio::ORIGEN_COMANDO, (bool) $this->option('forzar'));
                $resumen[] = [$document->id, $document->original_name, $envio->estado, (string) ($envio->http_status ?? ''), mb_substr((string) $envio->mensaje, 0, 80)];
            } catch (Throwable $e) {
                $resumen[] = [$document->id, $document->original_name, 'error', '', mb_substr($e->getMessage(), 0, 80)];
            }
        }

        $this->table(['ID', 'Archivo', 'Estado', 'HTTP', 'Detalle'], $resumen);

        return collect($resumen)->contains(fn ($r) => in_array($r[2], ['error', 'rechazado'], true)) ? self::FAILURE : self::SUCCESS;
    }

    /** @return array<int, FormDocument> */
    private function documentos(): array
    {
        $lista = [];
        foreach ((array) $this->option('documento') as $ref) {
            $ref = trim((string) $ref);
            $doc = ctype_digit($ref) ? FormDocument::find((int) $ref) : FormDocument::where('uuid', mb_strtolower($ref))->orWhere('uuid', $ref)->first();
            if (! $doc) {
                $this->warn("No existe el documento {$ref}.");
                continue;
            }
            if (! $doc->status->hasData()) {
                $this->warn("El documento {$ref} aún no tiene datos transcritos.");
                continue;
            }
            $lista[$doc->id] = $doc;
        }

        if ($this->option('pendientes')) {
            $exitosos = FormCotizacionEnvio::query()->where('estado', FormCotizacionEnvio::ENVIADO)->select('form_document_id');
            FormDocument::where('status', FormDocumentStatus::Revisado)
                ->whereNotIn('id', $exitosos)
                ->orderBy('id')
                ->each(function (FormDocument $d) use (&$lista) {
                    $lista[$d->id] = $d;
                });
        }

        return array_values($lista);
    }
}

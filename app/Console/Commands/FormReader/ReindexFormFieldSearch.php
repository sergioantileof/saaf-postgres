<?php

namespace App\Console\Commands\FormReader;

use App\Models\FormField;
use App\Services\FormReader\FormFieldMatcher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Recalcula las columnas de búsqueda (key_type, search_value) de form_fields.
 *
 * Ejecutar:
 *  - una vez después de la migración 2026_11_08_000002 (registros existentes);
 *  - cada vez que se cambien los patrones config('form_reader.search.*_keys').
 *
 *   php artisan form-reader:reindex-search
 *   php artisan form-reader:reindex-search --only-missing   (sólo campos sin calcular)
 */
class ReindexFormFieldSearch extends Command
{
    protected $signature = 'form-reader:reindex-search
        {--only-missing : Procesar sólo campos que aún no tienen key_type ni search_value}
        {--chunk=1000 : Registros por bloque}';

    protected $description = 'Recalcula las columnas de búsqueda por RUT/póliza de los campos transcritos';

    public function handle(FormFieldMatcher $matcher): int
    {
        $chunk = max(100, (int) $this->option('chunk'));

        $query = FormField::query()->select(['id', 'key', 'value', 'key_type', 'search_value']);
        if ($this->option('only-missing')) {
            $query->whereNull('key_type')->whereNull('search_value');
        }

        $total = (clone $query)->count();
        if ($total === 0) {
            $this->info('No hay campos para procesar.');

            return self::SUCCESS;
        }

        $this->info("Procesando {$total} campo(s)...");
        $bar = $this->output->createProgressBar($total);
        $changed = 0;

        try {
            $query->chunkById($chunk, function ($fields) use ($matcher, $bar, &$changed) {
                DB::transaction(function () use ($fields, $matcher, $bar, &$changed) {
                    foreach ($fields as $field) {
                        $cols = $matcher->searchColumns((string) $field->key, $field->value);

                        // Sólo se escribe si cambió algo (UPDATE directo: no altera updated_at).
                        if ($cols['key_type'] !== $field->key_type || $cols['search_value'] !== $field->search_value) {
                            DB::table('form_fields')->where('id', $field->id)->update($cols);
                            $changed++;
                        }
                        $bar->advance();
                    }
                });
            });
        } catch (Throwable $e) {
            $this->newLine();
            $this->error('Error recalculando columnas de búsqueda: '.$e->getMessage());

            return self::FAILURE;
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Listo. Campos actualizados: {$changed} de {$total}.");

        return self::SUCCESS;
    }
}

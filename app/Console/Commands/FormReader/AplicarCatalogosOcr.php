<?php

namespace App\Console\Commands\FormReader;

use App\Models\FormField;
use App\Services\FormReader\Catalogos\CatalogoRepositorio;
use App\Services\FormReader\Catalogos\FormCatalogResolver;
use Illuminate\Console\Command;
use Throwable;
use App\Services\FormReader\Catalogos\IndiceEmpresa;

/**
 * Recalcula la asociación campo → catálogo de los campos ya transcritos
 * (útil después de importar o actualizar catálogos, o al cambiar las reglas).
 *
 *   php artisan form-reader:catalogos-aplicar
 *   php artisan form-reader:catalogos-aplicar --documento=123
 *   php artisan form-reader:catalogos-aplicar --solo-pendientes   # sólo campos sin ID de catálogo
 */
class AplicarCatalogosOcr extends Command
{
    protected $signature = 'form-reader:catalogos-aplicar
        {--documento= : ID de un documento}
        {--solo-pendientes : Sólo campos sin ID de catálogo}';

    protected $description = 'Asocia los campos transcritos con sus catálogos (tabla auxiliares)';

    public function handle(FormCatalogResolver $resolver, CatalogoRepositorio $repo): int
    {
        foreach (array_keys((array) config('form_reader_catalogos.catalogos')) as $catalogo) {
            $repo->limpiarCache($catalogo);
        }

        $query = FormField::query()
            ->when($this->option('documento'), fn ($q, $id) => $q->where('form_document_id', $id))
            ->when($this->option('solo-pendientes'), fn ($q) => $q->whereNull('catalogo_id'))
            // Los datos elegidos manualmente por un usuario no se tocan.
            ->where(fn ($q) => $q->whereNull('catalogo_metodo')->orWhere('catalogo_metodo', '!=', FormCatalogResolver::MANUAL));

        $total = 0;
        $asociados = 0;

        try {
            $indiceEmpresa = app(IndiceEmpresa::class);
            $query->select(['id', 'form_document_id', 'key', 'value', 'catalogo', 'catalogo_id'])->chunkById(500, function ($campos) use ($resolver, $indiceEmpresa, &$total, &$asociados) {
                foreach ($campos as $campo) {
                    $cols = IndiceEmpresa::esCampo($campo->key)
                        ? $indiceEmpresa->columnasDelDocumento((int) $campo->form_document_id, $campo->value)
                        : $resolver->columnas($campo->key, $campo->value);
                    // Actualización directa: no marca el campo como editado ni dispara eventos.
                    FormField::whereKey($campo->id)->update($cols);
                    $total++;
                    $asociados += $cols['catalogo_id'] !== null ? 1 : 0;
                }
            });
        } catch (Throwable $e) {
            $this->error('Error: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Campos revisados: {$total} · con ID de catálogo: {$asociados}");

        return self::SUCCESS;
    }
}

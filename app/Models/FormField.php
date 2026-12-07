<?php

namespace App\Models;

use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Services\FormReader\Catalogos\IndiceEmpresa;
use App\Services\FormReader\FormFieldMatcher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Par clave/valor transcrito de un formulario.
 *  - key   : título del campo impreso en el formulario
 *  - value : contenido que escribió la persona
 */
class FormField extends Model
{
    protected $fillable = [
        'form_document_id', 'page_number', 'position', 'key', 'value', 'key_type', 'search_value', 'original_key',
        'original_value', 'confidence', 'legible', 'notes', 'is_edited', 'is_manual',
        'edited_by', 'edited_at',
        'catalogo', 'catalogo_id', 'catalogo_glosa', 'catalogo_metodo', 'catalogo_score',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'float',
            'legible'    => 'boolean',
            'is_edited'  => 'boolean',
            'is_manual'  => 'boolean',
            'edited_at'  => 'datetime',
            'catalogo_score' => 'float',
        ];
    }

    /**
     * Mantiene al día las columnas de búsqueda (key_type / search_value)
     * cada vez que se crea o edita un campo desde Eloquent.
     */
    protected static function booted(): void
    {
        static::saving(function (FormField $field) {
            if ($field->isDirty(['key', 'value']) || ! $field->exists) {
                $field->fill(app(FormFieldMatcher::class)->searchColumns((string) $field->key, $field->value));
                // Vuelve a buscar el valor en su catálogo (auxiliares) con el texto corregido,
                // salvo que un usuario haya elegido el dato manualmente para ese mismo catálogo.
                $resolver = app(FormCatalogResolver::class);
                $esManual = $field->catalogo_metodo === FormCatalogResolver::MANUAL
                    && $field->catalogo === $resolver->catalogoPara((string) $field->key);
                if (! $esManual) {
                    // "Indice Empresa": se busca por RUT de la empresa + índice, no por el valor solo.
                    $field->fill(IndiceEmpresa::esCampo((string) $field->key) && $field->form_document_id
                        ? app(IndiceEmpresa::class)->columnasDelDocumento((int) $field->form_document_id, $field->value)
                        : $resolver->columnas((string) $field->key, $field->value));
                }
            }
        });
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(FormDocument::class, 'form_document_id');
    }

    /**
     * Nivel de alerta según los umbrales configurados.
     * Un campo corregido por un usuario deja de tener alerta.
     *
     * @return 'ok'|'warning'|'danger'
     */
    public function alertLevel(): string
    {
        if ($this->is_edited || $this->is_manual || $this->confidence === null) {
            return 'ok';
        }

        return self::levelFor($this->confidence, $this->legible);
    }

    public static function levelFor(?float $confidence, bool $legible = true): string
    {
        if ($confidence === null) {
            return 'ok';
        }
        if (! $legible || $confidence < (float) config('form_reader.confidence.danger')) {
            return 'danger';
        }
        if ($confidence < (float) config('form_reader.confidence.warning')) {
            return 'warning';
        }

        return 'ok';
    }

    /** Nombre legible del catálogo asociado (config form_reader_catalogos). */
    public function catalogoNombre(): ?string
    {
        return $this->catalogo ? (config("form_reader_catalogos.catalogos.{$this->catalogo}.nombre") ?? $this->catalogo) : null;
    }
}

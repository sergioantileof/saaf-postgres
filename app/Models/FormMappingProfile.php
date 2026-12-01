<?php

namespace App\Models;

use App\Support\FormReader\Texto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Plantilla de relación entre claves de formulario y campos de Deuda.
 * Puede haber una por tipo de formulario (patron_titulo) y una predeterminada.
 */
class FormMappingProfile extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'patron_titulo', 'es_predeterminada', 'activo', 'updated_by'];

    protected function casts(): array
    {
        return ['es_predeterminada' => 'boolean', 'activo' => 'boolean'];
    }

    public function mappings(): HasMany
    {
        return $this->hasMany(FormFieldMapping::class)->orderBy('orden')->orderBy('id');
    }

    /**
     * Plantilla que corresponde a un documento: la primera activa cuyo patrón esté contenido
     * en el título del formulario; si ninguna calza, la predeterminada.
     */
    public static function paraDocumento(FormDocument $document): ?self
    {
        $titulo = Texto::normalizar((string) $document->form_title);
        $activas = static::where('activo', true)->orderByDesc('es_predeterminada')->orderBy('id')->get();

        if ($titulo !== '') {
            foreach ($activas as $perfil) {
                $patron = Texto::normalizar((string) $perfil->patron_titulo);
                if ($patron !== '' && str_contains($titulo, $patron)) {
                    return $perfil;
                }
            }
        }

        return $activas->firstWhere('es_predeterminada', true) ?? $activas->first();
    }
}

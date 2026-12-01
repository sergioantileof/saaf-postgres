<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Campo de la tabla Deuda (catálogo cargado desde el Excel con DeudaCamposSeeder).
 */
class DeudaCampo extends Model
{
    public const TIPOS = [
        'texto'   => 'Texto',
        'rut'     => 'RUT',
        'numero'  => 'Número entero',
        'decimal' => 'Decimal',
        'fecha'   => 'Fecha',
        'hora'    => 'Hora',
        'matriz'  => 'Lista de valores',
    ];

    protected $fillable = ['titulo', 'nombre_campo', 'tipo', 'largo', 'es_calculado', 'activo', 'orden'];

    protected function casts(): array
    {
        return ['largo' => 'integer', 'es_calculado' => 'boolean', 'activo' => 'boolean'];
    }

    public function mappings(): HasMany
    {
        return $this->hasMany(FormFieldMapping::class);
    }

    /** Campos que se pueden relacionar (columnas reales, activas). */
    public function scopeMapeables(Builder $q): Builder
    {
        return $q->where('activo', true)->where('es_calculado', false);
    }

    public function tipoLabel(): string
    {
        return self::TIPOS[$this->tipo] ?? ucfirst($this->tipo);
    }

    /** Texto para listas desplegables: "Póliza (poliza) · Texto · 255". */
    public function etiqueta(): string
    {
        return "{$this->titulo} ({$this->nombre_campo}) · {$this->tipoLabel()}".($this->largo > 0 ? " · {$this->largo}" : '');
    }

    /** Campos DV (dígito verificador): texto de largo 1 cuyo nombre empieza con "dv" o termina en "_dv". */
    public function esDv(): bool
    {
        return $this->largo === 1 && (str_starts_with($this->nombre_campo, 'dv') || str_ends_with($this->nombre_campo, '_dv'));
    }
}

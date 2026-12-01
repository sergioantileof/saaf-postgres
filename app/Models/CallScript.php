<?php

namespace App\Models;

use App\Enums\ScriptMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Guion que el bot lee en el llamado.
 *
 * @property ScriptMode $mode
 * @property array|null $questions
 */
class CallScript extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'code', 'description', 'mode', 'body', 'questions', 'closing_message',
        'conversation_instructions', 'voice', 'language', 'is_active', 'version',
        'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'mode' => ScriptMode::class,
            'questions' => 'array',
            'is_active' => 'boolean',
            'version' => 'integer',
        ];
    }

    /** Variables disponibles para usar dentro del guion */
    public const PLACEHOLDERS = [
        '{nombre}' => 'Nombre del deudor',
        '{primer_nombre}' => 'Primer nombre',
        '{rut}' => 'RUT del deudor',
        '{monto}' => 'Monto adeudado (formato $ 1.234.567)',
        '{monto_palabras}' => 'Monto en palabras (para que la voz lo lea mejor)',
        '{fecha_vencimiento}' => 'Fecha de vencimiento (ej: 15 de octubre de 2026)',
        '{dias_mora}' => 'Días de mora',
        '{documento}' => 'Número de documento',
        '{empresa}' => 'Nombre de la empresa',
    ];

    public function cases(): HasMany
    {
        return $this->hasMany(CallCase::class);
    }

    public function calls(): HasMany
    {
        return $this->hasMany(Call::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Preguntas limpias (sin vacíos) */
    public function questionList(): array
    {
        return array_values(array_filter(array_map('trim', $this->questions ?? []), fn ($q) => $q !== ''));
    }
}

<?php

namespace App\Models;

use App\Enums\Speaker;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallTranscript extends Model
{
    protected $fillable = ['call_id', 'sequence', 'speaker', 'content', 'confidence', 'step', 'spoken_at'];

    protected function casts(): array
    {
        return [
            'speaker' => Speaker::class,
            'confidence' => 'float',
            'spoken_at' => 'datetime',
        ];
    }

    public function call(): BelongsTo
    {
        return $this->belongsTo(Call::class);
    }

    /** true si el reconocimiento de voz tuvo baja confianza (mostrar advertencia en la vista) */
    public function isLowConfidence(float $threshold = 0.6): bool
    {
        return $this->confidence !== null && $this->confidence < $threshold;
    }
}

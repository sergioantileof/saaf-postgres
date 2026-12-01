<?php

namespace App\Models;

use App\Enums\CallStatus;
use App\Enums\ScriptMode;
use App\Enums\Speaker;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Intento de llamada.
 *
 * @property CallStatus $status
 * @property ScriptMode $mode
 */
class Call extends Model
{
    protected $fillable = [
        'call_case_id', 'call_script_id', 'mode', 'twilio_call_sid', 'status', 'answered_by',
        'from_number', 'to_number', 'started_at', 'answered_at', 'ended_at', 'duration_seconds',
        'recording_sid', 'recording_url', 'recording_duration', 'current_step', 'customer_turns',
        'rendered_script', 'error_code', 'error_message', 'concluded', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'status' => CallStatus::class,
            'mode' => ScriptMode::class,
            'started_at' => 'datetime',
            'answered_at' => 'datetime',
            'ended_at' => 'datetime',
            'concluded' => 'boolean',
            'meta' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Call $call) {
            $call->uuid ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function callCase(): BelongsTo
    {
        return $this->belongsTo(CallCase::class);
    }

    public function script(): BelongsTo
    {
        return $this->belongsTo(CallScript::class, 'call_script_id');
    }

    public function transcripts(): HasMany
    {
        return $this->hasMany(CallTranscript::class)->orderBy('sequence');
    }

    public function conclusion(): HasOne
    {
        return $this->hasOne(CallConclusion::class);
    }

    /**
     * Agrega un turno a la transcripción.
     * La secuencia se calcula dentro de una transacción con bloqueo para evitar
     * duplicados si Twilio envía webhooks casi simultáneos.
     */
    public function addTranscript(Speaker $speaker, string $content, ?float $confidence = null, ?int $step = null): CallTranscript
    {
        return DB::transaction(function () use ($speaker, $content, $confidence, $step) {
            // Bloquea la fila de la llamada mientras se calcula la secuencia
            self::query()->whereKey($this->getKey())->lockForUpdate()->first();

            $next = (int) $this->transcripts()->max('sequence') + 1;

            return $this->transcripts()->create([
                'sequence' => $next,
                'speaker' => $speaker->value,
                'content' => trim($content),
                'confidence' => $confidence,
                'step' => $step,
                'spoken_at' => now(),
            ]);
        });
    }

    /** Transcripción en texto plano "Bot: ... / Cliente: ..." para enviar a Claude */
    public function transcriptAsText(): string
    {
        return $this->transcripts
            ->map(fn (CallTranscript $t) => $t->speaker->label().': '.$t->content)
            ->implode("\n");
    }

    public function wasAnsweredByHuman(): bool
    {
        return $this->answered_at !== null && ! str_starts_with((string) $this->answered_by, 'machine');
    }
}

<?php

namespace App\Models;

use App\Enums\CallCaseStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Caso pendiente de gestión telefónica.
 *
 * @property CallCaseStatus $status
 */
class CallCase extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'call_script_id', 'debtor_id', 'debtor_name', 'debtor_rut', 'phone', 'amount_due',
        'due_date', 'document_ref', 'variables', 'status', 'priority', 'attempts',
        'last_attempt_at', 'next_attempt_at', 'last_outcome', 'legal_hold', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => CallCaseStatus::class,
            'variables' => 'array',
            'amount_due' => 'decimal:2',
            'due_date' => 'date',
            'last_attempt_at' => 'datetime',
            'next_attempt_at' => 'datetime',
            'legal_hold' => 'boolean',
            'attempts' => 'integer',
            'priority' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CallCase $case) {
            $case->uuid ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function script(): BelongsTo
    {
        return $this->belongsTo(CallScript::class, 'call_script_id');
    }

    public function calls(): HasMany
    {
        return $this->hasMany(Call::class)->latest('id');
    }

    public function latestCall(): HasOne
    {
        return $this->hasOne(Call::class)->latestOfMany();
    }

    public function conclusions(): HasMany
    {
        return $this->hasMany(CallConclusion::class)->latest('id');
    }

    public function latestConclusion(): HasOne
    {
        return $this->hasOne(CallConclusion::class)->latestOfMany();
    }

    /** Casos que el despachador puede tomar en este momento */
    public function scopeDialable(Builder $query): Builder
    {
        return $query
            ->whereIn('status', CallCaseStatus::dialable())
            ->where('legal_hold', false)
            ->where(fn (Builder $q) => $q->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', now()));
    }

    /** Días de mora a la fecha */
    public function daysOverdue(): int
    {
        return $this->due_date ? max(0, (int) $this->due_date->startOfDay()->diffInDays(now()->startOfDay())) : 0;
    }
}

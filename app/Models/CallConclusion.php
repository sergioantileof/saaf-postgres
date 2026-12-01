<?php

namespace App\Models;

use App\Enums\CallOutcome;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallConclusion extends Model
{
    protected $fillable = [
        'call_id', 'call_case_id', 'outcome', 'summary', 'customer_sentiment', 'promised_amount',
        'promised_date', 'requires_human_followup', 'followup_reason', 'key_points', 'confidence',
        'model', 'raw_response', 'reviewed_by', 'reviewed_at', 'reviewer_notes',
    ];

    protected function casts(): array
    {
        return [
            'outcome' => CallOutcome::class,
            'promised_amount' => 'decimal:2',
            'promised_date' => 'date',
            'requires_human_followup' => 'boolean',
            'key_points' => 'array',
            'raw_response' => 'array',
            'confidence' => 'float',
            'reviewed_at' => 'datetime',
        ];
    }

    public function call(): BelongsTo
    {
        return $this->belongsTo(Call::class);
    }

    public function callCase(): BelongsTo
    {
        return $this->belongsTo(CallCase::class);
    }
}

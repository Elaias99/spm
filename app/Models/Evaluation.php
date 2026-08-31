<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    protected $fillable = [
        'child_id',
        'assessment_form_id',
        'user_id',
        'status',
        'respondent_name',
        'respondent_relationship',
        'started_at',
        'completed_at',
        'clinical_notes',
        'result_snapshot',
        'calculated_at'
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'calculated_at' => 'datetime',
            'result_snapshot' => 'array',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function assessmentForm(): BelongsTo
    {
        return $this->belongsTo(AssessmentForm::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(EvaluationAnswer::class);
    }

    

}
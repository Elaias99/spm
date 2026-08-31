<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Section extends Model
{
    protected $fillable = [
        'assessment_form_id',
        'name',
        'code',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    public function assessmentForm(): BelongsTo
    {
        return $this->belongsTo(AssessmentForm::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }



}
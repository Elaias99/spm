<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentForm extends Model
{
    protected $fillable = [
        'name',
        'code',
        'context',
        'age_min_months',
        'age_max_months',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'age_min_months' => 'integer',
            'age_max_months' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }


}
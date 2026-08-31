<?php

namespace Database\Seeders;

use App\Models\AssessmentForm;
use Illuminate\Database\Seeder;

class AssessmentFormSeeder extends Seeder
{
    public function run(): void
    {
        AssessmentForm::updateOrCreate(
            [
                'code' => 'child_home',
            ],
            [
                'name' => 'SPM-2 Hogar 5–12 años',
                'context' => 'home',
                'age_min_months' => 60,
                'age_max_months' => 155,
                'is_active' => true,
            ]
        );

        AssessmentForm::updateOrCreate(
            [
                'code' => 'child_school',
            ],
            [
                'name' => 'SPM-2 Escolar 5–12 años',
                'context' => 'school',
                'age_min_months' => 60,
                'age_max_months' => 155,
                'is_active' => true,
            ]
        );
    }
}
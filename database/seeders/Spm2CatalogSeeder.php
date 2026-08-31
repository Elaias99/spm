<?php

namespace Database\Seeders;

use App\Models\AssessmentForm;
use App\Models\Question;
use App\Models\Section;
use Illuminate\Database\Seeder;
use RuntimeException;

class Spm2CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/spm2/child-school.json');

        if (! file_exists($path)) {
            throw new RuntimeException("No se encontró: {$path}");
        }

        $catalog = json_decode(
            file_get_contents($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $form = AssessmentForm::query()
            ->where('code', $catalog['assessment_form_code'])
            ->firstOrFail();

        foreach ($catalog['sections'] as $sectionData) {

            $section = Section::updateOrCreate(
                [
                    'assessment_form_id' => $form->id,
                    'code' => $sectionData['code'],
                ],
                [
                    'name' => $sectionData['name'],
                    'position' => $sectionData['position'],
                ]
            );

            foreach ($sectionData['questions'] as $questionData) {

                Question::updateOrCreate(
                    [
                        'section_id' => $section->id,
                        'item_number' => $questionData['item_number'],
                    ],
                    [
                        'description' => $questionData['description'],
                        'position' => $questionData['position'],
                    ]
                );
            }
        }
    }
}
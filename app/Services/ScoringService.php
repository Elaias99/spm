<?php

namespace App\Services;

use App\Models\Evaluation;
use Illuminate\Support\Collection;
use RuntimeException;

class ScoringService
{
    public function calculate(Evaluation $evaluation): array
    {
        $evaluation->load([
            'child',
            'answers',
            'assessmentForm.sections.questions',
        ]);

        $this->ensureEvaluationIsComplete($evaluation);

        $formCode = $evaluation->assessmentForm->code;

        $rules = $this->loadJson(
            database_path('data/spm2/scoring-rules.json')
        );

        $norms = $this->loadJson(
            database_path('data/spm2/norms.json')
        );

        $composites = $this->loadJson(
            database_path('data/spm2/composites.json')
        );


        $this->ensureVerified(
            $rules,
            'reglas de puntuación'
        );

        $this->ensureVerified(
            $norms,
            'tablas normativas'
        );


        $formRules =
            $rules['forms'][$formCode] ?? null;

        $formNorms =
            $norms['forms'][$formCode] ?? null;


        if (!$formRules) {
            throw new RuntimeException(
                "No existen reglas de puntuación para {$formCode}."
            );
        }


        if (!$formNorms) {
            throw new RuntimeException(
                "No existen normas para {$formCode}."
            );
        }


        $answersByQuestion = $evaluation
            ->answers
            ->keyBy('question_id');


        $scaleResults = collect();


        foreach ($evaluation->assessmentForm->sections as $section) {

            $rawScore = 0;


            foreach ($section->questions as $question) {

                $answer =
                    $answersByQuestion->get($question->id);


                if (!$answer) {
                    throw new RuntimeException(
                        "La pregunta {$question->item_number} no tiene respuesta."
                    );
                }


                $rawScore += $this->scoreQuestion(
                    $question->item_number,
                    $answer->response,
                    $formRules
                );
            }


            $normalized = $this->lookupNorm(
                $section->code,
                $rawScore,
                $formNorms
            );


            $scaleResults->put(
                $section->code,
                [
                    'code' => $section->code,
                    'name' => $section->name,

                    'raw_score' => $rawScore,

                    't_score' =>
                        $normalized['t_score'],

                    'percentile' =>
                        $normalized['percentile'],

                    'classification' =>
                        $normalized['classification']
                        ?? null,
                ]
            );
        }


        $this->appendCompositeScores(
            $scaleResults,
            $composites,
            $formNorms
        );


        return [
            'evaluation_id' => $evaluation->id,

            'form' => [
                'id' => $evaluation->assessmentForm->id,
                'code' => $formCode,
                'name' => $evaluation->assessmentForm->name,
            ],

            'child' => [
                'id' => $evaluation->child->id,

                'name' =>
                    $evaluation->child->first_name
                    .' '.
                    $evaluation->child->last_name,

                'birth_date' =>
                    $evaluation->child
                        ->birth_date
                        ?->format('Y-m-d'),
            ],

            'scales' =>
                $scaleResults->values()->all(),

            'metadata' => [
                'rules_version' =>
                    $rules['version'] ?? null,

                'norms_version' =>
                    $norms['version'] ?? null,

                'calculated_at' =>
                    now()->toIso8601String(),
            ],
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Validar evaluación
    |--------------------------------------------------------------------------
    */

    private function ensureEvaluationIsComplete(
        Evaluation $evaluation
    ): void {

        $questions = $evaluation
            ->assessmentForm
            ->sections
            ->flatMap(
                fn ($section) =>
                    $section->questions
            );


        $questionIds =
            $questions->pluck('id');


        $answeredIds =
            $evaluation
                ->answers
                ->pluck('question_id')
                ->unique();


        $missing =
            $questionIds->diff($answeredIds);


        if ($missing->isNotEmpty()) {

            throw new RuntimeException(
                'La evaluación todavía tiene preguntas sin responder.'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Puntuar una pregunta
    |--------------------------------------------------------------------------
    */

    private function scoreQuestion(
        int $itemNumber,
        string $response,
        array $formRules
    ): int {

        $itemRules =
            $formRules['item_overrides']
                [(string) $itemNumber]
            ?? $formRules['default_response_scores']
            ?? null;


        if (!$itemRules) {
            throw new RuntimeException(
                "No existe regla para el ítem {$itemNumber}."
            );
        }


        if (
            !array_key_exists(
                $response,
                $itemRules
            )
        ) {
            throw new RuntimeException(
                "La respuesta {$response} no tiene puntuación."
            );
        }


        $score = $itemRules[$response];


        if (!is_int($score)) {
            throw new RuntimeException(
                "La puntuación del ítem {$itemNumber} no está configurada."
            );
        }


        return $score;
    }


    /*
    |--------------------------------------------------------------------------
    | Buscar norma
    |--------------------------------------------------------------------------
    */

    private function lookupNorm(
        string $scale,
        int $rawScore,
        array $formNorms
    ): array {

        $rows =
            $formNorms['scales'][$scale]
            ?? null;


        if (!$rows) {
            throw new RuntimeException(
                "No existe tabla normativa para {$scale}."
            );
        }


        foreach ($rows as $row) {

            if (
                (int) $row['raw_score']
                === $rawScore
            ) {
                return $row;
            }
        }


        throw new RuntimeException(
            "No existe conversión normativa para {$scale} con raw score {$rawScore}."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Composites
    |--------------------------------------------------------------------------
    */

    private function appendCompositeScores(
        Collection $scaleResults,
        array $composites,
        array $formNorms
    ): void {

        foreach (
            $composites['composites'] ?? []
            as $composite
        ) {

            $sourceCodes =
                $composite['source_sections']
                ?? [];


            $rawScore = collect($sourceCodes)
                ->sum(function ($code) use ($scaleResults) {

                    return $scaleResults
                        ->get($code)['raw_score']
                        ?? 0;

                });


            $normalized =
                $this->lookupNorm(
                    $composite['code'],
                    $rawScore,
                    $formNorms
                );


            $scaleResults->put(
                $composite['code'],
                [
                    'code' =>
                        $composite['code'],

                    'name' =>
                        $composite['name'],

                    'raw_score' =>
                        $rawScore,

                    't_score' =>
                        $normalized['t_score'],

                    'percentile' =>
                        $normalized['percentile'],

                    'classification' =>
                        $normalized['classification']
                        ?? null,

                    'is_composite' => true,
                ]
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | JSON
    |--------------------------------------------------------------------------
    */

    private function loadJson(
        string $path
    ): array {

        if (!file_exists($path)) {

            throw new RuntimeException(
                "No se encontró el archivo {$path}."
            );
        }


        return json_decode(
            file_get_contents($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }


    private function ensureVerified(
        array $data,
        string $label
    ): void {

        if (
            ($data['status'] ?? null)
            !== 'verified'
        ) {

            throw new RuntimeException(
                "Las {$label} todavía no han sido verificadas."
            );
        }
    }
}
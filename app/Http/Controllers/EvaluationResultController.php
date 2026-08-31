<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Services\ScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EvaluationResultController extends Controller
{
    public function __construct(
        private readonly ScoringService $scoringService
    ) {
    }


    /*
    |--------------------------------------------------------------------------
    | Calcular
    |--------------------------------------------------------------------------
    */

    public function calculate(
        Evaluation $evaluation
    ) {

        try {

            $result =
                $this->scoringService
                    ->calculate($evaluation);


            DB::transaction(
                function () use (
                    $evaluation,
                    $result
                ) {

                    $evaluation->update([
                        'result_snapshot' =>
                            $result,

                        'calculated_at' =>
                            now(),

                        'completed_at' =>
                            $evaluation->completed_at
                            ?? now(),

                        'status' =>
                            'calculated',
                    ]);

                }
            );


            return redirect()
                ->route(
                    'evaluations.results',
                    $evaluation
                );

        }
        catch (RuntimeException $exception) {

            return redirect()
                ->route(
                    'evaluations.review',
                    $evaluation
                )
                ->with(
                    'scoring_error',
                    $exception->getMessage()
                );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Mostrar resultados
    |--------------------------------------------------------------------------
    */

    public function show(
        Evaluation $evaluation
    ) {

        $evaluation->load([
            'child',
            'assessmentForm',
        ]);


        if (!$evaluation->result_snapshot) {

            return redirect()
                ->route(
                    'evaluations.review',
                    $evaluation
                )
                ->with(
                    'scoring_error',
                    'Esta evaluación todavía no ha sido calculada.'
                );
        }


        $result =
            $evaluation->result_snapshot;


        return view(
            'evaluations.results',
            compact(
                'evaluation',
                'result'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Guardar observaciones
    |--------------------------------------------------------------------------
    */

    public function updateNotes(
        Request $request,
        Evaluation $evaluation
    ) {

        $data = $request->validate([
            'clinical_notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);


        $evaluation->update([
            'clinical_notes' =>
                $data['clinical_notes']
                ?? null,
        ]);


        return redirect()
            ->route(
                'evaluations.results',
                $evaluation
            )
            ->with(
                'success',
                'Observaciones guardadas correctamente.'
            );
    }
}
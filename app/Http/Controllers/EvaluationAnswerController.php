<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\EvaluationAnswer;
use App\Models\Question;
use Illuminate\Http\Request;

class EvaluationAnswerController extends Controller
{
    public function store(Request $request, Evaluation $evaluation)
    {
        $data = $request->validate([
            'question_id' => [
                'required',
                'integer',
            ],

            'response' => [
                'required',
                'in:never,occasionally,frequently,always',
            ],
        ]);


        $question = Question::query()
            ->where('id', $data['question_id'])

            ->whereHas('section', function ($query) use ($evaluation) {
                $query->where(
                    'assessment_form_id',
                    $evaluation->assessment_form_id
                );
            })

            ->firstOrFail();


        $answer = EvaluationAnswer::updateOrCreate(
            [
                'evaluation_id' => $evaluation->id,
                'question_id' => $question->id,
            ],
            [
                'response' => $data['response'],
            ]
        );


        if ($evaluation->status === 'draft') {
            $evaluation->update([
                'status' => 'in_progress',
            ]);
        }


        return response()->json([
            'success' => true,
            'answer_id' => $answer->id,
        ]);
    }
}
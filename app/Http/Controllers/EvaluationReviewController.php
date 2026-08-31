<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;

class EvaluationReviewController extends Controller
{
    public function show(Evaluation $evaluation)
    {
        $evaluation->load([
            'child',
            'answers',
            'assessmentForm.sections' => fn ($query) =>
                $query->orderBy('position'),

            'assessmentForm.sections.questions' => fn ($query) =>
                $query->orderBy('position'),
        ]);

        $sections = $evaluation->assessmentForm->sections;

        $totalQuestions = $sections->sum(
            fn ($section) => $section->questions->count()
        );

        $totalAnswered = $evaluation->answers->count();

        $sectionSummary = $sections->map(function ($section) use ($evaluation) {

            $questionIds = $section->questions->pluck('id');

            $answered = $evaluation->answers
                ->whereIn('question_id', $questionIds)
                ->count();

            return [
                'section' => $section,
                'answered' => $answered,
                'total' => $questionIds->count(),
            ];
        });

        $isComplete = $totalAnswered === $totalQuestions;

        return view('evaluations.review', compact(
            'evaluation',
            'sectionSummary',
            'totalQuestions',
            'totalAnswered',
            'isComplete'
        ));
    }
}
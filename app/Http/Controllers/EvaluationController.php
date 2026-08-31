<?php

namespace App\Http\Controllers;

use App\Models\AssessmentForm;
use App\Models\Child;
use Illuminate\Http\Request;
use App\Models\Evaluation;

class EvaluationController extends Controller
{
    public function create()
    {
        return view('evaluations.create');
    }

    public function storeChild(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'sex'        => ['required', 'in:male,female'],
            'notes'      => ['nullable', 'string', 'max:2000'],
        ]);

        $child = Child::create($data);

        return redirect()
            ->route('evaluations.form', $child);
    }


    public function selectForm(Child $child)
    {
        $forms = AssessmentForm::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('evaluations.form', compact('child', 'forms'));
    }



    public function storeForm(Request $request, Child $child)
    {
        $data = $request->validate([
            'assessment_form_id' => [
                'required',
                'exists:assessment_forms,id',
            ],
        ]);

        $evaluation = Evaluation::create([
            'child_id' => $child->id,
            'assessment_form_id' => $data['assessment_form_id'],
            'user_id' => null,
            'status' => 'draft',
            'started_at' => now(),
        ]);

        return redirect()
            ->route('evaluations.questionnaire', $evaluation);
    }

    public function questionnaire(Evaluation $evaluation)
    {
        $evaluation->load([
            'child',
            'answers',
            'assessmentForm.sections' => fn ($query) =>
                $query->orderBy('position'),

            'assessmentForm.sections.questions' => fn ($query) =>
                $query->orderBy('position'),
        ]);

        $savedAnswers = $evaluation->answers
            ->pluck('response', 'question_id');

        return view(
            'evaluations.questionnaire',
            compact('evaluation', 'savedAnswers')
        );
    }



}
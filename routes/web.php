<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EvaluationAnswerController;
use App\Http\Controllers\EvaluationReviewController;
use App\Http\Controllers\EvaluationResultController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/evaluations/create', [EvaluationController::class, 'create'])
    ->name('evaluations.create');



Route::post('/evaluations/child', [EvaluationController::class, 'storeChild'])
    ->name('evaluations.child.store');



Route::get('/evaluations/{child}/form', [EvaluationController::class, 'selectForm'])
    ->name('evaluations.form');

Route::post('/evaluations/{child}/form', [EvaluationController::class, 'storeForm'])
    ->name('evaluations.form.store');

Route::get(
    '/evaluations/{evaluation}/questionnaire',
    [EvaluationController::class, 'questionnaire']
)->name('evaluations.questionnaire');

Route::post(
    '/evaluations/{evaluation}/answers',
    [EvaluationAnswerController::class, 'store']
)->name('evaluations.answers.store');


Route::get(
    '/evaluations/{evaluation}/review',
    [EvaluationReviewController::class, 'show']
)->name('evaluations.review');




Route::post(
    '/evaluations/{evaluation}/calculate',
    [EvaluationResultController::class, 'calculate']
)->name('evaluations.calculate');


Route::get(
    '/evaluations/{evaluation}/results',
    [EvaluationResultController::class, 'show']
)->name('evaluations.results');


Route::patch(
    '/evaluations/{evaluation}/results/notes',
    [EvaluationResultController::class, 'updateNotes']
)->name('evaluations.results.notes');
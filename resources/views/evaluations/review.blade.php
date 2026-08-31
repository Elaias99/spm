@extends('layouts.app')

@section('title', 'Revisar evaluación | SPM-2')

@section('content')

<main class="evaluation-page">

    <section class="evaluation-card">

        {{-- Header --}}
        <div class="page-heading">

            <a
                href="{{ route('evaluations.questionnaire', $evaluation) }}"
                class="back-button"
                aria-label="Volver al cuestionario"
            >
                ←
            </a>

            <div>
                <h1>Revisar evaluación</h1>

                <p>
                    {{ $evaluation->child->first_name }}
                    {{ $evaluation->child->last_name }}
                    ·
                    {{ $evaluation->assessmentForm->name }}
                </p>
            </div>

        </div>


        {{-- Estado general --}}
        <div class="review-status">

            @if($isComplete)

                <div class="alert alert-success">

                    <strong>
                        ✓ Evaluación completa
                    </strong>

                    <p>
                        {{ $totalAnswered }} de
                        {{ $totalQuestions }}
                        preguntas respondidas.
                    </p>

                </div>

            @else

                <div class="alert alert-warning">

                    <strong>
                        ⚠ Evaluación incompleta
                    </strong>

                    <p>
                        {{ $totalAnswered }} de
                        {{ $totalQuestions }}
                        preguntas respondidas.
                    </p>

                </div>

            @endif

        </div>


        {{-- Error de cálculo --}}
        @if(session('scoring_error'))

            <div class="alert alert-error">
                {{ session('scoring_error') }}
            </div>

        @endif


        {{-- Resumen --}}
        <div class="review-summary">

            <div class="review-summary-header">

                <div>
                    <h2>Resumen por sección</h2>

                    <p>
                        Comprueba que todas las secciones estén completas
                        antes de calcular los resultados.
                    </p>
                </div>

                <strong>
                    {{ $totalAnswered }} / {{ $totalQuestions }}
                </strong>

            </div>


            <div class="review-sections">

                @foreach($sectionSummary as $summary)

                    @php
                        $sectionComplete =
                            $summary['answered'] === $summary['total'];
                    @endphp

                    <div class="review-section-row">

                        <div class="review-section-name">

                            <span
                                class="review-section-icon
                                {{ $sectionComplete ? 'complete' : 'incomplete' }}"
                            >
                                {{ $sectionComplete ? '✓' : '!' }}
                            </span>

                            <span>
                                {{ $summary['section']->name }}
                            </span>

                        </div>


                        <strong>
                            {{ $summary['answered'] }}
                            /
                            {{ $summary['total'] }}
                        </strong>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- Acciones --}}
        <div class="form-actions">

            <a
                href="{{ route('evaluations.questionnaire', $evaluation) }}"
                class="btn btn-secondary"
            >
                ← Volver al cuestionario
            </a>


            <form
                method="POST"
                action="{{ route('evaluations.calculate', $evaluation) }}"
            >
                @csrf

                <!-- <button
                    type="submit"
                    class="btn btn-primary"
                    @disabled(!$isComplete)
                >
                    Calcular resultados
                    <span>→</span>
                </button> -->

            </form>

        </div>

    </section>

</main>

@endsection
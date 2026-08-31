@extends('layouts.app')

@section('title', 'Cuestionario | SPM-2')

@section('content')

@php

    $sections = $evaluation
        ->assessmentForm
        ->sections;

    $totalQuestions = $sections->sum(
        fn ($section) => $section->questions->count()
    );

    $answeredCount = $savedAnswers->count();

    $initialPercentage = $totalQuestions > 0
        ? round(($answeredCount / $totalQuestions) * 100)
        : 0;

@endphp


<main
    id="questionnaire-app"
    class="questionnaire-page"
    data-review-url="{{ route('evaluations.review', $evaluation) }}"
    data-save-url="{{ route('evaluations.answers.store', $evaluation) }}"
    data-csrf-token="{{ csrf_token() }}"
    data-total-questions="{{ $totalQuestions }}"
>

    <section class="questionnaire-shell">


        {{-- =========================================================
             HEADER
        ========================================================== --}}

        <header class="questionnaire-header">

            <div class="questionnaire-heading">

                <button
                    type="button"
                    class="back-button"
                    onclick="history.back()"
                    aria-label="Volver"
                >
                    ←
                </button>


                <div>

                    <span class="questionnaire-eyebrow">
                        Evaluación SPM-2
                    </span>

                    <h1>
                        {{ $evaluation->assessmentForm->name }}
                    </h1>

                    <p>
                        {{ $evaluation->child->first_name }}
                        {{ $evaluation->child->last_name }}
                    </p>

                </div>

            </div>


            <div class="questionnaire-header-status">

                <div class="answered-summary">

                    <strong id="answered-counter">
                        {{ $answeredCount }} / {{ $totalQuestions }}
                    </strong>

                    <span>
                        preguntas respondidas
                    </span>

                </div>


                <div
                    id="global-save-state"
                    class="global-save-state saved"
                >
                    ✓ Todos los cambios guardados
                </div>

            </div>

        </header>



        {{-- =========================================================
             PROGRESO GENERAL
        ========================================================== --}}

        <div class="questionnaire-progress-wrapper">

            <div class="progress-track">

                <div
                    id="progress-fill"
                    class="progress-fill"
                    style="width: {{ $initialPercentage }}%"
                ></div>

            </div>

            <strong id="progress-percentage">
                {{ $initialPercentage }}%
            </strong>

        </div>



        @if($sections->isEmpty())

            <div class="questionnaire-empty">

                <h2>
                    Este formulario todavía no tiene preguntas cargadas.
                </h2>

                <p>
                    El contenido debe incorporarse antes de iniciar
                    la evaluación.
                </p>

            </div>

        @else


            <div class="questionnaire-workspace">


                {{-- =================================================
                     SIDEBAR
                ================================================== --}}

                <aside class="questionnaire-sidebar">

                    <div class="sidebar-heading">

                        <span>Secciones</span>

                        <strong>
                            {{ $sections->count() }}
                        </strong>

                    </div>


                    <nav class="section-navigation">

                        @foreach($sections as $sectionIndex => $section)

                            @php

                                $questionIds =
                                    $section->questions->pluck('id');

                                $completed =
                                    $questionIds->filter(
                                        fn ($id) =>
                                            $savedAnswers->has($id)
                                    )->count();

                            @endphp


                            <x-evaluations.section-nav-item
                                :section="$section"
                                :index="$sectionIndex"
                                :completed="$completed"
                            />

                        @endforeach

                    </nav>

                </aside>



                {{-- =================================================
                     CONTENIDO
                ================================================== --}}

                <div class="questionnaire-content">

                    <form
                        id="questionnaire-form"
                        autocomplete="off"
                    >

                        @foreach($sections as $sectionIndex => $section)


                            @php

                                $completed =
                                    $section
                                        ->questions
                                        ->filter(
                                            fn ($question) =>
                                                $savedAnswers->has(
                                                    $question->id
                                                )
                                        )
                                        ->count();

                            @endphp


                            <section
                                class="question-section
                                    {{ $sectionIndex === 0 ? 'active' : '' }}"

                                data-section="{{ $sectionIndex }}"
                            >


                                {{-- =====================================
                                     ENCABEZADO SECCIÓN
                                ====================================== --}}

                                <header class="question-section-header">

                                    <div>

                                        <span class="section-code">
                                            {{ $section->code }}
                                        </span>

                                        <h2>
                                            {{ $section->name }}
                                        </h2>

                                        <p>
                                            Selecciona una respuesta
                                            para cada afirmación.
                                        </p>

                                    </div>


                                    <div class="section-completion">

                                        <strong
                                            data-section-header-counter="{{ $sectionIndex }}"
                                        >
                                            {{ $completed }}
                                            /
                                            {{ $section->questions->count() }}
                                        </strong>

                                        <span>
                                            completadas
                                        </span>

                                    </div>

                                </header>



                                {{-- =====================================
                                     PREGUNTAS
                                ====================================== --}}

                                <div class="questions-list">

                                    @foreach($section->questions as $question)

                                        <x-evaluations.question-card

                                            :question="$question"

                                            :saved-response="
                                                $savedAnswers->get(
                                                    $question->id
                                                )
                                            "

                                        />

                                    @endforeach

                                </div>



                                {{-- =====================================
                                     NAVEGACIÓN
                                ====================================== --}}

                                <div class="questionnaire-actions">


                                    <button
                                        type="button"
                                        class="btn btn-secondary previous-section"

                                        data-section-index="{{ $sectionIndex }}"

                                        @disabled($sectionIndex === 0)
                                    >
                                        ← Anterior
                                    </button>



                                    @if(!$loop->last)

                                        <button
                                            type="button"
                                            class="btn btn-primary next-section"

                                            data-section-index="{{ $sectionIndex }}"
                                        >
                                            Siguiente sección
                                            <span>→</span>
                                        </button>

                                    @else

                                        <button
                                            type="button"
                                            class="btn btn-primary"

                                            id="review-questionnaire"
                                        >
                                            Revisar respuestas
                                            <span>→</span>
                                        </button>

                                    @endif


                                </div>

                            </section>

                        @endforeach

                    </form>

                </div>

            </div>

        @endif


        <div
            id="questionnaire-message"
            class="questionnaire-message"
            hidden
        ></div>


    </section>

</main>

@endsection
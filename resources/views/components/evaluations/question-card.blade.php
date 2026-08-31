@props([
    'question',
    'savedResponse' => null,
])

@php

    /*
    |--------------------------------------------------------------------------
    | Puntaje visible
    |--------------------------------------------------------------------------
    |
    | Ítems 1–70:
    | Nunca = 1
    | Ocasionalmente = 2
    | Frecuentemente = 3
    | Siempre = 4
    |
    | Ítems 71–80 (Participación social):
    | Se invierte la puntuación.
    |
    */

    $reverseScore =
        $question->item_number >= 71
        && $question->item_number <= 80;


    $options = $reverseScore
        ? [
            'never' => [
                'label' => 'Nunca',
                'points' => 4,
            ],

            'occasionally' => [
                'label' => 'Ocasionalmente',
                'points' => 3,
            ],

            'frequently' => [
                'label' => 'Frecuentemente',
                'points' => 2,
            ],

            'always' => [
                'label' => 'Siempre',
                'points' => 1,
            ],
        ]
        : [
            'never' => [
                'label' => 'Nunca',
                'points' => 1,
            ],

            'occasionally' => [
                'label' => 'Ocasionalmente',
                'points' => 2,
            ],

            'frequently' => [
                'label' => 'Frecuentemente',
                'points' => 3,
            ],

            'always' => [
                'label' => 'Siempre',
                'points' => 4,
            ],
        ];

@endphp


<article
    class="question-card"
    data-question-id="{{ $question->id }}"
    data-saved-value="{{ $savedResponse ?? '' }}"
>

    {{-- =========================================================
         PREGUNTA
    ========================================================== --}}

    <div class="question-card-header">

        <span class="question-number">
            {{ $question->item_number }}
        </span>


        <p class="question-text">
            {{ $question->description }}
        </p>

    </div>



    {{-- =========================================================
         RESPUESTAS
    ========================================================== --}}

    <div
        class="answer-grid"
        role="radiogroup"
        aria-label="Pregunta {{ $question->item_number }}"
    >

        @foreach($options as $value => $option)

            <label
                class="answer-choice"
                title="{{ $option['label'] }}"
            >

                <input
                    type="radio"

                    name="answers[{{ $question->id }}]"

                    value="{{ $value }}"

                    aria-label="{{ $option['label'] }}: {{ $option['points'] }} puntos"

                    @checked(
                        $savedResponse === $value
                    )
                >


                <span
                    class="answer-choice-radio"
                    aria-hidden="true"
                ></span>


                <span class="answer-points">
                    {{ $option['points'] }}
                </span>

            </label>

        @endforeach

    </div>



    {{-- =========================================================
         ESTADO DE GUARDADO
    ========================================================== --}}

    <div class="question-save-status">

        @if($savedResponse)

            <span class="saved">
                ✓ Guardado
            </span>

        @else

            <span>
                Sin responder
            </span>

        @endif

    </div>

</article>
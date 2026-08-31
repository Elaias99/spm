@extends('layouts.app')

@section('title', 'Seleccionar formulario | SPM-2')

@section('content')

<main class="evaluation-page">

    <section class="evaluation-card">

        <div class="page-heading">

            <button
                type="button"
                class="back-button"
                onclick="history.back()"
                aria-label="Volver"
            >
                ←
            </button>

            <div>
                <h1>Nueva evaluación</h1>

                <p>
                    Selecciona el formulario que deseas aplicar.
                </p>
            </div>

        </div>


        <x-evaluations.stepper :current="2" />


        <div class="form-section">

            <div class="section-title">
                <h2>Seleccionar formulario</h2>

                <p>
                    Evaluación para
                    <strong>
                        {{ $child->first_name }} {{ $child->last_name }}
                    </strong>
                </p>
            </div>


            <form
                method="POST"
                action="{{ route('evaluations.form.store', $child) }}"
            >
                @csrf

                <div class="assessment-options">

                    @foreach($forms as $form)

                        <label class="assessment-option">

                            <input
                                type="radio"
                                name="assessment_form_id"
                                value="{{ $form->id }}"
                                required
                            >

                            <div>
                                <strong>
                                    {{ $form->name }}
                                </strong>

                                <span>
                                    {{ $form->context === 'home'
                                        ? 'Formulario para el contexto del hogar'
                                        : 'Formulario para el contexto escolar' }}
                                </span>
                            </div>

                        </label>

                    @endforeach

                </div>


                <div class="form-actions">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="history.back()"
                    >
                        Atrás
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Siguiente
                        <span>→</span>
                    </button>

                </div>

            </form>

        </div>

    </section>

</main>

@endsection
@extends('layouts.app')

@section('title', 'Nueva evaluación | SPM-2')

@section('content')

<main class="evaluation-page">

        <section class="evaluation-card">

            {{-- Back --}}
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
                    <p>Completa los datos necesarios para iniciar la evaluación.</p>
                </div>
            </div>






            <x-evaluations.stepper :current="1" />

            







            {{-- Form --}}
            <div class="form-section">

                <div class="section-title">
                    <h2>Datos del niño</h2>

                    <p>
                        Ingresa la información básica del niño que será evaluado.
                    </p>
                </div>


                <form id="child-form" method="POST" action="{{ route('evaluations.child.store') }}">
                    @csrf

                    {{-- Nombre --}}
                    <div class="form-group">
                        <label for="first_name">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            placeholder="Ej. Juan"
                            autocomplete="given-name"
                        >
                    </div>


                    {{-- Apellido --}}
                    <div class="form-group">
                        <label for="last_name">
                            Apellido
                        </label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            placeholder="Ej. Pérez"
                            autocomplete="family-name"
                        >
                    </div>


                    {{-- Fecha + edad --}}
                    <div class="form-row">

                        <div class="form-group">
                            <label for="birth_date">
                                Fecha de nacimiento
                            </label>

                            <input
                                type="date"
                                id="birth_date"
                                name="birth_date"
                            >
                        </div>


                        <div class="form-group">
                            <label>
                                Edad
                            </label>

                            <div
                                id="calculated-age"
                                class="age-display"
                            >
                                Se calculará automáticamente
                            </div>
                        </div>

                    </div>


                    {{-- Sexo --}}
                    <div class="form-group">

                        <label>
                            Sexo
                        </label>

                        <div class="radio-group">

                            <label class="radio-card">
                                <input
                                    type="radio"
                                    name="sex"
                                    value="male"
                                >

                                <span class="radio-control"></span>

                                <span>Masculino</span>
                            </label>


                            <label class="radio-card">
                                <input
                                    type="radio"
                                    name="sex"
                                    value="female"
                                >

                                <span class="radio-control"></span>

                                <span>Femenino</span>
                            </label>

                        </div>

                    </div>


                    {{-- Observaciones --}}
                    <div class="form-group">
                        <label for="notes">
                            Observaciones
                            <span class="optional">(opcional)</span>
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            placeholder="Notas adicionales sobre el niño..."
                        ></textarea>
                    </div>


                    {{-- Actions --}}
                    <div class="form-actions">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="history.back()"
                        >
                            Cancelar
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

@push('scripts')
<script>
    const birthDateInput = document.getElementById('birth_date');
    const ageOutput = document.getElementById('calculated-age');

    birthDateInput.addEventListener('change', function () {
        if (!this.value) {
            ageOutput.textContent = 'Se calculará automáticamente';
            return;
        }

        const birthDate = new Date(this.value + 'T00:00:00');
        const today = new Date();

        if (birthDate > today) {
            ageOutput.textContent = 'Fecha no válida';
            return;
        }

        let years = today.getFullYear() - birthDate.getFullYear();
        let months = today.getMonth() - birthDate.getMonth();

        if (today.getDate() < birthDate.getDate()) {
            months--;
        }

        if (months < 0) {
            years--;
            months += 12;
        }

        let text = `${years} ${years === 1 ? 'año' : 'años'}`;

        if (months > 0) {
            text += `, ${months} ${months === 1 ? 'mes' : 'meses'}`;
        }

        ageOutput.textContent = text;
    });
</script>
@endpush
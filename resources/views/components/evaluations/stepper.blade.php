@props([
    'current' => 1,
])

<div class="steps">

    <div class="step {{ $current >= 1 ? 'active' : '' }}">
        <div class="step-number">
            {{ $current > 1 ? '✓' : '1' }}
        </div>

        <span>Datos del niño</span>
    </div>

    <div class="step-line"></div>

    <div class="step {{ $current >= 2 ? 'active' : '' }}">
        <div class="step-number">
            {{ $current > 2 ? '✓' : '2' }}
        </div>

        <span>Formulario</span>
    </div>

    <div class="step-line"></div>

    <div class="step {{ $current >= 3 ? 'active' : '' }}">
        <div class="step-number">3</div>

        <span>Confirmar</span>
    </div>

</div>
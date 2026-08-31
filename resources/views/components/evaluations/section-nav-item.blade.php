@props([
    'section',
    'index',
    'completed' => 0,
])

<button
    type="button"
    class="section-nav-item {{ $index === 0 ? 'active' : '' }}"
    data-section-target="{{ $index }}"
>

    <span class="section-nav-number">
        {{ $index + 1 }}
    </span>

    <span class="section-nav-info">

        <strong>
            {{ $section->name }}
        </strong>

        <small>
            <span data-section-counter="{{ $index }}">
                {{ $completed }}
            </span>
            /
            {{ $section->questions->count() }}
        </small>

    </span>

    <span
        class="section-nav-check"
        aria-hidden="true"
    >
        ✓
    </span>

</button>
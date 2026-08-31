<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SPM-2')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="app-shell">

    <header class="app-header">
        <a href="/" class="brand">
            <div class="brand-icon">S</div>
            <span>SPM-2</span>
        </a>

        <div class="user-menu">
            <div class="user-avatar">K</div>

            <div class="user-info">
                <strong>Katherine</strong>
                <span>Terapeuta ocupacional</span>
            </div>
        </div>
    </header>

    @yield('content')

</div>

@stack('scripts')

</body>
</html>
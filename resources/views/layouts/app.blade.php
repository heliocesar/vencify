<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Vencify') }}</title>

    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
    @stack('scripts')
</head>

<body class="bg-gray-100 font-sans">
    <div class="min-h-screen">

        {{-- MENU --}}
        @include('layouts.navigation')
        @include('partials.alerts')

        {{-- HEADER --}}
        @hasSection('header')
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-4 px-6">
                    @yield('header')
                </div>
            </header>
        @endif

        {{-- CONTEÚDO --}}
        <main class="py-6">
            @yield('content')
        </main>

    </div>

</body>

</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        @fonts

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx'])
        <x-inertia::head>
            <title>{{ config('app.name', 'CashTrackr') }} - @yield('title')</title>
        </x-inertia::head>

        <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    </head>
    <body class="font-sans antialiased">

        <header class="bg-purple-950 py-5">
            <div class="max-w-4xl mx-auto flex flex-col lg:flex-row items-center lg:justify-between">
                <div class="w-full max-w-100">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('build/img/logo.svg') }}" alt="{{ config('app.name', 'CashTrackr') }}" class="w-full block">
                    </a>
                </div>

                <nav class="flex flex-col lg:flex-row items-center gap-4">
                    @auth
                        {{-- Links for authenticated users can go here --}}
                        <x-subscription-badge />
                        <p class="text-white font-bold uppercase p-2">Bienvenido, {{ auth()->user()->name }}</p>

                        <x-dropdown-menu />
                        
                    @else
                        @if (Route::has('login'))
                            
                            {{-- Navigation links go here --}}
                            <a 
                                href="{{ route('login') }}" 
                                class="text-white font-bold uppercase p-2"
                            >
                            Iniciar Session
                            </a>
                            <a 
                                href="{{ route('register') }}" 
                                class="border-amber-500 text-amber-500 ml-4 font-bold uppercase px-5 py-2 border-2"
                            >
                            Registrarse
                            </a>
                        @endif
                    @endauth
                </nav>

            </div>
        </header>
        {{-- Main content section --}}

        {{-- @if(session('success'))
            <div class="max-w-5xl mx-auto text-white p-3 rounded-lg mb-4">
                <x-alert :message="session('success')" />
            </div>
        @endif --}}

       @yield('contents')

    </body>
</html>
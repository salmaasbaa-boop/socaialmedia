<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <script src="https://cdn.tailwindcss.com"></script>

        @yield('styles')
        @livewireStyles

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #f8fafc; /* Fond gris très clair / blanc cassé */
                color: #1e293b;
            }

            /* Halo lumineux doux en haut de page */
            .bg-glow-app {
                background: radial-gradient(circle at 50% -10%, rgba(255, 0, 80, 0.1) 0%, rgba(131, 56, 236, 0.05) 40%, transparent 70%);
                position: fixed;
                inset: 0;
                pointer-events: none;
                z-index: 0;
            }

            /* Style du Header et Nav en mode Verre Blanc */
            .glass-nav {
                background: rgba(255, 255, 255, 0.8) !important;
                backdrop-filter: blur(15px);
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }

            /* Scrollbar aux couleurs Instagram */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #f1f5f9; }
            ::-webkit-scrollbar-thumb {
                background: linear-gradient(#FF0050, #8338ec);
                border-radius: 10px;
            }
        </style>

        <script src="{{ mix('js/app.js') }}" defer></script>
        @yield('scripts')
    </head>
    <body class="antialiased">
        <div class="bg-glow-app"></div>

        <x-jet-banner />

        <div class="min-h-screen bg-transparent relative z-10">

            {{-- Navigation --}}
            <div class="glass-nav sticky top-0 z-50">
                @livewire('navigation-menu')
            </div>

            @if (isset($header))
                <header class="bg-transparent">
                    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                        <div class="inline-block">
                            <h2 class="font-bold text-2xl text-slate-800 leading-tight tracking-tight">
                                {{ $header }}
                            </h2>
                            {{-- Barre de soulignement dégradée --}}
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#FF0050] to-[#8338ec] rounded-full mt-2 shadow-sm"></div>
                        </div>
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('modals')
        @livewireScripts
    </body>
</html>

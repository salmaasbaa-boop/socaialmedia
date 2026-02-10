<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #000000;
            }
            .bg-glow {
                background: radial-gradient(circle at 50% -10%, #ff0050 0%, #8338ec 45%, transparent 85%);
                opacity: 0.3;
            }
            /* Effet verre sombre */
            .glass {
                background: rgba(18, 18, 18, 0.7);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            /* Scrollbar stylisée */
            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: #000; }
            ::-webkit-scrollbar-thumb { background: #8338ec; border-radius: 10px; }
        </style>
    </head>
    <body class="antialiased overflow-x-hidden text-white">
        <div class="fixed inset-0 bg-glow pointer-events-none"></div>

        <div class="relative min-h-screen flex flex-col justify-center items-center p-6">
            {{ $slot }}
        </div>
    </body>
</html>

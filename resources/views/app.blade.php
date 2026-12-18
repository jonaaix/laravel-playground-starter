@php
    $appearance = \App\Shell\Support\UserPreferences::for(auth()->user())['appearance'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="robots" content="noindex, nofollow" />

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <script>
            (() => {
                const appearance = document.documentElement.dataset.appearance;
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                document.documentElement.classList.toggle('dark', appearance === 'dark' || (appearance === 'system' && prefersDark));
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/panel.js'])
        @inertiaHead
    </head>
    <body class="bg-white font-sans text-cape-neutral-900 antialiased dark:bg-cape-neutral-950 dark:text-cape-neutral-100">
        @inertia
    </body>
</html>

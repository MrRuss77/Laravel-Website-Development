@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }} | Rakta Setu</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-red-50/40 text-gray-800 antialiased">
        <x-navigation />

        <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8 sm:py-12">
            @if (session('status'))
                <p role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </p>
            @endif

            {{ $slot }}
        </main>

        <footer class="border-t border-red-100 bg-white py-6 text-center text-sm text-gray-600">
            Rakta Setu: blood donation and emergency blood requests
        </footer>
    </body>
</html>

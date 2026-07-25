<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <meta name="title" content="Restoration Immigration Consultants - Restoring Hope, Building Futures">
        <meta name="description" content="We offer expert immigration support, IT systems services, public engagement, and digital empowerment for migrants and communities across Ireland.">
        <meta name="keywords" content="immigration, asylum support, work permits, student visas, IT support Ireland, digital empowerment, debate training, public engagement, software development, relocation assistance">
        <meta name="robots" content="index, follow">
        <meta name="author" content="Restoration Immigration Consultants">
        <meta name="language" content="English">

        <!-- Social Media Meta Tags -->
        <meta property="og:title" content="Restoration Immigration Consultants - Restoring Hope, Building Futures">
        <meta property="og:description" content="Ireland’s leading consultancy in immigration services, IT systems, public engagement, and digital empowerment.">
        <meta property="og:image" content="https://ric.ie/preview.png">
        <meta property="og:url" content="https://ric.ie">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Restoration Immigration Consultants">
        <meta name="twitter:description" content="Expert support in immigration, IT systems, and public engagement for individuals and communities in Ireland.">
        <meta name="twitter:image" content="https://ric.ie/preview.png">

        <link rel="canonical" href="https://ric.ie">
        <link rel="shortcut icon" href="https://ric.ie/icon.png" type="image/x-icon"/>


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />

        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>

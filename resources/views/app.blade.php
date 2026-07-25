<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Stokvel Wealth Partners - Empowering communities through collaborative savings. Join or create stokvels, manage contributions, track loans, and grow your wealth together.">
    <meta name="keywords" content="stokvel, savings, community finance, group savings, contributions, loans, wealth management, South Africa, Lesotho">
    <meta name="author" content="Stokvel Wealth Partners">
    <meta name="theme-color" content="#10b981">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/img/logo.png">
    <link rel="shortcut icon" type="image/png" href="/img/logo.png">
    <link rel="apple-touch-icon" href="/img/logo.png">

    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('app.name', 'Stokvel Wealth Partners') }}">
    <meta property="og:description" content="Empowering communities through collaborative savings. Join or create stokvels, manage contributions, and grow your wealth together.">
    <meta property="og:image" content="{{ url('/img/logo.png') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Stokvel Wealth Partners">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name', 'Stokvel Wealth Partners') }}">
    <meta name="twitter:description" content="Empowering communities through collaborative savings. Join or create stokvels, manage contributions, and grow your wealth together.">
    <meta name="twitter:image" content="{{ url('/img/logo.png') }}">

    <title inertia>{{ config('app.name', 'Stokvel Wealth Partners') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @routes
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
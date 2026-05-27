<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Company Profile - Konstruksi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-900 font-sans">

    {{-- Navbar Component --}}
    @include('components.navbar')

    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer Component --}}
    @include('components.footer')

</body>
</html>

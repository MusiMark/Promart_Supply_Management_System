<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="ProMart" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    <!--Style-->
    @vite(['resources/css/app.css', 'resources/css/main.css'])
</head>

<body>
    <!-- Toast -->
    @include('components.toast')

    <!-- Header with Navigation -->
    <header>
        <div class="header-container">
            @include('components.header')
        </div>
    </header>

    @yield('content')
    
    <!-- Footer -->
    @include('components.footer')

    @yield('script')
    @vite(['resources/js/main.js']) 
</body>
</html>
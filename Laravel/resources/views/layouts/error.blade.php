<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="ProMart" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    <!--Style-->
    @vite(['resources/css/main.css'])
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding-bottom: 5rem;
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        /* Header Styles */
        header {
            background-color: rgba(255, 255, 255, 0.5);
            width: 100%;
        }

        #search-suggestions div span {
            text-align: left;
        }

        /* ---------- Subtle branded background ---------- */

        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(17, 24, 39, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(17, 24, 39, 0.04) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse at center, transparent 24%, #000 80%);
            mask-image: radial-gradient(ellipse at center, transparent 24%, #000 80%);
        }

        .bg-glow {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 0% 0%, rgba(255, 192, 0, 0.09), transparent 70%),
                radial-gradient(ellipse 55% 50% at 100% 100%, rgba(193, 54, 8, 0.07), transparent 70%);
        }

        /* Branded logo images (2 total) */
        .bg-asset {
            position: absolute;
            height: auto;
            display: block;
            pointer-events: none;
            user-select: none;
            -webkit-user-drag: none;
        }

        .bg-logo {
            width: clamp(200px, 28vw, 380px);
            top: 4%;
            left: -2%;
            transform: rotate(-8deg);
            opacity: 0.13;
            filter: saturate(0.95);
        }

        .bg-fav {
            width: clamp(100px, 15vw, 170px);
            bottom: 5%;
            right: 4%;
            transform: rotate(8deg);
            opacity: 0.16;
            filter: saturate(0.95);
        }

        /* Old outline store icons */
        .bg-icon {
            position: absolute;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            color: var(--accent1);
            opacity: 0.10;
        }

        .bg-icon--warm {
            color: var(--primary);
            opacity: 0.30;
        }

        .icon-cart {
            width: clamp(120px, 18vw, 220px);
            top: 7%;
            right: 5%;
            transform: rotate(10deg);
        }

        .icon-bag {
            width: clamp(110px, 17vw, 200px);
            bottom: 6%;
            left: 5%;
            transform: rotate(-8deg);
        }

        .icon-tag {
            width: clamp(90px, 12vw, 150px);
            top: 40%;
            left: 2%;
            transform: rotate(14deg);
        }

        .icon-side {
            width: clamp(95px, 13vw, 160px);
            top: 42%;
            right: 2%;
            transform: rotate(-10deg);
        }

        /* ---------- Content ---------- */

        main {
            position: relative;
            z-index: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 32rem;
            margin: auto;
            animation: fadeUp 0.6s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-text {
            display: inline-block;
            margin-bottom: 3rem;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            text-decoration: none;
            color: var(--accent1);
        }

        .logo-text span {
            color: var(--primary);
        }

        .code {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(5rem, 16vw, 7.5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            color: var(--accent1);
        }

        .divider {
            width: 48px;
            height: 2px;
            background: var(--primary);
            margin: 1.75rem auto;
            border-radius: 2px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
            margin-bottom: 2.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1.5rem;
            border-radius: 0.5rem;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
            border: none;
        }

        .btn-primary {
            background: var(--accent1);
            color: #fff;
        }

        .btn-primary:hover {
            background: #A52D06;
            transform: translateY(-1px);
        }

        .btn-link {
            background: transparent;
            color: var(--accent1);
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        .btn-link:hover {
            color: var(--accent2);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .help {
            font-size: 0.8rem;
            color: var(--faint);
            font-weight: 300;
        }

        .help a {
            color: var(--accent1);
            text-decoration: none;
            font-weight: 400;
        }

        .help a:hover {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        footer {
            position: absolute;
            bottom: 1.5rem;
            left: 0;
            right: 0;
            z-index: 1;
            font-size: 0.72rem;
            color: var(--faint);
            font-weight: 300;

            /* unset footer from main.css */
            margin: 0;
            border: none;
            padding: 0;
            background: none;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--accent1);
            outline-offset: 3px;
            border-radius: 4px;
        }

        @media (prefers-reduced-motion: reduce) {
            main {
                animation: none;
            }

            .btn {
                transition: none;
            }
        }

        @media (max-width: 640px) {
            .bg-logo {
                width: 200px;
                top: 2%;
                left: -8%;
            }

            .bg-fav {
                width: 90px;
                bottom: 2%;
                right: 3%;
            }
        }

        @media (max-width: 420px) {
            .logo-text {
                margin-bottom: 2.25rem;
                font-size: 1.4rem;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .btn-link {
                padding: 0.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Header with Navigation -->
    <header>
        <div class="header-container">
            @include('components.header')
        </div>
    </header>

    <!-- Subtle branded background -->
    <div class="bg-layer" aria-hidden="true">
        <div class="bg-glow"></div>
        <div class="bg-grid"></div>

        <!-- 2 logo images -->
        <img src="{{ asset('storage/logo/logo.svg') }}" alt="" draggable="false" class="bg-asset bg-logo">
        <img src="{{ asset('favicon.svg') }}" alt="" draggable="false" class="bg-asset bg-fav">

        <!-- Old outline store icons -->
        <svg class="bg-icon icon-cart" viewBox="0 0 24 24">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
        </svg>

        <svg class="bg-icon bg-icon--warm icon-bag" viewBox="0 0 24 24">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
            <path d="M3 6h18" />
            <path d="M16 10a4 4 0 0 1-8 0" />
        </svg>

        <svg class="bg-icon icon-tag" viewBox="0 0 24 24">
            <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
            <circle cx="7" cy="7" r="1.2" />
        </svg>

        <!-- Page-specific icon -->
        <svg class="bg-icon bg-icon--warm icon-side" viewBox="0 0 24 24">
            @yield('icon')
        </svg>
    </div>

    <main>
        <div class="code" aria-hidden="true">@yield('code')</div>

        <div class="divider" aria-hidden="true"></div>

        <h1 class="text-[1.4rem] font-semibold tracking-[-0.01em] mb-3">@yield('heading')</h1>
        <p class="text-[var(--muted)] text-[0.95rem] leading-[1.75] max-w-[26rem] mx-auto mt-0 mb-9 font-light">
            @yield('message')
        </p>

        <div class="actions">
            @yield('actions')
        </div>

        @hasSection('help')
        <p class="help">@yield('help')</p>
        @endif
    </main>

    <footer>
        &copy; {{ date('Y') }} ProMart. All rights reserved.
    </footer>

    @yield('script')

    @vite(['resources/js/main.js'])    
</body>
</html>
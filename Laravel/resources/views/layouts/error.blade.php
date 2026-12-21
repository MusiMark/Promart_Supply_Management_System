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

    <style>
        :root {
            --primary: #FFC000;
            --accent1: #C13608;
            --accent2: #D24C0E;
            --accent3: #DE681B;
            --light: #ffffff;
            --light-bg: #f8f9fa;
            --text: #333333;
            --text-light: #666666;
            --border: #e0e0e0;
            --shadow: rgba(0, 0, 0, 0.05);
            --card-shadow: rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {            
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding-bottom: 5rem;
            background: var(--bg);
            color: var(--text);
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
            padding: 0.8rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid var(--border);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            width: 150px;
        }

        .search-bar {
            flex: 0 0 45%;
            display: flex;
            background: var(--light-bg);
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: box-shadow 0.3s;
        }

        .search-bar:focus-within {
            box-shadow: 0 0 0 2px var(--primary);
        }

        .search-bar input {
            width: 100%;
            padding: 0.8rem 1.5rem;
            border: none;
            background: transparent;
            font-size: 1rem;
            outline: none;
        }

        .search-bar button {
            background: var(--primary);
            border: none;
            padding: 0 1.5rem;
            cursor: pointer;
            color: var(--text);
            font-weight: 500;
            transition: background 0.3s;
        }

        .search-bar button:hover {
            background: #e6ac00;
        }

        #search-form {
            position: relative;
            flex: 0 0 45%;
        }

        #search-suggestions {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            width: 100%;
            background: var(--light);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            z-index: 1000;
            overflow: hidden;
            display: none;
            border: 1px solid var(--border);
            max-height: 350px;
            overflow-y: auto;
        }

        #search-suggestions div {
            padding: 12px 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        #search-suggestions div:last-child {
            border-bottom: none;
        }

        #search-suggestions div:hover {
            background: rgba(255, 192, 0, 0.1);
        }

        #search-suggestions div span {
            font-weight: 500;
            color: var(--text);
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: left;
        }

        #search-suggestions div small {
            font-size: 0.8rem;
            color: var(--text-light);
            background: rgba(193, 54, 8, 0.1);
            padding: 3px 8px;
            border-radius: 20px;
            margin-left: 10px;
        }

        #search-suggestions div.highlighted {
            background: rgba(255, 192, 0, 0.15);
            padding-left: 25px;
        }

        #menu-icon {
            display: none;
        }

        #menu-icon i {
            font-size: 1.4rem;
        }

        .nav-icons {
            display: flex;
            gap: 1.8rem;
            position: relative;
        }

        .icon-link {
            color: var(--text);
            text-decoration: none;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .icon-link:hover {
            color: var(--accent1);
        }

        .icon-link i {
            font-size: 1.4rem;
            margin-bottom: 0.2rem;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--accent1);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Enhanced Account Dropdown */
        .account-dropdown {
            position: relative;
            display: inline-block;
            z-index: 1000;
        }
        
        .dropdown-content {
            position: absolute;
            top: calc(100% + 10px);
            right: -100px;
            background-color: var(--light);
            width: max-content;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            border-radius: 16px;
            z-index: 100;
            padding: 20px 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px) scale(0.95);
            transform-origin: top right;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .dropdown-content-clicked {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }
        
        .dropdown-header {
            padding: 0 25px 15px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: clamp(2.5rem, 8vw, 3.75rem);
            aspect-ratio: 1 / 1;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent3), var(--accent1));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        img.user-avatar {
            width: clamp(2.5rem, 8vw, 3.75rem);
            aspect-ratio: 1 / 1; 
            object-fit: cover;
            border-radius: 50%;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-weight: 600;
            margin-bottom: 3px;
            color: var(--text);
        }
        
        .user-email {
            font-size: 0.85rem;
            color: var(--text-light);
        }
        
        .dropdown-content a,
        .dropdown-content button {
            color: var(--text);
            padding: 14px 25px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .dropdown-content a::before,
        .dropdown-content button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 192, 0, 0.1), transparent);
            transition: 0.5s;
        }

        .dropdown-content a:hover::before,
        .dropdown-content button:hover::before {
            left: 100%;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background-color: rgba(255, 192, 0, 0.08);
            color: var(--accent1);
            padding-left: 30px;
        }

        .dropdown-content a i,
        .dropdown-content button i {
            margin-right: 15px;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(193, 54, 8, 0.1);
            border-radius: 8px;
            padding: 5px;
            color: var(--accent1);
            transition: all 0.3s ease;
        }

        .dropdown-content a:hover i,
        .dropdown-content button:hover i {
            background: var(--accent1);
            color: white;
            transform: scale(1.1);
        }
        
        .dropdown-divider {
            height: 1px;
            background: rgba(0,0,0,0.05);
            margin: 10px 0;
        }


        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Cart Animation */
        .cart-animation {
            animation: cartBounce 0.8s ease;    
        }

        @keyframes cartBounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-15px);
            }

            60% {
                transform: translateY(-7px);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            /* Header */
            .header-container {
                display: grid;
                grid-template-columns: auto 1fr auto;
                grid-template-areas: 'menu logo icons' 'search search search';
                gap: 15px;
            }

            #menu-icon {
                margin: 0 10px;
                display: block;
                grid-area: menu;
            }

            .logo {
                display: flex;
                justify-content: center;
                grid-area: logo;
            }

            .nav-icons {
                grid-area: icons;
            }

            #search-form {
                grid-area: search;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-icons span:not(.cart-count) {
                display: none;
            }

            .search-bar {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .dropdown-content {
                min-width: 250px;
                right: -90px;
            }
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
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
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
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--accent1);
            outline-offset: 3px;
            border-radius: 4px;
        }

        @media (prefers-reduced-motion: reduce) {
            main { animation: none; }
            .btn { transition: none; }
        }

        @media (max-width: 640px) {
            .bg-icon {
                display: none;
            }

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
            .logo-text { margin-bottom: 2.25rem; font-size: 1.4rem; }
            .actions { flex-direction: column; }
            .btn { width: 100%; }
            .btn-link { padding: 0.5rem; }
        }

    </style>
</head>

<body>
    <!-- Header with Navigation -->
    <header>
        @include('components.header')
    </header>

    <!-- Subtle branded background -->
    <div class="bg-layer" aria-hidden="true">
        <div class="bg-glow"></div>
        <div class="bg-grid"></div>

        <!-- 2 logo images -->
        <img src="{{ asset('storage/logo/logo.svg') }}" alt="" draggable="false"
             class="bg-asset bg-logo">
        <img src="{{ asset('favicon.svg') }}" alt="" draggable="false"
             class="bg-asset bg-fav">

        <!-- Old outline store icons -->
        <svg class="bg-icon icon-cart" viewBox="0 0 24 24">
            <circle cx="9" cy="21" r="1"/>
            <circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>

        <svg class="bg-icon bg-icon--warm icon-bag" viewBox="0 0 24 24">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
            <path d="M3 6h18"/>
            <path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>

        <svg class="bg-icon icon-tag" viewBox="0 0 24 24">
            <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
            <circle cx="7" cy="7" r="1.2"/>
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
        <p class="text-[var(--muted)] text-[0.95rem] leading-[1.75] max-w-[26rem] mx-auto mt-0 mb-9 font-light">@yield('message')</p>

        <div class="actions">
            @yield('actions')
        </div>

        @hasSection('help')
            <p class="help">@yield('help')</p>
        @endif
    </main>

    <footer>
        © {{ date('Y') }} ProMart. All rights reserved.
    </footer>

    @yield('script')
    <script>
        
        //Click on the account icon
        const account = document.querySelector('.account-dropdown');
        const accountDrop = document.querySelector('.dropdown-content');
        account.addEventListener('click' , function (){
            accountDrop.classList.toggle('dropdown-content-clicked');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            // Check if the click is outside the account icon and dropdown
            if (!account.contains(event.target) && !accountDrop.contains(event.target)) {
                accountDrop.classList.remove('dropdown-content-clicked');
            }
        });

        //Update the cart count
        function updateCartCount() {
            fetch('/cart/count')
                .then(response => response.json())
                .then(data => {
                    document.querySelector('.cart-count').innerText = data.count;
                })
                .catch(error => console.error('Error fetching cart count:', error));
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateCartCount();
            
        });

        window.addEventListener('load', () => {
        const notification = localStorage.getItem('notification');
        if (notification) {
            const detail = JSON.parse(notification);
            window.dispatchEvent(new CustomEvent('toast', { detail }));
            localStorage.removeItem('notification');
        }
        });

        
    </script>
<script>
    (function () {
        const INPUT = document.getElementById('search-input');
        const DROPDOWN = document.getElementById('search-suggestions');
        const FORM = document.getElementById('search-form');
        const AUTOCOMPLETE_URL = "{{ route('products.autocomplete') }}";

        let activeIndex = -1;
        let suggestions = [];
        let controller = null;

        function debounce(fn, wait) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn(...args), wait);
            };
        }

        function openDropdown() {
            DROPDOWN.style.display = 'block';
            INPUT.setAttribute('aria-expanded', 'true');
        }

        function closeDropdown() {
            DROPDOWN.style.display = 'none';
            INPUT.setAttribute('aria-expanded', 'false');
            activeIndex = -1;
            suggestions = [];
        }

        function renderSuggestions(items) {
            DROPDOWN.innerHTML = '';
            if (!items.length) {
                closeDropdown();
                return;
            }

            items.forEach((it, idx) => {
                const el = document.createElement('div');
                el.setAttribute('role', 'option');
                el.setAttribute('data-index', idx);
                el.className = 'suggestion-item';

                const label = document.createElement('span');
                label.textContent = it.label;

                const meta = document.createElement('small');
                meta.textContent = it.type;

                el.appendChild(label);
                el.appendChild(meta);

                el.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    selectSuggestion(idx);
                });

                el.addEventListener('mouseover', function () {
                    setActive(idx);
                });

                DROPDOWN.appendChild(el);
            });

            openDropdown();
        }

        function setActive(idx) {
            Array.from(DROPDOWN.children).forEach((c, i) => {
                c.classList.toggle('highlighted', i === idx);
            });
            activeIndex = idx;
        }

        function selectSuggestion(idx) {
            if (idx < 0 || idx >= suggestions.length) return;
            const item = suggestions[idx];

            if (item.url) {
                window.location.href = item.url;
            } else {
                INPUT.value = item.label;
                FORM.submit();
            }
            closeDropdown();
        }

        INPUT.addEventListener('keydown', function (e) {
            if (['ArrowDown', 'ArrowUp', 'Enter', 'Escape'].includes(e.key)) {
                e.preventDefault();
            }

            if (e.key === 'ArrowDown') {
                activeIndex = Math.min(activeIndex + 1, suggestions.length - 1);
                setActive(activeIndex);
            } else if (e.key === 'ArrowUp') {
                activeIndex = Math.max(activeIndex - 1, 0);
                setActive(activeIndex);
            } else if (e.key === 'Enter' && activeIndex >= 0) {
                selectSuggestion(activeIndex);
            } else if (e.key === 'Escape') {
                closeDropdown();
            }else if (e.key === 'Enter' && activeIndex < 0) {
                closeDropdown();
                FORM.submit();
            }
           
        });
       
        document.addEventListener('click', function (e) {
            if (!FORM.contains(e.target)) {
                closeDropdown();
            }
        });

        const fetchSuggestions = debounce(async function (query) {
            if (!query || query.length < 2) {
                closeDropdown();
                return;
            }

            if (controller) controller.abort();
            controller = new AbortController();

            try {
                const url = new URL(AUTOCOMPLETE_URL, window.location.origin);
                url.searchParams.set('term', query);

                const res = await fetch(url.toString(), {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) return;
                const data = await res.json();

                suggestions = Array.isArray(data) ? data : [];
                renderSuggestions(suggestions);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error('Autocomplete fetch failed', err);
                }
            }
        }, 250);

        INPUT.addEventListener('input', function (e) {
            fetchSuggestions(e.target.value.trim());
        });

        FORM.addEventListener('submit', function (e) {
            closeDropdown();
        });
    })();    
</script>    
</body>
</html>
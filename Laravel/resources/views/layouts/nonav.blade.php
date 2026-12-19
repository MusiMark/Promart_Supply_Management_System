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
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Header Styles */
        header {
            background-color: var(--light);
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
        
        .account-dropdown:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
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

        /* Footer */
        footer {
            background: var(--light);
            color: var(--text);
            padding: 3rem 5% 2rem;
            border-top: 1px solid var(--border);
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: var(--accent1);
            position: relative;
            padding-bottom: 0.5rem;
            font-family: 'Montserrat', sans-serif;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
            border-radius: 2px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a i {
            width: 20px;
            color: var(--accent2);
        }

        .footer-links a:hover {
            color: var(--accent1);
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--light-bg);
            border-radius: 50%;
            color: var(--text);
            font-size: 1.2rem;
            transition: background 0.3s, transform 0.3s;
        }

        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .contact-info p {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
            color: var(--text-light);
        }

        .contact-info i {
            color: var(--accent1);
            width: 20px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-content h1 {
                font-size: 3.5rem;
            }
            
            .hero-content p {
                font-size: 1.3rem;
            }
            
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .search-bar {
                width: 100%;
                max-width: 500px;
            }

            .section-title {
                font-size: 2rem;
            }

            .hero-content h1 {
                font-size: 2.8rem;
            }
            
            .hero-content p {
                font-size: 1.1rem;
            }
            
            .hero-btn {
                padding: 1rem 2rem;
                font-size: 1.1rem;
            }

            .countdown {
                flex-wrap: wrap;
            }

            }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .section {
                padding: 3rem 5%;
            }
                        
            .dropdown-content {
                min-width: 250px;
                right: -20px;
            }
        }
    </style>
</head>

<body>
    @include('components.toast', ['topcss' => 'top-[90px]'])
    {{-- Toast trigger with a delay --}}
    @if(session('toast'))
    <script>
        window.addEventListener('load', () => {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {{ \Illuminate\Support\Js::from(session('toast')) }}
            }));
        }, { once: true });
    </script>
    @endif

    <!-- Header with Navigation -->
    <header>
        @include('components.header')
    </header>

    @yield('content')
    

    <!-- Footer -->
    @include('components.footer')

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
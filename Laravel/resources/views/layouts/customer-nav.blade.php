<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap"
        rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="ProMart" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    <!--Style-->
    @vite(['resources/css/app.css', 'resources/css/main.css', 'resources/css/customer-nav.css'])
</head>

<body>
    <!-- Toast -->
    @include('components.toast')

    <!-- Header with Navigation -->
    <header>
        <div class="header-container">
            <div id="menu-icon">
                <button>
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            @include('components.header')
        </div>
        <nav class="header-nav">
            <div class="nav-menu-title">
                <span>Menu</span>
                <i id="close-nav-menu" class="fas fa-times"></i>
            </div>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}"
                        id="{{ !request()->is('products/Electronics', 'products/Fashion','products/Home & Kitchen', 'products/Beauty','products/Sports') ? 'nav_active' : ''}}">Home</a>
                </li>
                <li id="item-dropdown"><a>All Categories <i class="fas fa-chevron-down" style="font-size: 0.8rem;"
                            aria-hidden="true"></i></a></li>
                <li><a href="/products/Electronics"
                        id="{{ request()->is('products/Electronics') ? 'nav_active' : ''}}">Electronics</a></li>
                <li><a href="/products/Fashion"
                        id="{{ request()->is('products/Fashion') ? 'nav_active' : ''}}">Fashion</a></li>
                <li><a href="/products/Home & Kitchen"
                        id="{{ request()->is('products/Home & Kitchen') ? 'nav_active' : ''}}">Home & Kitchen</a></li>
                <li><a href="/products/Beauty" id="{{ request()->is('products/Beauty') ? 'nav_active' : ''}}">Beauty</a>
                </li>
                <li><a href="/products/Sports" id="{{ request()->is('products/Sports') ? 'nav_active' : ''}}">Sports</a>
                </li>
                <li><a href="#">Deals</a></li>
                <li><a href="#" style="color: var(--accent1); font-weight: 600;"><i class="fas fa-tag"></i> Sell
                        Items</a></li>
            </ul>
        </nav>

        <!-- FIXED: Moved dropdown-->
        <div class="categories-dropdown">
            <div class="categories-menu-title">
                <i id="close-categories-menu" class="fas fa-times"></i>
            </div>
            <div class="categories-grid">
                <div class="category-column">
                    <h4>Electronics</h4>
                    <ul class="category-links">
                        <li><a href="/products/Electronics/Laptops"><i class="fas fa-laptop"></i> Laptops</a></li>
                        <li><a href="/products/Electronics/Smartphones"><i class="fas fa-mobile-alt"></i>
                                Smartphones</a></li>
                        <li><a href="/products/Electronics/Tablets"><i class="fas fa-tablet-alt"></i> Tablets</a></li>
                        <li><a href="/products/Electronics/Televisions"><i class="fas fa-tv"></i> Televisions</a></li>
                        <li><a href="/products/Electronics/Headphones"><i class="fas fa-headphones"></i> Headphones</a>
                        </li>
                    </ul>
                </div>

                <div class="category-column">
                    <h4>Fashion</h4>
                    <ul class="category-links">
                        <li><a href="/products/Fashion/Men's Clothing"><i class="fas fa-tshirt"></i> Men's Clothing</a>
                        </li>
                        <li><a href="/products/Fashion/Women's Clothing"><i class="fas fa-female"></i> Women's
                                Clothing</a></li>
                        <li><a href="/products/Fashion/Footwear"><i class="fas fa-shoe-prints"></i> Footwear</a></li>
                        <li><a href="/products/Fashion/Jewelry"><i class="fas fa-gem"></i> Jewelry</a></li>
                        <li><a href="/products/Fashion/Bags & Accessories"><i class="fas fa-shopping-bag"></i> Bags &
                                Accessories</a></li>
                    </ul>
                </div>

                <div class="category-column">
                    <h4>Home & Kitchen</h4>
                    <ul class="category-links">
                        <li><a href="/products/Home & Kitchen/Appliances"><i class="fas fa-blender"></i> Appliances</a>
                        </li>
                        <li><a href="/products/Home & Kitchen/Furniture"><i class="fas fa-couch"></i> Furniture</a></li>
                        <li><a href="/products/Home & Kitchen/Kitchenware"><i class="fas fa-utensils"></i>
                                Kitchenware</a></li>
                        <li><a href="/products/Home & Kitchen/Lighting"><i class="fas fa-lightbulb"></i> Lighting</a>
                        </li>
                        <li><a href="/products/Home & Kitchen/Home Decor"><i class="fas fa-home"></i> Home Decor</a>
                        </li>
                    </ul>
                </div>

                <div class="category-column">
                    <h4>More Categories</h4>
                    <ul class="category-links">
                        <li><a href="/products/Beauty"><i class="fas fa-heart"></i> Beauty</a></li>
                        <li><a href="/products/Sports"><i class="fas fa-football-ball"></i> Sports</a></li>
                        <li><a href="/products/Books"><i class="fas fa-book"></i> Books</a></li>
                        <li><a href="/products/Baby Products"><i class="fas fa-baby"></i> Baby Products</a></li>
                        <li><a href="/products/Gaming"><i class="fas fa-gamepad"></i> Gaming</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <!-- Footer -->
    @include('components.footer')

    @yield('script')
    @vite(['resources/js/main.js'])
    <script>
        /* ==========================================================================
            Heeder Navigation & Categories Dropdown Menu
        ========================================================================== */       

        const headerNav = document.querySelector('.header-nav');
        const itemDropdown = document.getElementById('item-dropdown');
        const categoriesDropdown = document.querySelector('.categories-dropdown');
        const menuIcon = document.getElementById('menu-icon');
        const closeNavMenu = document.getElementById('close-nav-menu');
        const closeCategoriesMenu = document.getElementById('close-categories-menu');
        const mobileQuery = window.matchMedia('(max-width: 1024px)');

        let hideTimeout;

        // Function to show categories
        function showCategories() {
            clearTimeout(hideTimeout);
            categoriesDropdown.style.display = 'block';
        }

        // Function to hide categories after delay
        function hideCategories() {
            hideTimeout = setTimeout(() => {
                categoriesDropdown.style.display = 'none';
            }, 100);
        }

        let menuAbortController;

        function setUpResponsiveMenu() {
            // Instantly remove all active listeners from the previous state
            menuAbortController?.abort();
            menuAbortController = new AbortController();
            const { signal } = menuAbortController;

            if (mobileQuery.matches) {
                // MOBILE BEHAVIOR
                itemDropdown.addEventListener('click', showCategories, { signal });
                menuIcon.addEventListener('click', () => headerNav.classList.add('open'), { signal });
                closeNavMenu.addEventListener('click', () => headerNav.classList.remove('open'), { signal });
                closeCategoriesMenu.addEventListener('click', hideCategories, { signal });
                document.addEventListener('click', (event) => {
                    const target = event.target;
                    if (!(target instanceof Node)) return;
                
                    const clickedInsideMenu =
                        headerNav.contains(target) ||
                        menuIcon.contains(target) ||
                        categoriesDropdown.contains(target);
                
                    if (!clickedInsideMenu) {
                        hideCategories();
                        headerNav.classList.remove('open');
                    }
                }, { signal });                
            } else {
                // DESKTOP BEHAVIOR
                [itemDropdown, categoriesDropdown].forEach((el) => {
                    el.addEventListener('mouseenter', showCategories, { signal });
                    el.addEventListener('mouseleave', hideCategories, { signal });
                });

                // Ensure mobile navigation is closed
                headerNav.classList.remove('open');
                hideCategories();
            }
        }

        setUpResponsiveMenu();
        mobileQuery.addEventListener('change', setUpResponsiveMenu);
    </script>
</body>

</html>
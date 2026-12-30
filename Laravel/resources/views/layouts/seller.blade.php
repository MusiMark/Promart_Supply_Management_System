<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css','resources/css/dashboard.css'])
</head>

<body>
    <div class="app">
        <!-- ============ SIDEBAR ============ -->
        <aside class="sidebar" id="sidebar">
            <img class="brand pointer-events-none" src="{{ asset('storage/logo/seller.svg') }}" alt="ProMartSeller logo">

            <div class="section-label">Store</div>
            <nav class="nav">
                <a href="#" class="active"><i class="fas fa-chart-pie"></i> Overview</a>
                <a href="#"><i class="fa-solid fa-store"></i> Products <span class="badge gold">12</span></a>
                <a href="#"><i class="fa-solid fa-receipt"></i> Orders <span class="badge">5</span></a>
                <a href="#"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
                <a href="#"><i class="fa-solid fa-bullhorn"></i> Promotions</a>
                <a href="#"><i class="fa-solid fa-wallet"></i> Payouts</a>
            </nav>

            <div class="section-label">Account</div>
            <nav class="nav">
                <a href="#"><i class="fa-solid fa-store"></i>Store settings</a>
            </nav>
        </aside>

        <div class="overlay" id="overlay"></div>

        <!-- ============ MAIN ============ -->
        <main class="main">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="icon-btn mobile-toggle" id="menuToggle" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="crumb">Vendor <i class="fas fa-chevron-right"></i> <strong>Overview</strong></span>
                </div>

                <div class="top-actions">
                    <div class="top-search">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search products, orders..." />
                    </div>

                    <button class="icon-btn" data-action="notify" aria-label="Notifications">
                        <i class="far fa-bell"></i>
                        <span class="dot"></span>
                    </button>

                    <button class="icon-btn" data-action="messages" aria-label="Messages">
                        <i class="far fa-comment-dots"></i>
                    </button>

                    <!-- ===== PROFILE DROPDOWN ===== -->
                    <div class="profile" id="profile">
                        <button class="profile-btn" id="profileBtn"
                                aria-haspopup="true" aria-expanded="false"
                                aria-controls="profileMenu" aria-label="Admin account menu">
                            @if (Auth::user()->profile)
                            <img class="top-avatar" src=" {{ asset(Auth::user()->profile)}}" alt="Profile Image">
                            @else
                            <span class="top-avatar">{{ Auth::user()->initials }}</span> 
                            @endif
                            <i class="fas fa-chevron-down chev"></i>
                        </button>

                        <div class="dropdown" id="profileMenu" role="menu" aria-labelledby="profileBtn">
                            <!-- user header -->
                            <div class="dd-head">
                                @if (Auth::user()->profile)
                                <img class="dd-avatar" src=" {{ asset(Auth::user()->profile)}}" alt="Profile Image">   
                                @else
                                <div class="dd-avatar">{{ Auth::user()->initials }}</div>
                                @endif
                                <div class="dd-info">
                                    <div class="dd-name">{{ Auth::user()->name }}</div>
                                    <div class="dd-mail">{{ Auth::user()->email }}</div>
                                </div>
                            </div>

                            <!-- account -->
                            <div class="dd-label">Account</div>
                            <a href="#" class="dd-item" role="menuitem">
                                <i class="fa-solid fa-user"></i> My profile
                            </a>
                            <a href="#" class="dd-item" role="menuitem">
                                <i class="fa-solid fa-sliders"></i> Account settings
                            </a>
                            <a href="#" class="dd-item" role="menuitem">
                                <i class="fa-solid fa-clock-rotate-left"></i> Activity log
                                <span class="meta">Today</span>
                            </a>

                            <div class="dd-sep"></div>

                            <!-- support -->
                            <div class="dd-label">Support</div>
                            <a href="#" class="dd-item" role="menuitem">
                                <i class="fa-solid fa-circle-question"></i> Help center
                            </a>
                            <a href="#" class="dd-item" role="menuitem">
                                <i class="fa-solid fa-gear"></i> System status
                                <span class="meta">All good</span>
                            </a>

                            <div class="dd-sep"></div>

                            <!-- sign out -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dd-item danger" role="menuitem"    >
                                    <i class="fa-solid fa-right-from-bracket"></i> Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            @yield('content')
        </main>
    </div>

    <script>
        /* ---------- Mobile sidebar ---------- */
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menuToggle');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });

        /* ---------- Profile dropdown ---------- */
        const profile     = document.getElementById('profile');
        const profileBtn  = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');

        function openMenu() {
            profileMenu.classList.add('open');
            profileBtn.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            profileMenu.classList.remove('open');
            profileBtn.setAttribute('aria-expanded', 'false');
        }

        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileMenu.classList.contains('open') ? closeMenu() : openMenu();
        });

        /* close on outside click */
        document.addEventListener('click', (e) => {
            if (!profile.contains(e.target)) closeMenu();
        });

        /* close on Escape + basic arrow-key navigation */
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeMenu();
                profileBtn.focus();
            }

            if (!profileMenu.classList.contains('open')) return;

            const items = [...profileMenu.querySelectorAll('.dd-item')];
            const index = items.indexOf(document.activeElement);

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                items[(index + 1) % items.length].focus();
            }

            if (e.key === 'ArrowUp') {
                e.preventDefault();
                items[(index - 1 + items.length) % items.length].focus();
            }
        });
    </script>
</body>
</html>
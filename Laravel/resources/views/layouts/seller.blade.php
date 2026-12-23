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
                    <div class="top-avatar">SN</div>
                </div>
            </header>
            @yield('content')
        </main>
    </div>
</body>
</html>
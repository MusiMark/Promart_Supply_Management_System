<div class="header-container">
    <a href="{{ route('home') }}" class="logo">
        <img src="{{ asset('storage/logo/logo.svg') }}" alt="ProMart logo" class="pointer-events-none">
    </a>

    <!--Search Bar-->
    <form id="search-form" action="{{ route('products.search') }}" method="GET" style="flex: 0 0 45%;">
        <div class="search-bar">
            <input id="search-input" name="q" type="text" autocomplete="off"
                placeholder="Search for products, categories and more..." aria-autocomplete="list"
                aria-controls="search-suggestions" aria-expanded="false" />
            <button><i class="fas fa-search"></i></button>
        </div>

        <!-- Suggestions dropdown -->
        <div id="search-suggestions" role="listbox"
            class="absolute left-0 right-0 mt-1 bg-white border rounded shadow z-50 hidden max-h-72 overflow-auto">
            <!-- items injected here -->
        </div>
    </form>


    <div class="nav-icons">
        <div class="account-dropdown">
            <a class="icon-link">
                <i class="fas fa-user"></i>
                <span>Account</span>
            </a>
            <div class="dropdown-content">
                @if(Auth::check())
                <div class="dropdown-header">
                    @if (Auth::user()->profile)
                        <img class="user-avatar" src=" {{ asset(Auth::user()->profile)}}" alt="Profile Image">
                    @else
                    <div class="user-avatar">{{ Auth::user()->initials }}</div>
                    @endif
                    
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <a href="{{ route('profile') }}"><i class="fas fa-user-circle"></i> My Profile</a>
                <a href=" {{ route('orders.index') }}"><i class="fas fa-history"></i> Order History</a>

                <div class="dropdown-divider"></div>

                <a href="{{ route('profile.settings') }}"><i class="fas fa-cog"></i> Account Settings</a>
                <a href="{{ route('profile.security') }}"><i class="fas fa-shield-alt"></i> Security</a>
                <a href="{{ route('notifications') }}"><i class="fas fa-bell"></i> Notifications</a>

                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="color: var(--accent1); font-weight: 600;">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </button>
                </form>

                @else
                <a href="{{ route('login') }}" style="background-color: var(--primary); min-width: 280px;"> Sign In</a>
                @endif
            </div>
        </div>

        <a href="{{ route('wishlist.index') }}" class="icon-link">
            <i class="fas fa-heart"></i>
            <span>Wishlist</span>
        </a>

        <a href="{{ route('cart') }}" class="icon-link cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <span>Cart</span>
            <span class="cart-count">{{count(session('cart', []))}}</span>
        </a>
    </div>
</div>
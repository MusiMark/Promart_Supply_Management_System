<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Account Settings</h2>
    </div>
    <nav class="p-2">
        <a href="{{ route('profile') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-md mt-1 {{ request()->routeIs('profile', 'profile.edit') ? 'text-white bg-[#D24C0E]' : 'text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10' }}">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
            </svg>
            Profile Overview
        </a>
        <a href="{{ route('profile.payments.demo') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-md mt-1 {{ request()->routeIs('profile.payments', 'profile.payments.demo') ? 'text-white bg-[#D24C0E]' : 'text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10' }}">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
            </svg>
            Payment Methods
        </a>
        <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10 rounded-md mt-1">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm2.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.207.293a1 1 0 00-1.414 0l-6 6a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414zM12.5 10a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" clip-rule="evenodd" />
            </svg>
            My Orders
        </a>
        <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10 rounded-md mt-1">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
            </svg>
            Wishlist
        </a>
        <a href="{{ route('profile.settings') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-md mt-1 {{ request()->routeIs('profile.settings') ? 'text-white bg-[#D24C0E]' : 'text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10' }}">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
            </svg>
            Account Settings
        </a>
        <a href="{{ route('profile.security') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-md mt-1 {{ request()->routeIs('profile.security') ? 'text-white bg-[#D24C0E]' : 'text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10' }}">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
            Security
        </a>
        <a href="{{ route('profile.notifications') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-md mt-1 {{ request()->routeIs('profile.notifications') ? 'text-white bg-[#D24C0E]' : 'text-gray-700 hover:text-[#DE681B] hover:bg-[#FFC000]/10' }}">
            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z" />
            </svg>
            Notification Settings
        </a>
        <form method="POST" action="{{ route('logout') }}" class="hover:text-red-800 hover:bg-red-50 rounded-md mt-1">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-medium text-red-700">
                <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                </svg>
                Sign Out
            </a>
        </form>
    </nav>
</div>

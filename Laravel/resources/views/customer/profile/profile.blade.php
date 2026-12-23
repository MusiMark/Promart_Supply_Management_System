@extends('layouts.customer-nonav')

@section('title', 'My Profile')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Profile Header -->
    <div class="bg-white py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="flex items-center space-x-6">
                    @if (Auth::user()->profile)
                    <div class="w-24 h-24 ">
                        <img src="{{asset(Auth::user()->profile)}}" alt="Profile photo"
                            class="h-full w-full rounded-full border-2 border-white object-cover shadow-[0_4px_20px_rgba(0,0,0,0.12)]">
                    </div>
                    @else
                    <div
                        class="w-24 h-24 rounded-full bg-gradient-to-br from-orange-500 to-red-700 flex items-center justify-center text-white text-4xl font-bold">
                        {{ Auth::user()->initials }}
                    </div>
                    @endif
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ Auth::user()->name }}</h1>
                        <p class="text-gray-600 mt-1">{{ Auth::user()->email }}</p>
                        <div class="flex items-center mt-2 space-x-2">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Member since: {{ Auth::user()->created_at->format('M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href=" {{ route('profile.edit') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Navigation -->
            <div class="w-full lg:w-1/4">
                @include('components.account-setting-menu')
                {{-- <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Account Balance</h2>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Wallet Balance</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">$247.50</p>
                            </div>
                            <button
                                class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                Add Funds
                            </button>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm font-medium text-gray-500">Reward Points</p>
                            <div class="flex items-center mt-1">
                                <p class="text-2xl font-bold text-gray-900">1,250</p>
                                <span
                                    class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Gold Member
                                </span>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <!-- Main Content Area -->
            <div class="w-full lg:w-3/4">
                <!-- Overview Section -->
                <div class="bg-white rounded-lg shadow mb-8">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Account Overview</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-orange-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-orange-600" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-600">Total Orders</p>
                                        <p class="text-2xl font-bold text-gray-900">{{$totalOrders}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-orange-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-orange-600" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-600">Wishlist Items</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $totalWishlistProducts }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-orange-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-orange-600" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-600">Total Spent (UGX)</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalSpent, 2) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white rounded-lg shadow mb-8">
                    <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                        <h2 class="text-lg font-medium text-gray-900">Recent Orders</h2>
                        <a href="{{ route('orders.index') }}"
                            class="text-sm font-medium text-orange-600 hover:text-orange-500">View all orders</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Order #</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Items</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $order->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('M
                                            d, Y') : '' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $order->items_count }} Items</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">UGX {{ $order->amount }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ 
                                            $order->status === 'delivered' ? 'bg-green-100 text-green-800' :
                                            ($order->status === 'pending' ? 'bg-orange-100 text-orange-800' :
                                            ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' :
                                            'bg-gray-100 text-gray-800'))
                                        }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-600">
                                        <a href=" {{ route('orders.show', $order->id) }} " class="hover:underline">View
                                            Details</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">No recent orders</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Saved Addresses -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                        <h2 class="text-lg font-medium text-gray-900">Saved Addresses</h2>
                        <button id="addAddressBtn"
                            class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                            Add New Address
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @forelse ($addresses as $address)
                            <div class="border border-gray-200 rounded-lg p-5 relative">
                                <div class="absolute top-4 right-4 flex space-x-1">
                                    <button class="edit-address-btn w-5 h-5 text-gray-400 hover:text-orange-600"
                                        data-id="{{ $address->id }}">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path
                                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('profile.address.delete') }}" method="POST" class="w-5 h-5">
                                        @csrf
                                        <input type="hidden" name="address_id"
                                            value="{{ old('address_id', $address->id ?? '') }}">
                                        <button type="submit"
                                            class="delete-address-btn text-gray-400 hover:text-red-600">
                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        @if ($address->label == 'Home')
                                        <svg class="w-6 h-6 text-orange-500" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                        @else
                                        <svg class="w-6 h-6 text-gray-500" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $address->label }}</h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ $address->address }}</p>
                                        <p class="mt-1 text-sm text-gray-500">{{ $address->city }}, {{ $address->region
                                            }}</p>
                                        <p class="flex items-center mt-1 text-sm text-gray-500">{{ $address->country }}
                                            <span class="mx-1 text-3xl/[0.1]">&#183;</span> {{ $address->zipcode }}</p>
                                    </div>
                                </div>
                                @if($primaryAddress == $address->id)
                                <div class="mt-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        Primary Address
                                    </span>
                                </div>
                                @endif
                            </div>
                            @empty
                            <div
                                class="col-span-1 md:col-span-2 text-center text-gray-500 py-10 border border-dashed border-gray-300 rounded-lg">
                                <p class="text-sm">You have no saved addresses yet.</p>
                                <button id="emptyAddBtn"
                                    class="mt-3 inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 transition-colors">
                                    Add your first address
                                </button>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Address Modal (z-[1100] so it sits above the sticky header at z-index 1000) -->
<div id="addressModal" class="fixed inset-0 z-[1100] hidden items-center justify-center bg-black/50 p-4" role="dialog"
    aria-modal="true">
    <div class="bg-white rounded-xl shadow-2xl ring-1 ring-black/5 w-full max-w-lg max-h-[90vh] flex flex-col">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 shrink-0">
            <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Add New Address</h3>
            <button id="closeModalBtn" type="button" aria-label="Close"
                class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-1 transition-colors">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form method="POST" id="addressForm" class="flex flex-col flex-1 min-h-0">
            @csrf
            <div class="p-6 space-y-4 overflow-y-auto flex-1">
                <input type="hidden" id="addressId" name="address_id" value="{{ old('address_id') }}">

                <div>
                    <label for="label" class="block text-sm font-medium text-gray-700 mb-1">Label (e.g., Home,
                        Work)</label>
                    <input type="text" id="label" name="label" value="{{ old('label') }}"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                    @error('label') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                        class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                    @error('address') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}"
                            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                        @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="region" class="block text-sm font-medium text-gray-700 mb-1">Region</label>
                        <input type="text" id="region" name="region" value="{{ old('region') }}"
                            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                        @error('region') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">ZIP Code</label>
                        <input type="text" id="zip" name="zip" value="{{ old('zip') }}"
                            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                        @error('zip') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                        <input type="text" id="country" name="country" value="{{ old('country') }}"
                            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                        @error('country') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="isPrimary" name="is_primary" value="1" {{ old('is_primary') ? 'checked'
                        : '' }} class="h-4 w-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                    <span class="text-sm text-gray-700">Set as primary address</span>
                </label>
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-200 bg-gray-50 rounded-b-xl shrink-0">
                <button type="button" id="cancelModalBtn"
                    class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 transition-colors">
                    Save Address
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    // ===== Address management =====
    document.querySelectorAll('.edit-address-btn').forEach(btn => { btn.addEventListener('click', () => openModal(btn.dataset.id));});
    document.querySelectorAll('.delete-address-btn').forEach(btn => { btn.addEventListener('click', () => deleteAddress(btn.dataset.id));});

    // ===== Modal handling =====
    const modal = document.getElementById('addressModal');
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('addressForm');
    const addressIdInput = document.getElementById('addressId');

    // ===== URls =====
    const addressGetUrl = "{{ route('profile.address.get') }}";
    const addressAddUrl = "{{ route('profile.address.add') }}";
    const addressUpdateUrl = "{{ route('profile.address.update') }}";
    const token = "{{ csrf_token() }}";

    const fields = {
        label: document.getElementById('label'),
        address: document.getElementById('address'),
        city: document.getElementById('city'),
        region: document.getElementById('region'),
        zip: document.getElementById('zip'),
        country: document.getElementById('country'),
        isPrimary: document.getElementById('isPrimary')
    };

    function openModal(id) {
        if (id) {
            form.action = addressUpdateUrl;
            modalTitle.textContent = 'Edit Address';

            // fetch data            
            fetch(addressGetUrl,{
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({id: id})
            })
            .then(r => r.json())
            .then(
                data => {
                    const addr = data.address;
                    addressIdInput.value = id;
                    fields.label.value = addr.label || '';
                    fields.address.value = addr.address || '';
                    fields.city.value = addr.city || '';
                    fields.region.value = addr.region || '';
                    fields.zip.value = addr.zipcode || '';
                    fields.country.value = addr.country || '';
                    fields.isPrimary.checked = data.isPrimary;
                }
            )   
            .catch(err => {
                console.log(err);
            })         
        } else {
            form.action = addressAddUrl;
            modalTitle.textContent = 'Add New Address';
            form.reset();
            addressIdInput.value = '';
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        setTimeout(() => fields.label.focus(), 50);
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function showToast(type, message) {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: {
                type: type,
                message: message,
            }
        }));
    }

    function deleteAddress(id) {
        const target = addresses.find(a => a.id === id);
        if (!target) return;
        if (!confirm(`Delete the "${target.label}" address?`)) return;

        const wasPrimary = target.isPrimary;
        addresses = addresses.filter(a => a.id !== id);
        if (wasPrimary && addresses.length > 0) addresses[0].isPrimary = true;

        showToast('info', 'Address deleted');
    }

    // ===== Wire up buttons =====
    document.getElementById('addAddressBtn').addEventListener('click', () => openModal());
    document.getElementById('emptyAddBtn')?.addEventListener('click', () => openModal());
    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('cancelModalBtn').addEventListener('click', closeModal);

    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
</script>
@endsection
@extends('layouts.nonav')

@section('title', 'Checkout')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <!-- Page Title and Breadcrumbs -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Secure Checkout</h1>
        <div class="flex items-center text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-[#C13608]">Home</a>
            <span class="mx-2">></span>
            <a href="{{ route('cart') }}" class="hover:text-[#C13608]">Cart</a>
            <span class="mx-2">></span>
            <span class="text-[#C13608]">Checkout</span>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Shipping and Payment Form -->
        <div class="lg:w-2/3">
            <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                @csrf
                
                <!-- Shipping Information -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-200">Shipping Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', Auth::user()->name) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $contact ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" id="address" name="address" value="{{ old('address', $primaryAddress?->address ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $primaryAddress?->city ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                            <input type="text" id="state" name="state" value="{{ old('state', $primaryAddress?->region ?? '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">Zip/Postal Code</label>
                            <input type="text" id="zip" name="zip" value="{{ old('zip', $primaryAddress?->zipcode ?? '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <input type="text" id="country" name="country" value="{{ old('country', $primaryAddress?->country ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                    </div>
                </div>
                
                <!-- Payment Information -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-200">Payment Method</h2>
                    <div class="flex items-start gap-3">
                        <input type="radio" id="cash-on-delivery" name="payment_method"
                               value="cash_on_delivery" class="mt-1 h-4 w-4 text-[#C13608]"
                               checked required>
                        <label for="cash-on-delivery" class="block text-sm text-gray-700">
                            <span class="font-medium">Cash on Delivery</span>
                            <span class="mt-1 block text-gray-500">
                                Pay in cash when your order arrives.
                            </span>
                        </label>
                    </div>
                    <p class="mt-4 text-sm text-gray-500">
                        Card and mobile-money payments will be available when a payment provider is configured.
                    </p>
                </div>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div class="lg:w-1/3">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-200">Order Summary</h2>
                
                                
                <div class="mb-5 divide-y divide-gray-100">
                    @foreach($cartItems as $item)
                        <div class="flex justify-between gap-4 py-2 text-sm">
                            <span class="text-gray-600">
                                {{ $item->product_name }} × {{ $item->quantity }}
                            </span>
                            <span class="font-medium">
                                UGX {{ number_format($item->price * $item->quantity, 2) }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">UGX {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-medium text-green-600">Free</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax (6%)</span>
                        <span class="font-medium">UGX {{ number_format($tax, 2) }}</span>
                    </div>
                </div>

                <div class="flex justify-between text-lg font-bold pt-4 border-t border-gray-200 mb-6">
                    <span>Total</span>
                    <span>UGX {{ number_format($total, 2) }}</span>
                </div>

                <button type="submit" form="checkout-form"
                    class="w-full py-4 bg-[#FFC000] hover:bg-[#e6ac00] text-gray-800 font-bold rounded-lg transition-colors flex items-center justify-center">
                    <i class="fas fa-lock mr-2"></i> Place Order
                </button>
            </div>
        </div>
    </div>
    @if ($errors->any())
    <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</div>
@endsection
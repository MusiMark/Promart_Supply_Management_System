@extends('layouts.customer-nonav')

@section('title', 'Checkout')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <!-- Page Title and Breadcrumbs -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Checkout</h1>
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
                    <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-200">Shipping Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Full
                                Name</label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', Auth::user()->name) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $contact ?? '') }}"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" id="address" name="address"
                                value="{{ old('address', $primaryAddress?->address ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" id="city" name="city"
                                value="{{ old('city', $primaryAddress?->city ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="state"
                                class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                            <input type="text" id="state" name="state"
                                value="{{ old('state', $primaryAddress?->region ?? '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">Zip/Postal
                                Code</label>
                            <input type="text" id="zip" name="zip"
                                value="{{ old('zip', $primaryAddress?->zipcode ?? '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <input type="text" id="country" name="country"
                                value="{{ old('country', $primaryAddress?->country ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFC000]">
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-200">Payment Method</h2>
                    <div class="space-y-3">
                        @if ($paymentRef?->type == 'mobile_money')
                        <!-- Mobile Money -->
                        <div
                            class="group relative flex items-center gap-3 border border-gray-200 rounded-lg p-4 transition-all duration-300 hover:border-[#FFC000] hover:bg-[#FFC000]/[0.04] has-[:checked]:border-[#FFC000] has-[:checked]:bg-[#FFC000]/[0.07] has-[:checked]:ring-1 has-[:checked]:ring-[#FFC000]/40">
                            <a href="{{ route('profile.payments.demo')}}"
                                class="absolute inset-0 z-10 rounded-lg no-underline"
                                aria-label="Edit Mobile Money"></a>
                            <div class="flex-1 min-w-0">
                                <span class="block font-medium text-gray-800">Mobile Money</span>
                                <span class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-500">
                                    <span
                                        class="font-mono tracking-wider text-gray-700">{{substr($paymentRef?->phone_encrypted,
                                        0, 4);}} •••• {{substr($paymentRef?->phone_encrypted, -4);}}</span>
                                </span>
                            </div>
                            <span
                                class="mr-5 inline-flex items-center gap-1 text-[0.78rem] font-semibold leading-none text-[#C13608] whitespace-nowrap flex-shrink-0 transition-transform duration-300 group-hover:translate-x-1">
                                Edit <i class="fas fa-chevron-right text-[0.6rem]"></i>
                            </span>
                            <input type="hidden" name="payment_method" value="cash_on_delivery" form="checkout-form">
                        </div>
                        @elseif($paymentRef?->type == 'card')
                        <!-- Credit / Debit Card -->
                        <div
                            class="group relative flex items-center gap-3 border border-gray-200 rounded-lg p-4 transition-all duration-300 hover:border-[#FFC000] hover:bg-[#FFC000]/[0.04]">
                            <a href="{{ route('profile.payments.demo')}}"
                                class="absolute inset-0 z-10 rounded-lg no-underline"
                                aria-label="Edit Credit or Debit Card"></a>
                            <div class="flex-1 min-w-0">
                                <span class="block font-medium text-gray-800">Credit / Debit Card</span>
                                <span class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-500">
                                    <span class="font-mono tracking-wider text-gray-700">•••• •••• •••• {{
                                        $paymentRef?->last_four }}</span>
                                    @if ($paymentRef?->brand == 'visa')
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.5 rounded text-[0.68rem] font-bold tracking-wider leading-none bg-blue-50 text-blue-700 border border-blue-100">VISA</span>
                                    @elseif($paymentRef?->brand == 'mastercard')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-1.5 py-0.5 rounded text-[0.68rem] font-bold tracking-wider leading-none bg-red-50 text-red-700 border border-red-100">
                                        <span class="inline-flex items-center" aria-hidden="true">
                                            <span class="w-2 h-2 rounded-full bg-[#EB001B]"></span>
                                            <span class="w-2 h-2 rounded-full bg-[#F79E1B] -ml-1 opacity-90"></span>
                                        </span>
                                        Mastercard
                                    </span>
                                    @endif
                                </span>
                            </div>
                            <span
                                class="mr-5 inline-flex items-center gap-1 text-[0.78rem] font-semibold leading-none text-[#C13608] whitespace-nowrap flex-shrink-0 transition-transform duration-300 group-hover:translate-x-1">
                                Edit <i class="fas fa-chevron-right text-[0.6rem]"></i>
                            </span>
                            <input type="hidden" name="payment_method" value="cash_on_delivery" form="checkout-form">
                        </div>
                        @else
                        <!-- Cash on Delivery -->
                        <div
                            class="group relative flex items-center gap-3 border border-gray-200 rounded-lg p-4 transition-all duration-300 hover:border-[#FFC000] hover:bg-[#FFC000]/[0.04]">
                            <a href="{{ route('profile.payments.demo')}}"
                                class="absolute inset-0 z-10 rounded-lg no-underline"
                                aria-label="Edit Cash on Delivery"></a>
                            <div class="flex-1 min-w-0">
                                <span class="block font-medium text-gray-800">Cash on Delivery</span>
                                <span class="mt-1 block text-sm text-gray-500">
                                    Pay in cash when your order arrives.
                                </span>
                            </div>
                            <span
                                class="mr-5 inline-flex items-center gap-1 text-[0.78rem] font-semibold leading-none text-[#C13608] whitespace-nowrap flex-shrink-0 transition-transform duration-300 group-hover:translate-x-1">
                                Edit <i class="fas fa-chevron-right text-[0.6rem]"></i>
                            </span>
                            <input type="hidden" name="payment_method" value="cash_on_delivery" form="checkout-form">
                        </div>
                        @endif
                    </div>

                    <p class="mt-5 text-sm text-gray-500 flex items-start gap-2">
                        <i class="fas fa-shield-alt text-green-600 mt-0.5"></i>
                        <span>Your payment details are encrypted and processed securely. You can update your saved
                            methods at any time.</span>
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
                    <div class="flex items-start gap-3 px-1 py-3 border-b border-gray-100">
                        <img src="{{ asset($item->image_url ?? 'storage/logo/placeholder.avif') }}"
                            alt="{{ $item->product_name ?? '' }}"
                            class="w-14 h-14 rounded-lg object-cover bg-gray-100 border border-gray-100 flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 leading-snug line-clamp-2 break-words"
                                title="{{ $item->product_name ?? '' }}">
                                {{ $item->product_name }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">Qty: {{ $item->quantity }}</p>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 whitespace-nowrap pt-0.5">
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
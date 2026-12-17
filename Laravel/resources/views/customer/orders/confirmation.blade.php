<!-- resources/views/order_confirmation.blade.php -->
@extends('layouts.nonav')

@section('title', "Order:{$order->id} Confirmed")

@section('content')
<style>
    @keyframes pop {
            0%   { transform: scale(0); opacity: 0; }
            60%  { transform: scale(1.15); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        .success-check {
            animation: pop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
</style>
@php
    $itemCount     = $items->sum('quantity');
    $subtotal      = $items->sum(fn ($item) => $item->quantity * $item->price);
    $shipping      = max(0, $order->amount - $subtotal);

    $statusDisplay = ucfirst(strtolower($order->status));
    $style         = $statusStyles[$statusDisplay] ?? ['badge' => 'bg-gray-100 text-gray-800', 'dot' => 'bg-gray-500'];

    $createdAt     = date('d M Y, h:i A', strtotime($order->created_at));
    $deliveryAt    = $order->delivery_date ? date('d M Y', strtotime($order->delivery_date)) : 'TBD';
@endphp

<!-- ============================= MAIN ============================= -->
<main class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

        <!-- ============ SUCCESS BANNER ============ -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8 sm:p-10 text-center mb-6">

            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 success-check">
                <i class="fas fa-check text-3xl text-green-600"></i>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                Order Confirmed!
            </h1>

            <p class="text-base sm:text-lg font-medium text-[#C13608] mt-2">
                Thank you for shopping with us!
            </p>

            <p class="text-gray-600 mt-3">
                Your order
                <span class="font-semibold text-gray-900">{{ $order->id }}</span>
                has been placed successfully.
            </p>

            <p class="text-sm text-gray-500 mt-1">
                We've sent a confirmation email to
                <span class="text-gray-700">{{ Auth::user()->email }}</span>
            </p>

            <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                    Pending
                </span>
                <span class="text-gray-400">Placed {{ $createdAt }}</span>
            </div>
        </div>

        <!-- ============ ORDER SUMMARY ============ -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">

            <!-- Header -->
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Order Summary</h2>
                <span class="text-xs text-gray-500">
                    {{ $itemCount }} {{ $itemCount === 1 ? 'item' : 'items' }}
                </span>
            </div>

            <!-- Items -->
            @if(count($items))
                <ul class="divide-y divide-gray-100">
                    @foreach($items as $item)
                        @php $lineTotal = $item->quantity * $item->price; @endphp

                        <li class="p-5 flex items-center gap-4">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-gray-100 shrink-0 flex items-center justify-center">
                                <img src="{{ asset($item->image_url ?? 'storage/logo/placeholder.avif') }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover" loading="lazy">
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $item->product_name }}
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Qty {{ $item->quantity }} × UGX {{ number_format($item->price, 2) }}
                                </p>
                            </div>

                            <p class="text-sm font-semibold text-gray-900 whitespace-nowrap">
                                UGX {{ number_format($lineTotal, 2) }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="p-10 text-center text-sm text-gray-500">
                    No items recorded for this order.
                </div>
            @endif

            <!-- Totals -->
            <div class="p-5 bg-gray-50 border-t border-gray-100">
                <dl class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd class="text-gray-900 whitespace-nowrap">
                            UGX {{ number_format($subtotal, 2) }}
                        </dd>
                    </div>

                    @if($shipping > 0)
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Shipping &amp; handling</dt>
                            <dd class="text-gray-900 whitespace-nowrap">
                                UGX {{ number_format($shipping, 2) }}
                            </dd>
                        </div>
                    @endif

                    <div class="flex items-center justify-between pt-3 mt-3 border-t border-gray-200">
                        <dt class="text-base font-semibold text-gray-900">Total</dt>
                        <dd class="text-base font-bold text-gray-900 whitespace-nowrap">
                            UGX {{ number_format($order->amount, 2) }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- ============ DELIVERY & PAYMENT DETAILS ============ -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">
            <h2 class="text-sm font-semibold text-gray-900 mb-4">Delivery &amp; Payment</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Estimated Delivery</p>
                    <p class="text-gray-900 font-medium mt-1">{{ $deliveryAt }}</p>
                </div>

                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Payment Method</p>
                    <p class="text-gray-900 font-medium mt-1">{{ $order->payment_method ? ucwords(str_replace('_', ' ', $order->payment_method)) : '—' }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Shipping Address</p>
                    <p class="text-gray-700 mt-1 flex items-start gap-2">
                        <i class="fas fa-map-marker-alt text-orange-500 mt-1 shrink-0"></i>
                        <span>{{ $order->shipping_address ?? '—' }}</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- ============ ACTIONS ============ -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-medium rounded-lg text-white bg-[#C13608] hover:bg-[#D24C0E] transition-colors">
                <i class="fas fa-shopping-bag text-xs"></i>
                Continue Shopping
            </a>

            <a href="{{ route('orders.show', $order->id) }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 transition">
                <i class="far fa-eye text-xs"></i>
                View Order Details
            </a>
        </div>

        <!-- ============ HELPFUL LINKS ============ -->
        <div class="mt-8 text-center text-xs text-gray-500">
            <p>
                Need help with your order?
                <a href="#" class="text-orange-600 hover:text-orange-700 font-medium">Contact Support</a>
                <span class="mx-2 text-gray-300">·</span>
                <a href="#" class="text-orange-600 hover:text-orange-700 font-medium">Track Order</a>
            </p>
        </div>

    </div>
</main>
@endsection
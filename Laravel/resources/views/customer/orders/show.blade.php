@extends('layouts.customer-nonav')

@section('title', $order->id)

@section('content')
@php
$statusStyles = [
'Pending' => ['badge' => 'bg-yellow-100 text-yellow-800', 'dot' => 'bg-yellow-500'],
'Processing' => ['badge' => 'bg-blue-100 text-blue-800', 'dot' => 'bg-blue-500'],
'Shipped' => ['badge' => 'bg-indigo-100 text-indigo-800', 'dot' => 'bg-indigo-500'],
'Delivered' => ['badge' => 'bg-green-100 text-green-800', 'dot' => 'bg-green-500'],
'Cancelled' => ['badge' => 'bg-red-100 text-red-800', 'dot' => 'bg-red-500'],
'Refunded' => ['badge' => 'bg-gray-100 text-gray-800', 'dot' => 'bg-gray-500'],
];

$itemCount = $items->sum('quantity');
$subtotal = $items->sum(fn ($item) => $item->quantity * $item->price);
$shipping = max(0, $order->amount - $subtotal);

$statusDisplay = ucfirst(strtolower($order->status));
$style = $statusStyles[$statusDisplay] ?? ['badge' => 'bg-gray-100 text-gray-800', 'dot' => 'bg-gray-500'];

$createdAt = date('d M Y, h:i A', strtotime($order->created_at));
$deliveryAt = $order->delivery_date ? date('d M Y', strtotime($order->delivery_date)) : 'TBD';
@endphp

<!-- ============================= PAGE HEADER ============================= -->
<div class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <nav class="text-xs sm:text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('orders.index') }}" class="hover:text-[#C13608] transition-colors">My Orders</a>
            <span class="mx-2 text-gray-300">></span>
            <span class="text-gray-900 font-medium">{{ $order->id }}</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $order->id }}</h1>

                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $style['badge'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $style['dot'] }}"></span>
                        {{ $statusDisplay }}
                    </span>
                </div>

                <p class="text-gray-600 mt-1">Placed {{ $createdAt }}</p>

                @if($statusDisplay === 'Cancelled')
                <p class="text-xs text-gray-400 mt-1">
                    Cancelled on {{ date('d M Y', strtotime($order->updated_at)) }}
                </p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('orders.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left text-xs"></i> Back to Orders
                </a>

                @if(in_array($statusDisplay, ['Pending', 'Processing']))
                <form action=" {{ route('orders.cancel', $order->id) }} " method="post">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 transition">
                        <i class="fas fa-times-circle text-xs"></i> Cancel Order
                    </button>
                </form>
                @else
                <form action=" {{ route('orders.reorder', $order->id) }} " method="post">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg text-white bg-orange-600 hover:bg-orange-700 transition">
                        @if(in_array($statusDisplay, ['Delivered', 'Shipped']))
                        <i class="fas fa-redo text-xs"></i> Reorder
                        @else
                        <i class="fas fa-cart-plus text-xs"></i> Buy Again
                        @endif
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ============================= MAIN: ITEMS + DETAILS ============================= -->
<div class="bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-6">

            <!-- ================= ITEMS + TOTALS ================= -->
            <section class="flex-1 min-w-0 space-y-4">

                <!-- Items card -->
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-gray-900">
                            Items ({{ $itemCount }})
                        </h2>
                        <span class="text-xs text-gray-500">
                            {{ count($items) }} {{ count($items) === 1 ? 'product' : 'products' }}
                        </span>
                    </div>

                    @if(count($items))
                    <ul class="divide-y divide-gray-100">
                        @foreach($items as $item)
                        @php $lineTotal = $item->quantity * $item->price; @endphp

                        <li>
                            <a href=" {{ route('products.show', [$item->product->subCategory->category_id, $item->product->subcategory_id, $item->product_id]) }}"
                                class="group flex items-center gap-4 p-5 hover:bg-gray-50 transition-colors">

                                {{-- Product image --}}
                                <div
                                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-gray-100 shrink-0 flex items-center justify-center">
                                    <img src="{{ asset($item->product->image_url ?? 'storage/logo/placeholder.avif') }}"
                                        alt="{{ $item->product->product_name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy">
                                </div>

                                {{-- Product info --}}
                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-sm font-medium text-gray-900 group-hover:text-orange-600 transition-colors truncate">
                                        {{ $item->product->product_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Qty {{ $item->quantity }} × UGX {{ number_format($item->price, 2) }}
                                    </p>
                                </div>

                                {{-- Line total --}}
                                <p class="text-sm font-semibold text-gray-900 whitespace-nowrap">
                                    UGX {{ number_format($lineTotal, 2) }}
                                </p>

                                {{-- Chevron --}}
                                <i
                                    class="fas fa-chevron-right text-xs text-gray-300 group-hover:text-orange-500 group-hover:translate-x-0.5 transition-all"></i>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <div class="p-10 text-center text-sm text-gray-500">
                        No items recorded for this order.
                    </div>
                    @endif
                </div>

                <!-- Totals card -->
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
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

                        <div class="flex items-center justify-between pt-3 mt-3 border-t border-gray-100">
                            <dt class="text-base font-semibold text-gray-900">Total</dt>
                            <dd class="text-base font-bold text-gray-900 whitespace-nowrap">
                                UGX {{ number_format($order->amount, 2) }}
                            </dd>
                        </div>
                    </dl>
                </div>

            </section>

            <!-- ================= ORDER DETAILS SIDEBAR ================= -->
            <aside class="w-full lg:w-80 lg:shrink-0">
                <div class="lg:sticky lg:top-28 space-y-4">

                    <!-- Order details -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
                        <h2 class="text-sm font-semibold text-gray-900 mb-4">Order Details</h2>

                        <dl class="space-y-4 text-sm">
                            <div>
                                <dt class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Status</dt>
                                <dd class="mt-1">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $style['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $style['dot'] }}"></span>
                                        {{ $statusDisplay }}
                                    </span>
                                </dd>
                            </div>

                            <div>
                                <dt class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Placed</dt>
                                <dd class="mt-1 text-gray-900">{{ $createdAt }}</dd>
                            </div>

                            <div>
                                <dt class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Delivery
                                    Date</dt>
                                <dd class="mt-1 text-gray-900">{{ $deliveryAt }}</dd>
                            </div>

                            <div>
                                <dt class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Payment
                                    Method</dt>
                                <dd class="mt-1 text-gray-900">{{ $order->payment_method ? ucwords(str_replace('_', ' ',
                                    $order->payment_method)) : '—' }}</dd>
                            </div>

                            <div>
                                <dt class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Shipping
                                    Address</dt>
                                <dd class="mt-1 text-gray-700 flex items-start gap-2">
                                    <i class="fas fa-map-marker-alt text-orange-500 mt-1 shrink-0"></i>
                                    <span>{{ $order->shipping_address ?? '—' }}</span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
                        <h2 class="text-sm font-semibold text-gray-900 mb-3">Actions</h2>

                        <div class="space-y-2">
                            <a href="#"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 transition">
                                <i class="fas fa-file-download text-xs"></i> Download Invoice
                            </a>

                            <a href="#"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 transition">
                                <i class="fas fa-headset text-xs"></i> Contact Support
                            </a>
                        </div>
                    </div>

                </div>
            </aside>

        </div>
    </div>
</div>
@endsection
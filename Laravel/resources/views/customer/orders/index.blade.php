@extends('layouts.nonav')

@section('title', 'My Orders')

@section('content')
@php
    /* Status → badge + dot colour (Tailwind) */
    $statusStyles = [
        'Pending'    => ['badge' => 'bg-yellow-100 text-yellow-800', 'dot' => 'bg-yellow-500'],
        'Processing' => ['badge' => 'bg-blue-100 text-blue-800',     'dot' => 'bg-blue-500'],
        'Shipped'    => ['badge' => 'bg-indigo-100 text-indigo-800', 'dot' => 'bg-indigo-500'],
        'Delivered'  => ['badge' => 'bg-green-100 text-green-800',   'dot' => 'bg-green-500'],
        'Cancelled'  => ['badge' => 'bg-red-100 text-red-800',       'dot' => 'bg-red-500'],
        'Refunded'   => ['badge' => 'bg-gray-100 text-gray-800',     'dot' => 'bg-gray-500'],
    ];

    $collection = $orders->getCollection();

    $statusCounts = $collection->countBy(fn ($o) => strtolower($o->status));

    $totalOrders  = $orders->total(); 
    $activeOrders = ($statusCounts['pending'] ?? 0) + ($statusCounts['processing'] ?? 0) + ($statusCounts['shipped'] ?? 0);
    $totalSpent   = $collection->sum('amount');


    $tabs = [
        'all'        => 'All Orders',
        'pending'    => 'Pending',
        'processing' => 'Processing',
        'shipped'    => 'Shipped',
        'delivered'  => 'Delivered',
        'cancelled'  => 'Cancelled',
    ];
@endphp

<!-- ============================= PAGE HEADER ============================= -->
<div class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <h1 class="text-3xl font-bold text-gray-900 text-center">My Orders</h1>
            <!-- Quick stats -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="bg-orange-50 rounded-xl px-4 py-3 text-center">
                    <p class="text-2xl font-bold text-gray-900">{{ $totalOrders }}</p>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mt-0.5">Orders</p>
                </div>
                <div class="bg-orange-50 rounded-xl px-4 py-3 text-center">
                    <p class="text-2xl font-bold text-gray-900">{{ $activeOrders }}</p>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mt-0.5">Active</p>
                </div>
                <div class="bg-orange-50 rounded-xl px-4 py-3 text-center col-span-2 sm:col-span-1">
                    <p class="text-lg font-bold text-gray-900 whitespace-nowrap">
                        UGX {{ number_format($totalSpent) }}
                    </p>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mt-0.5">Total Spent</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================= SIDEBAR + ORDERS ============================= -->
<div class="bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col-reverse lg:flex-row gap-6">

            <!-- ================= FILTER SIDEBAR ================= -->
            <aside class="w-full lg:w-64 lg:shrink-0">
                <div class="lg:sticky lg:top-28 space-y-4">

                    <!-- Status filter (vertical list) -->
                    <div class="bg-white rounded-xl border border-gray-200 p-4">
                        <h3 class="text-[11px] uppercase tracking-wider font-semibold text-gray-400 mb-3">
                            Status
                        </h3>
                        <div id="filterTabs" class="space-y-1">
                            @foreach($tabs as $key => $label)
                                @php
                                    $count   = $key === 'all' ? $totalOrders : ($statusCounts[$key] ?? 0);
                                    $isFirst = $loop->first;
                                @endphp
                                <button
                                    type="button"
                                    data-filter="{{ $key }}"
                                    class="filter-tab w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                                        {{ $isFirst
                                            ? 'bg-[#C13608] text-white'
                                            : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                                >
                                    <span>{{ $label }}</span>
                                    <span class="tab-count inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[0.72rem] font-semibold
                                        {{ $isFirst ? 'bg-white/25 text-white' : 'bg-black/5 text-gray-600' }}">
                                        {{ $count }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Search -->
                    <div class="bg-white rounded-xl border border-gray-200 p-4">
                        <label for="orderSearch" class="block text-[11px] uppercase tracking-wider font-semibold text-gray-400 mb-2">
                            Search
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fas fa-search text-xs"></i>
                            </span>
                            <input
                                type="text"
                                id="orderSearch"
                                placeholder="Order, status, address..."
                                class="w-full pl-8 pr-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                            >
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="bg-white rounded-xl border border-gray-200 p-4">
                        <label for="orderSort" class="block text-[11px] uppercase tracking-wider font-semibold text-gray-400 mb-2">
                            Sort by
                        </label>
                        <select
                            id="orderSort"
                            class="w-full py-2 px-3 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        >
                            <option value="newest">Newest first</option>
                            <option value="oldest">Oldest first</option>
                            <option value="high">Amount: High → Low</option>
                            <option value="low">Amount: Low → High</option>
                        </select>
                    </div>


                </div>
            </aside>

            <!-- ================= ORDERS COLUMN ================= -->
            <section class="flex-1 min-w-0">

                <!-- Result meta -->
                <div class="flex items-center justify-between mb-4 px-1">
                    <p class="text-sm text-gray-600">
                        Showing <span id="resultCount" class="font-semibold text-gray-900">{{ $totalOrders }}</span>
                        of {{ $totalOrders }} orders
                    </p>
                    <a href="#"
                       class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg text-white bg-orange-600 hover:bg-orange-700 transition">
                        <i class="fas fa-file-download text-xs"></i> Export
                    </a>
                </div>

                <!-- ============== ORDERS LIST ============== -->
                <div id="ordersList" class="space-y-4">

                    @foreach($orders as $order)
                        @php
                            $statusKey     = strtolower($order->status);
                            $statusDisplay = ucfirst($statusKey);
                            $style         = $statusStyles[$statusDisplay] ?? ['badge' => 'bg-gray-100 text-gray-800', 'dot' => 'bg-gray-500'];

                            $createdAt  = date('d M Y, h:i A', strtotime($order->created_at));
                            $deliveryAt = $order->delivery_date ? date('d M Y', strtotime($order->delivery_date)) : 'TBD';
                        @endphp

                        <article
                            class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-xl hover:-translate-y-0.5 hover:border-gray-300 transition-all overflow-hidden"
                            data-status="{{ $statusKey }}"
                            data-total="{{ $order->amount }}"
                            data-date="{{ $order->created_at }}"
                        >
                            {{-- Card head --}}
                            <div class="p-5 flex flex-row items-start justify-between gap-3 border-b border-gray-100">
                                <div>
                                    <p class="font-semibold tracking-wide text-gray-900 text-sm sm:text-base">
                                        {{ $order->id }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Placed {{ $createdAt }}
                                    </p>
                                </div>

                                {{-- Status + (for cancelled only) date underneath --}}
                                <div class="flex flex-col items-start sm:items-end gap-1 self-start sm:self-start">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $style['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $style['dot'] }}"></span>
                                        {{ $statusDisplay }}
                                    </span>

                                    @if($statusDisplay === 'Cancelled')
                                        <span class="text-[11px] text-gray-400 pr-1">
                                            Cancelled on {{ date('d M Y', strtotime($order->updated_at)) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Card body --}}
                            <div class="p-5">

                                <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-between">
                                    <div>
                                        <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Quantity</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1 whitespace-nowrap">
                                            {{$order->items_count}}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Amount</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1 whitespace-nowrap">
                                            UGX {{ number_format($order->amount, 2) }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Delivery Date</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $deliveryAt }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Payment</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">
                                            {{ $order->payment_method ? ucwords(str_replace('_', ' ', $order->payment_method)) : '—' }}
                                        </p>
                                    </div>
                                    <div class="col-span-2 sm:max-w-xs / sm:flex-1">
                                        <p class="text-[11px] uppercase tracking-wider font-semibold text-gray-400">Shipping Address</p>
                                        <p class="text-sm text-gray-700 mt-1 flex items-start gap-2">
                                            <i class="fas fa-map-marker-alt text-orange-500 mt-1 shrink-0"></i>
                                            <span class="truncate flex-1 min-w-0">{{ $order->shipping_address ?? '—' }}</span>
                                        </p>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="mt-5 flex flex-wrap flex-col items-center gap-2 sm:flex-row sm:justify-end">
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 transition sm:w-fit">
                                        <i class="far fa-eye text-xs"></i> View Details
                                    </a>

                                    @if(in_array($statusDisplay, ['Pending', 'Processing']))
                                        <form action=" {{ route('orders.cancel', $order->id) }} " method="post" class="w-full">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 transition sm:w-fit">
                                                <i class="fas fa-times-circle text-xs"></i> Cancel Order
                                        </button>                        
                                        </form>
                                    @else
                                        <form action=" {{ route('orders.reorder', $order->id) }} " method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium rounded-lg text-white bg-orange-600 hover:bg-orange-700 transition sm:w-fit">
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
                        </article>
                    @endforeach
                </div>

                <!-- ============== EMPTY STATE ============== -->
                <div id="emptyState" class="hidden">
                    <div class="bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center">
                        <div class="mx-auto w-14 h-14 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 text-xl mb-4">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900">No orders found</h3>
                        <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">
                            We couldn't find any orders matching your filters. Try a different status or clear your search.
                        </p>
                        <button
                            type="button"
                            id="clearFilters"
                            class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium rounded-lg text-white bg-orange-600 hover:bg-orange-700 transition">
                            <i class="fas fa-undo text-xs"></i> Clear Filters
                        </button>
                    </div>
                </div>

                <!-- ============== PAGINATION ============== -->
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-gray-600">
                        Page <span class="font-semibold text-gray-900">1</span> of
                        <span class="font-semibold text-gray-900">1</span>
                    </p>
                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button class="px-3 py-2 text-sm rounded-lg border border-gray-300 text-gray-400 bg-white cursor-not-allowed" disabled>
                            <i class="fas fa-chevron-left text-xs"></i>
                        </button>
                        <button class="px-3.5 py-2 text-sm font-medium rounded-lg bg-orange-600 text-white">1</button>
                        <button class="px-3 py-2 text-sm rounded-lg border border-gray-300 text-gray-400 bg-white cursor-not-allowed" disabled>
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </nav>
                </div>

            </section>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    /* ============================================================
     |  ORDERS: filtering, searching and sorting
     ============================================================ */
    (function () {
        const list        = document.getElementById('ordersList');
        const cards       = Array.from(list.querySelectorAll('article'));
        const tabs        = Array.from(document.querySelectorAll('.filter-tab'));
        const searchBox   = document.getElementById('orderSearch');
        const sortSelect  = document.getElementById('orderSort');
        const emptyState  = document.getElementById('emptyState');
        const resultCount = document.getElementById('resultCount');
        const clearBtn    = document.getElementById('clearFilters');

        /* Sidebar list active/inactive classes */
        const TAB_ACTIVE = [
            'bg-[#C13608]', 'text-white'
        ];
        const TAB_INACTIVE = [
            'text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900'
        ];
        const COUNT_ACTIVE   = ['bg-white/25', 'text-white'];
        const COUNT_INACTIVE = ['bg-black/5', 'text-gray-600'];

        let activeFilter = 'all';
        let searchTerm   = '';

        function setTabState(tab, isActive) {
            tab.classList.remove(...TAB_ACTIVE, ...TAB_INACTIVE);
            tab.classList.add(...(isActive ? TAB_ACTIVE : TAB_INACTIVE));

            const count = tab.querySelector('.tab-count');
            if (count) {
                count.classList.remove(...COUNT_ACTIVE, ...COUNT_INACTIVE);
                count.classList.add(...(isActive ? COUNT_ACTIVE : COUNT_INACTIVE));
            }
        }

        function applyFilters() {
            let visible = 0;

            cards.forEach(card => {
                const status   = card.dataset.status;
                const haystack = card.innerText.toLowerCase();

                const matchesStatus = activeFilter === 'all' || status === activeFilter;
                const matchesSearch = !searchTerm || haystack.includes(searchTerm);

                if (matchesStatus && matchesSearch) {
                    card.classList.remove('hidden');
                    visible++;
                } else {
                    card.classList.add('hidden');
                }
            });

            resultCount.textContent = visible;
            emptyState.classList.toggle('hidden', visible > 0);
        }

        /* Status tabs */
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                activeFilter = tab.dataset.filter;
                tabs.forEach(t => setTabState(t, t === tab));
                applyFilters();
            });
        });

        /* Search (debounced) */
        let searchTimer;
        searchBox.addEventListener('input', e => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                searchTerm = e.target.value.trim().toLowerCase();
                applyFilters();
            }, 200);
        });

        /* Sort */
        sortSelect.addEventListener('change', () => {
            const mode = sortSelect.value;

            const sorted = [...cards].sort((a, b) => {
                if (mode === 'high' || mode === 'low') {
                    const diff = parseFloat(a.dataset.total) - parseFloat(b.dataset.total);
                    return mode === 'high' ? -diff : diff;
                }
                const da = new Date(a.dataset.date.replace(' ', 'T')).getTime();
                const db = new Date(b.dataset.date.replace(' ', 'T')).getTime();
                return mode === 'newest' ? db - da : da - db;
            });

            sorted.forEach(card => list.appendChild(card));
        });

        /* Clear filters */
        clearBtn.addEventListener('click', () => {
            activeFilter = 'all';
            searchTerm   = '';
            searchBox.value = '';
            tabs.forEach((t, i) => setTabState(t, i === 0));
            applyFilters();
        });

        applyFilters();
    })();
</script>
@endsection

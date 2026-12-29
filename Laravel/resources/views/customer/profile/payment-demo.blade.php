@extends('layouts.customer-nonav')

@section('title', 'Payment Methods- Demo')

@section('content')
@php
/* ---------- Transaction rows for the table ---------- */
$statusMeta = [
'succeeded' => ['label' => 'Paid', 'class' => 'bg-green-50 text-green-600'],
'pending' => ['label' => 'Pending', 'class' => 'bg-amber-50 text-amber-700'],
'failed' => ['label' => 'Failed', 'class' => 'bg-red-50 text-red-600'],
'refunded' => ['label' => 'Refunded', 'class' => 'bg-amber-50 text-amber-700'],
];

@endphp

<div class="min-h-screen bg-gray-50">
    <!-- Page header -->
    <div class="bg-white py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Payment Methods</h1>
                    <p class="text-gray-500 mt-1 text-sm sm:text-base">
                        View your payment options and checkout history.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Sidebar -->
            <div class="w-full lg:w-1/4">
                @include('components.account-setting-menu')

                <!-- Summary -->
                <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Payment Summary</h2>
                    </div>
                    <div class="p-5 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Mobile money</span>
                            <span class="font-semibold text-gray-900" id="summaryMomoCount">{{ $momoCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Cards</span>
                            <span class="font-semibold text-gray-900" id="summaryCardCount">{{ $cardCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Default method</span>
                            <span class="font-semibold text-gray-900 text-right" id="summaryDefaultLabel">{{
                                $defaultLabel }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Wallet balance</span>
                            <span class="font-semibold text-gray-900">UGX {{ number_format($walletBalance) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Help -->
                <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Need Help?</h2>
                    </div>
                    <div class="p-5 text-sm text-gray-600 space-y-3">
                        <p>Having trouble with mobile money or cash on delivery? Our support team is available 24/7.</p>
                        <a href="#"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition w-full">
                            <i class="fas fa-life-ring"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="w-full lg:w-3/4">

                @if(session('status'))
                <div
                    class="mb-4 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                <!-- Wallet -->
                <div
                    class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-gradient-to-br from-gray-800 to-gray-700 p-6 text-white relative overflow-hidden">
                    <div
                        class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-yellow-400/20 blur-2xl pointer-events-none">
                    </div>
                    <div class="relative z-10">
                        <div class="text-xs font-medium uppercase tracking-wider text-white/70">Wallet Balance</div>
                        <div class="mt-1 flex items-baseline gap-1 text-3xl font-bold">
                            UGX {{ number_format($walletBalance) }} <small
                                class="text-sm font-normal text-white/60">UGX</small>
                        </div>
                        <div
                            class="mt-2 inline-flex items-center gap-1 rounded-full bg-yellow-400/15 px-3 py-1 text-xs font-semibold text-yellow-300">
                            <i class="fas fa-star"></i> {{ number_format($rewardPoints) }} reward points · Gold Member
                        </div>
                    </div>
                    <div class="relative z-10 flex flex-wrap gap-2">
                        <button type="button"
                            class="inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-white backdrop-blur-sm hover:bg-white/20 transition"
                            id="topUpBtn">
                            <i class="fas fa-plus"></i> Top Up
                        </button>
                        <button type="button"
                            class="inline-flex items-center gap-2 rounded-lg bg-yellow-400 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-yellow-300 transition"
                            id="useWalletBtn">
                            <i class="fas fa-bolt"></i> Auto-apply at Checkout
                        </button>
                    </div>
                </div>

                <!-- ============ Mobile Money Section ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-mobile-alt text-orange-700"></i> Mobile Money
                        </h2>
                        <span class="text-xs text-gray-500" id="momoCountLabel">{{ $momoCount }} account{{ $momoCount
                            === 1 ? '' : 's' }} on file</span>
                    </div>
                    <div class="p-6">
                        <div id="momoEmpty" class="hidden flex-col items-center justify-center py-10 text-center">
                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                <i class="fas fa-mobile-alt text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700">No mobile money accounts yet</p>
                            <p class="text-xs text-gray-500 mt-1">Add an MTN MoMo or Airtel Money number to get started.
                            </p>
                            <button type="button"
                                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-orange-700 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-orange-600 transition"
                                onclick="openMomoModal()">
                                <i class="fas fa-plus"></i> Add Mobile Money
                            </button>
                        </div>

                        <div id="momoGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- JS-populated from window.PAYMENT_PAGE_DATA -->
                        </div>

                        <div
                            class="mt-5 flex items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-4 text-xs text-blue-800">
                            <i class="fas fa-lock mt-0.5 shrink-0 text-base"></i>
                            <div>
                                <strong>Your payment information is secure.</strong>
                                We use industry-standard encryption and never store your full mobile money number on our
                                servers.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ Cards Section ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-credit-card text-orange-700"></i> Cards
                        </h2>
                        <span class="text-xs text-gray-500" id="cardCountLabel">{{ $cardCount }} card{{ $cardCount === 1
                            ? '' : 's' }} on file</span>
                    </div>
                    <div class="p-6">
                        <div id="cardEmpty" class="hidden flex-col items-center justify-center py-10 text-center">
                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                <i class="fas fa-credit-card text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700">No cards saved yet</p>
                            <p class="text-xs text-gray-500 mt-1">Add a Visa, Mastercard or Amex card to pay by card.
                            </p>
                            <button type="button"
                                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-orange-700 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-orange-600 transition"
                                onclick="openCardModal()">
                                <i class="fas fa-plus"></i> Add Card
                            </button>
                        </div>

                        <div id="cardsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <!-- JS-populated from window.PAYMENT_PAGE_DATA -->
                        </div>

                        <div
                            class="mt-5 flex items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-4 text-xs text-blue-800">
                            <i class="fas fa-lock mt-0.5 shrink-0 text-base"></i>
                            <div>
                                <strong>Your card details are secure.</strong>
                                We use 256-bit encryption and PCI-DSS compliant processing. Your full card number is
                                never stored.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ Cash on Delivery ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-truck text-orange-700"></i> Cash on Delivery
                        </h2>
                    </div>
                    <div class="p-6">
                        <div id="codRow"
                            class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-gray-200 p-4 transition {{ $codEnabled ? '' : 'opacity-50' }}"
                            data-payment-id="cod" data-payment-label="Cash on Delivery" data-type="cod">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                    <i class="fas fa-truck text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="flex flex-wrap items-center gap-2 text-sm font-semibold text-gray-900">
                                        Cash on Delivery
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full {{ $codEnabled ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }} px-2.5 py-0.5 text-[0.72rem] font-semibold"
                                            id="codBadge"><i class="fas fa-circle text-[0.55rem]"></i> {{ $codEnabled ?
                                            'Enabled' : 'Disabled' }}</span>
                                    </h4>
                                    <p class="mt-0.5 text-xs text-gray-500">Pay in cash when your order arrives</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" id="codDefaultBtn"
                                    class="set-default-btn inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-500 transition disabled:cursor-not-allowed [&:not(.active):hover]:border-yellow-400 [&:not(.active):hover]:text-orange-700 [&.active]:border-green-600 [&.active]:bg-green-50 [&.active]:text-green-600"
                                    {{ $codEnabled ? '' : 'disabled' }}>
                                    <i class="fas fa-star"></i> Set Default
                                </button>
                                <label class="relative inline-flex h-[26px] w-[46px] cursor-pointer items-center">
                                    <input type="checkbox" id="codToggle" class="peer sr-only" {{ $codEnabled
                                        ? 'checked' : '' }}>
                                    <span
                                        class="absolute inset-0 rounded-full bg-gray-300 transition peer-checked:bg-orange-700 peer-focus-visible:ring-2 peer-focus-visible:ring-yellow-400/40 after:absolute after:bottom-[3px] after:left-[3px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition after:content-[''] peer-checked:after:translate-x-5"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ Bank Transfer (Coming Soon) ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-building-columns text-orange-700"></i> Bank Transfer
                        </h2>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[0.72rem] font-semibold text-gray-500">Coming
                            Soon</span>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                <i class="fas fa-hourglass-half text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Coming Soon</p>
                            <p class="text-xs text-gray-500 mt-1 max-w-sm">
                                We're working on adding bank transfer support for Stanbic, Centenary, DFCU, Standard
                                Chartered and more.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ============ International Payments (Coming Soon) ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-globe text-orange-700"></i> International Payments
                        </h2>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[0.72rem] font-semibold text-gray-500">Coming
                            Soon</span>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                <i class="fas fa-hourglass-half text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Coming Soon</p>
                            <p class="text-xs text-gray-500 mt-1 max-w-sm">
                                PayPal, Flutterwave, Pesapal and other international gateways are on the way.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ============ Billing Address ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-map-location-dot text-orange-700"></i> Billing Address
                        </h2>
                        <button type="button"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                            id="addBillingBtn">
                            <i class="fas fa-plus"></i> Add Address
                        </button>
                    </div>
                    <div class="p-6" id="billingList">
                        <div class="group mb-3 flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 p-4 transition last:mb-0 hover:border-yellow-400/50 [&.selected]:border-orange-700 [&.selected]:bg-yellow-400/5"
                            data-address="home">
                            <div
                                class="relative h-5 w-5 shrink-0 rounded-full border-2 border-gray-200 transition [.selected_&]:border-orange-700">
                                <div class="absolute inset-[3px] hidden rounded-full bg-orange-700 [.selected_&]:block">
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-sm font-semibold text-gray-900">Home <span
                                        class="ml-1 inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[0.72rem] font-semibold text-blue-600"><i
                                            class="fas fa-circle text-[0.55rem]"></i> Default</span></h4>
                                <p class="mt-0.5 text-xs text-gray-500">Plot 12, Ntinda Road, Kampala, Uganda</p>
                            </div>
                            <button type="button"
                                class="edit-billing inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                <i class="fas fa-pen"></i> Edit
                            </button>
                        </div>
                        <div class="group mb-3 flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 p-4 transition last:mb-0 hover:border-yellow-400/50 [&.selected]:border-orange-700 [&.selected]:bg-yellow-400/5"
                            data-address="work">
                            <div
                                class="relative h-5 w-5 shrink-0 rounded-full border-2 border-gray-200 transition [.selected_&]:border-orange-700">
                                <div class="absolute inset-[3px] hidden rounded-full bg-orange-700 [.selected_&]:block">
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-sm font-semibold text-gray-900">Work</h4>
                                <p class="mt-0.5 text-xs text-gray-500">Innovation Village, Ntinda, Kampala, Uganda</p>
                            </div>
                            <button type="button"
                                class="edit-billing inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                <i class="fas fa-pen"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============ Recent Transactions ============ -->
                <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                            <i class="fas fa-receipt text-orange-700"></i> Recent Transactions
                        </h2>
                        <a href="#" class="text-sm font-medium text-orange-600 hover:text-orange-500">View all →</a>
                    </div>
                    <div class="p-0">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr
                                        class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        <th class="px-4 py-3">Date</th>
                                        <th class="px-4 py-3">Description</th>
                                        <th class="px-4 py-3">Method</th>
                                        <th class="px-4 py-3">Amount</th>
                                        <th class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($transactionRows as $tr)
                                    @php $sm = $statusMeta[$tr['status']] ?? ['label' => ucfirst($tr['status']), 'class'
                                    => 'bg-gray-100 text-gray-600']; @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $tr['date'] }}</td>
                                        <td class="px-4 py-3">{{ $tr['description'] }}</td>
                                        <td class="px-4 py-3">{{ $tr['method'] }}</td>
                                        <td class="px-4 py-3">{{ $tr['amount'] }}</td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[0.72rem] font-semibold {{ $sm['class'] }}">
                                                <i class="fas fa-circle text-[0.55rem]"></i> {{ $sm['label'] }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No
                                            transactions yet.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ============ Mobile Money Modal ============ -->
<div class="fixed inset-0 z-[2000] hidden items-center justify-center bg-black/50 p-4" id="momoModal" role="dialog"
    aria-modal="true" aria-labelledby="momoModalTitle">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 id="momoModalTitle" class="text-lg font-semibold text-gray-900">Add Mobile Money</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" id="momoModalClose">
                <i class="fas fa-xmark text-xl"></i>
            </button>
        </div>
        <form id="momoForm" novalidate>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="momoProvider">Provider <span
                            class="text-orange-700">*</span></label>
                    <div class="relative">
                        <select id="momoProvider"
                            class="w-full appearance-none rounded-lg border border-gray-200 bg-white px-4 py-2.5 pr-10 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                            required>
                            <option value="mtn_momo_ug">MTN MoMo</option>
                            <option value="airtel_money_ug">Airtel Money</option>
                        </select>
                        <i
                            class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="momoNumberInput">Phone Number
                        <span class="text-orange-700">*</span></label>
                    <div
                        class="flex rounded-lg border border-gray-200 bg-white transition focus-within:border-yellow-400 focus-within:ring-2 focus-within:ring-yellow-400/20">
                        <span class="flex items-center border-r border-gray-200 px-4 text-sm text-gray-500">+256</span>
                        <input type="tel" id="momoNumberInput"
                            class="min-w-0 flex-1 rounded-r-lg bg-transparent px-4 py-2.5 text-sm text-gray-700 focus:outline-none"
                            placeholder="712345678" inputmode="numeric" maxlength="9" pattern="[0-9]{9}"
                            autocomplete="tel-national" required>
                    </div>
                    <p class="text-xs text-gray-500 mt-1.5">Ugandan number starting with 077/078/076/039 (MTN) or
                        070/075/074 (Airtel).</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="momoNameInput">Account Name <span
                            class="text-orange-700">*</span></label>
                    <input type="text" id="momoNameInput"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                        placeholder="As registered with the provider" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5"
                        for="momoNicknameInput">Nickname</label>
                    <input type="text" id="momoNicknameInput"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                        placeholder="e.g. Personal, Work">
                </div>
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" id="momoSetDefault"
                        class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                    <span class="text-sm text-gray-700">
                        <strong>Set as default payment method</strong><br>
                        <span class="text-gray-500">This account will be pre-selected at checkout.</span>
                    </span>
                </label>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 hover:border-yellow-400 hover:text-orange-700"
                    id="momoModalCancel">Cancel</button>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-transparent bg-orange-700 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-orange-700/25 transition hover:bg-orange-600 hover:-translate-y-px hover:shadow-xl hover:shadow-orange-700/30">
                    <i class="fas fa-lock"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============ Card Modal ============ -->
<div class="fixed inset-0 z-[2000] hidden items-center justify-center bg-black/50 p-4" id="cardModal" role="dialog"
    aria-modal="true" aria-labelledby="cardModalTitle">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 id="cardModalTitle" class="text-lg font-semibold text-gray-900">Add Card</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" id="cardModalClose">
                <i class="fas fa-xmark text-xl"></i>
            </button>
        </div>
        <form id="cardForm" novalidate>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="cardNumberInput">Card Number
                        <span class="text-orange-700">*</span></label>
                    <input type="text" id="cardNumberInput"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                        placeholder="1234 5678 9012 3456" inputmode="numeric" maxlength="19" autocomplete="cc-number"
                        required>
                    <p class="text-xs text-gray-500 mt-1.5" id="cardBrandHint">Enter your 16-digit card number.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="cardHolderInput">Cardholder Name
                        <span class="text-orange-700">*</span></label>
                    <input type="text" id="cardHolderInput"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                        placeholder="As printed on card" autocomplete="cc-name" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="cardExpiryInput">Expiry <span
                                class="text-orange-700">*</span></label>
                        <input type="text" id="cardExpiryInput"
                            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                            placeholder="MM/YY" maxlength="5" inputmode="numeric" autocomplete="cc-exp" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="cardCvvInput">CVV <span
                                class="text-orange-700">*</span></label>
                        <input type="password" id="cardCvvInput"
                            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                            placeholder="•••" maxlength="4" inputmode="numeric" autocomplete="cc-csc" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5"
                        for="cardNicknameInput">Nickname</label>
                    <input type="text" id="cardNicknameInput"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 transition focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400/20"
                        placeholder="e.g. Personal, Business">
                </div>
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" id="cardSetDefault"
                        class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                    <span class="text-sm text-gray-700">
                        <strong>Set as default payment method</strong><br>
                        <span class="text-gray-500">This card will be pre-selected at checkout.</span>
                    </span>
                </label>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 hover:border-yellow-400 hover:text-orange-700"
                    id="cardModalCancel">Cancel</button>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-transparent bg-orange-700 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-orange-700/25 transition hover:bg-orange-600 hover:-translate-y-px hover:shadow-xl hover:shadow-orange-700/30">
                    <i class="fas fa-lock"></i> Save Card
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============ Confirm modal ============ -->
<div class="fixed inset-0 z-[2100] hidden items-center justify-center bg-black/50 p-4" id="confirmModal" role="dialog"
    aria-modal="true" aria-labelledby="confirmModalTitle">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-orange-100">
                <i class="fas fa-exclamation-triangle text-xl text-orange-600"></i>
            </div>
            <div>
                <h3 id="confirmModalTitle" class="text-lg font-semibold text-gray-900">Confirm action</h3>
                <p id="confirmModalText" class="mt-2 text-sm text-gray-500">
                    Are you sure you want to continue?
                </p>
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-3">
            <button type="button"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                id="confirmCancel">Cancel</button>
            <button type="button"
                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700"
                id="confirmOk">Confirm</button>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- ============ Server-provided page data ============ -->
<script>
    window.PAYMENT_PAGE_DATA = @json($paymentPageData);
</script>

<!-- ============ Scripts ============ -->
<script>
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const ROUTES = {
        add:      @json(route('profile.payments.demo.add')),
        default:  @json(route('profile.payments.demo.default')),
        codToggle:@json(route('profile.payments.demo.cod.toggle')),
        edit:  (id) => @json(url('/profile/payment-methods/demo')) + '/' + encodeURIComponent(id) + '/edit',
        remove:(id) => @json(url('/profile/payment-methods/demo')) + '/' + encodeURIComponent(id) + '/remove',
    };

    /* ---------- Fetch helpers ---------- */
    async function apiFetch(url, options = {}) {
        const res = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                ...(options.headers || {}),
            },
            credentials: 'same-origin',
        });

        let data = {};
        try { data = await res.json(); } catch (e) { /* no body */ }

        if (!res.ok) {
            const msg = data?.message || data?.errors
                ? Object.values(data.errors || {}).flat().join(' ') || data.message
                : `Request failed (${res.status})`;
            throw new Error(msg);
        }
        return data;
    }
    const apiPost = (url, body) => apiFetch(url, { method: 'POST', body: JSON.stringify(body) });
    const apiDelete = (url)     => apiFetch(url, { method: 'DELETE' });

    /* ---------- Toast ---------- */
    function showToast(message, type = 'success') {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { type, message },
        }));
    }

    /* ---------- Confirm modal ---------- */
    const confirmModal  = document.getElementById('confirmModal');
    const confirmTitle  = document.getElementById('confirmModalTitle');
    const confirmText   = document.getElementById('confirmModalText');
    const confirmOk     = document.getElementById('confirmOk');
    const confirmCancel = document.getElementById('confirmCancel');
    let pendingAction   = null;

    function openConfirm(title, text, onConfirm, opts = {}) {
        confirmTitle.textContent = title;
        confirmText.textContent  = text;
        pendingAction = onConfirm;
        confirmOk.textContent = opts.okText || 'Confirm';
        confirmOk.className =
            'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium text-white shadow-sm transition ' +
            (opts.danger !== false ? 'bg-red-600 hover:bg-red-700' : 'bg-orange-700 hover:bg-orange-600');
        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
    }

    function closeConfirm() {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        pendingAction = null;
    }

    confirmCancel.addEventListener('click', closeConfirm);
    confirmModal.addEventListener('click', e => { if (e.target === confirmModal) closeConfirm(); });
    confirmOk.addEventListener('click', () => {
        const action = pendingAction;
        closeConfirm();
        if (typeof action === 'function') action();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !confirmModal.classList.contains('hidden')) closeConfirm();
    });

    /* ============================================================
        SHARED TAILWIND CLASS STRINGS
    ============================================================ */
    const BTN_ACTION = 'inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-500 transition';
    const BTN_SET_DEFAULT = BTN_ACTION + ' disabled:cursor-not-allowed [&:not(.active):hover]:border-yellow-400 [&:not(.active):hover]:text-orange-700 [&.active]:border-green-600 [&.active]:bg-green-50 [&.active]:text-green-600';
    const BTN_EDIT   = BTN_ACTION + ' hover:border-yellow-400 hover:text-orange-700';
    const BTN_REMOVE = BTN_ACTION + ' hover:border-red-600 hover:bg-red-50 hover:text-red-600';

    const ADD_TILE_BASE = 'group flex cursor-pointer flex-col items-center justify-center gap-2.5 rounded-2xl border-2 border-dashed border-gray-200 bg-white text-gray-500 transition hover:border-orange-700 hover:bg-yellow-400/5 hover:text-orange-700';
    const ADD_TILE_ICON = 'flex h-[52px] w-[52px] items-center justify-center rounded-full bg-gray-100 text-xl transition group-hover:bg-yellow-400/15';

    const MOMO_TILE_BASE = 'relative flex flex-col justify-between overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg';
    const MOMO_BADGE     = 'hidden absolute right-3 top-3 z-[1] flex items-center gap-1 rounded-full bg-white/90 px-2 py-0.5 text-[10px] font-bold text-orange-700 shadow-sm';

    const CARD_WRAPPER = 'card-wrapper';
    const CARD_VISUAL_BASE = 'relative flex min-h-[190px] cursor-pointer flex-col justify-between overflow-hidden rounded-2xl px-5 py-5 text-white shadow-xl transition hover:-translate-y-0.5 hover:shadow-2xl before:absolute before:-right-12 before:-top-12 before:h-[200px] before:w-[200px] before:rounded-full before:bg-[radial-gradient(circle,rgba(255,255,255,0.12),transparent_70%)] before:content-[\'\'] before:pointer-events-none after:absolute after:-bottom-20 after:-left-20 after:h-[220px] after:w-[220px] after:rounded-full after:bg-[radial-gradient(circle,rgba(255,255,255,0.06),transparent_70%)] after:content-[\'\'] after:pointer-events-none';
    const CARD_BADGE   = 'hidden absolute right-4 top-4 z-[2] flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-[0.7rem] font-bold text-orange-700 shadow-lg';

    /* ============================================================
        STATE
    ============================================================ */
    let currentDefaultId = null;

    function getAllPaymentItems() {
        return Array.from(document.querySelectorAll('[data-payment-id]'));
    }

    function refreshAllDefaults() {
        const codIsOn = codToggle.checked;

        getAllPaymentItems().forEach(item => {
            const isDefault = item.dataset.paymentId === currentDefaultId;
            const isCod     = item.dataset.paymentId === 'cod';

            const badge = item.querySelector('[data-default-badge]');
            if (badge) {
                badge.classList.toggle('hidden', !isDefault);
                badge.classList.toggle('flex', isDefault);
            }

            const btn = item.querySelector('.set-default-btn');
            if (!btn) return;

            // COD-specific: button is always disabled when COD is off
            if (isCod && !codIsOn) {
                btn.classList.remove('active');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-star"></i> Set Default';
                return;
            }

            if (isDefault) {
                btn.classList.add('active');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Default';
            } else {
                btn.classList.remove('active');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-star"></i> Set Default';
            }
        });
    }

    function updateSummary() {
        const summary = document.getElementById('summaryDefaultLabel');
        const defItem = getAllPaymentItems().find(i => i.dataset.paymentId === currentDefaultId);
        summary.textContent = defItem ? (defItem.dataset.paymentLabel || currentDefaultId) : 'None';
    }

    function setDefaultInternal(id) {
        currentDefaultId = id;
        refreshAllDefaults();
        updateSummary();
    }

    function autoPromoteDefault() {
        const items = getAllPaymentItems();
        if (!items.find(i => i.dataset.paymentId === currentDefaultId)) {
            const momo = document.querySelector('#momoGrid [data-payment-id]');
            const card = document.querySelector('#cardsGrid [data-payment-id]');
            const cod  = document.getElementById('codRow');
            if (momo) currentDefaultId = momo.dataset.paymentId;
            else if (card) currentDefaultId = card.dataset.paymentId;
            else if (cod && document.getElementById('codToggle').checked) currentDefaultId = 'cod';
            else currentDefaultId = null;
        }
        refreshAllDefaults();
        updateSummary();
    }

    function refreshCounts() {
        const momoCount = document.querySelectorAll('#momoGrid [data-payment-id]').length;
        const cardCount = document.querySelectorAll('#cardsGrid [data-payment-id]').length;

        document.getElementById('momoEmpty').classList.toggle('hidden', momoCount > 0);
        document.getElementById('momoEmpty').classList.toggle('flex', momoCount === 0);
        document.getElementById('momoGrid').classList.toggle('hidden', momoCount === 0);

        document.getElementById('cardEmpty').classList.toggle('hidden', cardCount > 0);
        document.getElementById('cardEmpty').classList.toggle('flex', cardCount === 0);
        document.getElementById('cardsGrid').classList.toggle('hidden', cardCount === 0);

        document.getElementById('momoCountLabel').textContent = `${momoCount} account${momoCount === 1 ? '' : 's'} on file`;
        document.getElementById('cardCountLabel').textContent = `${cardCount} card${cardCount === 1 ? '' : 's'} on file`;
        document.getElementById('summaryMomoCount').textContent = momoCount;
        document.getElementById('summaryCardCount').textContent = cardCount;


        //Make COD default if cards left
        if (momoCount === 0 && cardCount === 0) {
            setDefaultInternal('cod')
            document.getElementById('codToggle').checked = true;
            document.getElementById('codRow').classList.remove('opacity-50');
            document.getElementById('codBadge').className = BADGE_ENABLED;
            document.getElementById('codBadge').innerHTML = '<i class="fas fa-circle text-[0.55rem]"></i> Enabled';
            document.getElementById('codDefaultBtn').disabled = false;
        }
    }

    /* ============================================================
        MOBILE MONEY
    ============================================================ */
    let editingMomoId = null;

    function providerMeta(provider) {
        return provider === 'mtn_momo_ug'
            ? { label: 'MTN MoMo', logo: 'MTN logo', prefix: '+256 77', border: 'border-l-4 border-l-[#f8c70a]', logoSrc: "{{ asset('storage/logo/mtn-momo-mobile-money.svg') }}" }
            : { label: 'Airtel Money', logo: 'Airtel logo', prefix: '+256 70', border: 'border-l-4 border-l-[#f00]', logoSrc: "{{ asset('storage/logo/airtel-logo.svg') }}" };
    }

    function createMomoTile(data) {
        const meta = providerMeta(data.provider);
        const tile = document.createElement('div');
        tile.className = `${MOMO_TILE_BASE} ${meta.border}`;
        tile.dataset.paymentId    = data.id;
        tile.dataset.paymentLabel = `${meta.label} •••• ${data.number.slice(-4)}`;
        tile.dataset.type         = 'momo';
        tile.dataset.provider     = data.provider;
        tile.dataset.number       = data.number;
        tile.dataset.name         = data.name;
        tile.dataset.nickname     = data.nickname || '';

        tile.innerHTML = `
            <div data-default-badge class="${MOMO_BADGE}">
                <i class="fas fa-check-circle"></i> Default
            </div>
            <div class="flex items-center gap-3">
                <img class="h-11 w-11" src="${meta.logoSrc}" alt="${meta.logo}">
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">${meta.label}</h4>
                    <p class="mt-0.5 text-xs text-gray-500">${data.nickname || 'Mobile Money'}</p>
                </div>
            </div>
            <div class="my-3 font-mono text-base font-medium text-gray-900">${data.number.slice(0,4)} •••• ${data.number.slice(-4)}</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="set-default-btn ${BTN_SET_DEFAULT}"><i class="fas fa-star"></i> Set Default</button>
                <button type="button" class="edit-btn ${BTN_EDIT}"><i class="fas fa-pen"></i> Edit</button>
                <button type="button" class="remove-btn ${BTN_REMOVE}"><i class="fas fa-trash"></i> Remove</button>
            </div>
        `;
        return tile;
    }

    function toLocalUgPhoneNumber(value) {
        let digits = value.replace(/\D/g, '');
    
        if (digits.startsWith('256')) {
            digits = digits.slice(3);
        } else if (digits.startsWith('0')) {
            digits = digits.slice(1);
        }
    
        return digits.slice(0, 9);
    }

    function openMomoModal(id = null) {
        editingMomoId = id;
        const modal = document.getElementById('momoModal');
        const title = document.getElementById('momoModalTitle');
        const form  = document.getElementById('momoForm');
        form.reset();

        if (id) {
            title.textContent = 'Edit Mobile Money';
            const tile = document.querySelector(`[data-payment-id="${id}"]`);
            if (tile) {
                document.getElementById('momoProvider').value    = tile.dataset.provider;
                document.getElementById('momoNumberInput').value = toLocalUgPhoneNumber(tile.dataset.number);
                document.getElementById('momoNameInput').value   = tile.dataset.name;
                document.getElementById('momoNicknameInput').value = tile.dataset.nickname || '';
            }
        } else {
            title.textContent = 'Add Mobile Money';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => document.getElementById('momoNumberInput').focus(), 100);
    }

    function closeMomoModal() {
        document.getElementById('momoModal').classList.add('hidden');
        document.getElementById('momoModal').classList.remove('flex');
        editingMomoId = null;
    }

    document.getElementById('momoModalClose').addEventListener('click', closeMomoModal);
    document.getElementById('momoModalCancel').addEventListener('click', closeMomoModal);
    document.getElementById('momoModal').addEventListener('click', e => {
        if (e.target === document.getElementById('momoModal')) closeMomoModal();
    });

    document.getElementById('momoNumberInput').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 9);
    });

    document.getElementById('momoForm').addEventListener('submit', async e => {
        e.preventDefault();

        const provider = document.getElementById('momoProvider').value;
        const name     = document.getElementById('momoNameInput').value.trim();
        const nickname = document.getElementById('momoNicknameInput').value.trim();
        const setDef   = document.getElementById('momoSetDefault').checked;

        const localNumber = document.getElementById('momoNumberInput').value.replace(/\D/g, '');
        
        if (localNumber.length !== 9) {showToast('Enter a valid Ugandan mobile money number.', 'error'); return; }
        
        const number = `+256${localNumber}`;

        if (!name) { showToast('Enter the account name.', 'error'); return; }

        const brand = provider === 'mtn_momo_ug' ? 'MTN' : 'Airtel';

        const url = editingMomoId ? ROUTES.edit(editingMomoId) : ROUTES.add;

        const submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        try {
            const data = await apiPost(url, {
                type: 'mobile_money',
                provider,
                number,
                brand,
                name,
                nickname,
                set_default: setDef,
            });

            if (editingMomoId) {
                const old = document.querySelector(`[data-payment-id="${editingMomoId}"]`);
                old.replaceWith(createMomoTile(data.method));
            } else {
                const grid = document.getElementById('momoGrid');
                const addTile = grid.querySelector('.add-momo-tile');
                grid.insertBefore(createMomoTile(data.method), addTile || grid.firstChild);
            }

            if (data.defaultKey !== undefined) {
                currentDefaultId = data.defaultKey;
            }

            closeMomoModal();
            refreshCounts();
            refreshAllDefaults();
            updateSummary();
            showToast(data.message || 'Saved.', 'success');
        } catch (err) {
            showToast(err.message || 'Failed to save.', 'error');
        } finally {
            submitBtn.disabled = false;
        }
    });

    /* ============================================================
        CARDS
    ============================================================ */
    let editingCardId = null;

    function brandMeta(brand) {
        return brand === 'mastercard'
            ? { label: 'Mastercard', gradient: 'bg-[linear-gradient(135deg,#b71c1c_0%,#c62828_50%,#e53935_100%)]', mark: '<div class="flex items-center"><span class="inline-block h-[26px] w-[26px] rounded-full bg-[#eb001b]"></span><span class="inline-block -ml-2.5 h-[26px] w-[26px] rounded-full bg-[#f79e1b] opacity-85"></span></div>' }
            : brand === 'amex'
                ? { label: 'Amex', gradient: 'bg-[linear-gradient(135deg,#004d40_0%,#00695c_50%,#00897b_100%)]', mark: '<div class="text-2xl font-bold italic tracking-wide opacity-95 font-[Montserrat,sans-serif]">AMEX</div>' }
                : { label: 'Visa', gradient: 'bg-[linear-gradient(135deg,#1a237e_0%,#283593_50%,#3949ab_100%)]', mark: '<div class="text-2xl font-bold italic tracking-wide opacity-95 font-[Montserrat,sans-serif]">VISA</div>' };
    }

    function detectBrand(num) {
        const n = num.replace(/\s/g, '');
        if (/^4/.test(n)) return 'visa';
        if (/^5[1-5]/.test(n) || /^2[2-7]/.test(n)) return 'mastercard';
        if (/^3[47]/.test(n)) return 'amex';
        return null;
    }

    function createCardTile(data) {
        const meta = brandMeta(data.brand);
        const wrapper = document.createElement('div');
        wrapper.className = CARD_WRAPPER;
        wrapper.dataset.paymentId    = data.id;
        wrapper.dataset.paymentLabel = `${meta.label} •••• ${data.last4}`;
        wrapper.dataset.type         = 'card';
        wrapper.dataset.brand        = data.brand;
        wrapper.dataset.last4        = data.last4;
        wrapper.dataset.holder       = data.holder;
        wrapper.dataset.expiry       = data.expiry;
        wrapper.dataset.nickname     = data.nickname || '';

        wrapper.innerHTML = `
            <div class="${CARD_VISUAL_BASE} ${meta.gradient}">
                <div data-default-badge class="${CARD_BADGE}">
                    <i class="fas fa-check-circle"></i> Default
                </div>
                <div class="relative z-[1] flex items-start justify-between">
                    <div class="relative h-[30px] w-10 rounded-md bg-gradient-to-br from-yellow-300 to-yellow-600 before:absolute before:left-2 before:right-2 before:top-2.5 before:h-0.5 before:rounded-sm before:bg-black/20 before:content-[''] after:absolute after:left-[18px] after:top-1.5 after:bottom-1.5 after:w-0.5 after:rounded-sm after:bg-black/20 after:content-['']"></div>
                    ${meta.mark}
                </div>
                <div class="relative z-[1] my-4 font-mono text-xl font-medium tracking-[0.12em] [text-shadow:0_1px_2px_rgba(0,0,0,0.3)]">•••• •••• •••• ${data.last4}</div>
                <div class="relative z-[1] flex items-end justify-between gap-4">
                    <div class="max-w-[60%]">
                        <div class="mb-0.5 text-[0.6rem] uppercase tracking-widest opacity-70">Card Holder</div>
                        <div class="truncate text-[0.85rem] font-medium uppercase tracking-wide">${data.holder}</div>
                    </div>
                    <div>
                        <div class="mb-0.5 text-[0.6rem] uppercase tracking-widest opacity-70">Expires</div>
                        <div class="font-mono text-[0.85rem] font-medium uppercase tracking-wide">${data.expiry}</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 flex flex-wrap gap-2">
                <button type="button" class="set-default-btn ${BTN_SET_DEFAULT}"><i class="fas fa-star"></i> Set Default</button>
                <button type="button" class="edit-btn ${BTN_EDIT}"><i class="fas fa-pen"></i> Edit</button>
                <button type="button" class="remove-btn ${BTN_REMOVE}"><i class="fas fa-trash"></i> Remove</button>
            </div>
        `;
        return wrapper;
    }

    function openCardModal(id = null) {
        editingCardId = id;
        const modal = document.getElementById('cardModal');
        const title = document.getElementById('cardModalTitle');
        const form  = document.getElementById('cardForm');
        form.reset();
        document.getElementById('cardBrandHint').textContent = 'Enter your 16-digit card number.';
        document.getElementById('cardBrandHint').style.color = '';

        if (id) {
            title.textContent = 'Edit Card';
            const item = document.querySelector(`[data-payment-id="${id}"]`);
            if (item) {
                document.getElementById('cardHolderInput').value   = item.dataset.holder;
                document.getElementById('cardExpiryInput').value   = item.dataset.expiry;
                document.getElementById('cardNicknameInput').value = item.dataset.nickname || '';
                document.getElementById('cardNumberInput').value   = '•••• •••• •••• ' + item.dataset.last4;
            }
        } else {
            title.textContent = 'Add Card';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => document.getElementById('cardNumberInput').focus(), 100);
    }

    function closeCardModal() {
        document.getElementById('cardModal').classList.add('hidden');
        document.getElementById('cardModal').classList.remove('flex');
        editingCardId = null;
    }

    document.getElementById('cardModalClose').addEventListener('click', closeCardModal);
    document.getElementById('cardModalCancel').addEventListener('click', closeCardModal);
    document.getElementById('cardModal').addEventListener('click', e => {
        if (e.target === document.getElementById('cardModal')) closeCardModal();
    });

    document.getElementById('cardNumberInput').addEventListener('input', function () {
        let v = this.value.replace(/\D/g, '').slice(0, 16);
        this.value = v.replace(/(.{4})/g, '$1 ').trim();
        const brand = detectBrand(this.value);
        const hint  = document.getElementById('cardBrandHint');
        if (brand) {
            hint.textContent = `${brandMeta(brand).label} detected`;
            hint.style.color = '#16a34a';
        } else {
            hint.textContent = 'Enter your 16-digit card number.';
            hint.style.color = '';
        }
    });

    document.getElementById('cardExpiryInput').addEventListener('input', function () {
        let v = this.value.replace(/\D/g, '').slice(0, 4);
        if (v.length >= 2) v = v.slice(0, 2) + '/' + v.slice(2);
        this.value = v;
    });

    document.getElementById('cardCvvInput').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });

    document.getElementById('cardForm').addEventListener('submit', async e => {
        e.preventDefault();

        const rawNum   = document.getElementById('cardNumberInput').value.replace(/\s/g, '');
        const holder   = document.getElementById('cardHolderInput').value.trim();
        const expiry   = document.getElementById('cardExpiryInput').value.trim();
        const cvv      = document.getElementById('cardCvvInput').value.trim();
        const nickname = document.getElementById('cardNicknameInput').value.trim();
        const setDef   = document.getElementById('cardSetDefault').checked;

        let payload;

        if (editingCardId) {
            // Card edit: no full number/CVV — only holder/expiry/nickname
            if (!holder)                     { showToast('Enter the cardholder name.', 'error'); return; }
            if (!/^\d{2}\/\d{2}$/.test(expiry)) { showToast('Enter a valid expiry (MM/YY).', 'error'); return; }
            payload = { name: holder, expiry, nickname, set_default: setDef };
        } else {
            if (rawNum.length < 13)          { showToast('Enter a valid card number.', 'error'); return; }
            if (!holder)                     { showToast('Enter the cardholder name.', 'error'); return; }
            if (!/^\d{2}\/\d{2}$/.test(expiry)) { showToast('Enter a valid expiry (MM/YY).', 'error'); return; }
            if (cvv.length < 3)              { showToast('Enter a valid CVV.', 'error'); return; }

            const brand = detectBrand(rawNum) || 'visa';
            const last4 = rawNum.slice(-4);
            const [mm, yy] = expiry.split('/');

            payload = {
                type: 'credit_card',
                provider: brand,
                brand,
                last4,
                name: holder,
                nickname,
                expiry_month: parseInt(mm, 10),
                expiry_year:  2000 + parseInt(yy, 10),
                set_default: setDef,
            };
        }

        const url = editingCardId ? ROUTES.edit(editingCardId) : ROUTES.add;
        const submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        try {
            const data = await apiPost(url, payload);

            if (editingCardId) {
                const old = document.querySelector(`[data-payment-id="${editingCardId}"]`);
                old.replaceWith(createCardTile(data.method));
            } else {
                const grid    = document.getElementById('cardsGrid');
                const addTile = grid.querySelector('.add-card-tile');
                grid.insertBefore(createCardTile(data.method), addTile || grid.firstChild);
            }

            if (data.defaultKey !== undefined) {
                currentDefaultId = data.defaultKey;
            }

            closeCardModal();
            refreshCounts();
            refreshAllDefaults();
            updateSummary();
            showToast(data.message || 'Saved.', 'success');
        } catch (err) {
            showToast(err.message || 'Failed to save.', 'error');
        } finally {
            submitBtn.disabled = false;
        }
    });

    /* ============================================================
        EVENT DELEGATION
    ============================================================ */
    function handleGridClick(e, addTileClass, openAdd, openEdit) {
        if (e.target.closest('.' + addTileClass)) { openAdd(); return; }

        const btn = e.target.closest('button');
        if (!btn) return;

        const item = btn.closest('[data-payment-id]');
        if (!item) return;

        if (btn.classList.contains('set-default-btn')) {
            if (btn.disabled) return;
            const label = item.dataset.paymentLabel || item.dataset.paymentId;

            openConfirm(
                'Set as default?',
                `${label} will be pre-selected at checkout.`,
                async () => {
                    try {
                        const data = await apiPost(ROUTES.default, {
                            method_type: 'saved_method',
                            payment_method_id: item.dataset.paymentId,
                        });
                        setDefaultInternal(data.defaultKey);
                        showToast(data.message || `${label} is now your default.`, 'success');
                    } catch (err) {
                        showToast(err.message || 'Failed to set default.', 'error');
                    }
                },
                { danger: false, okText: 'Set Default' }
            );

        } else if (btn.classList.contains('edit-btn')) {
            openEdit(item.dataset.paymentId);

        } else if (btn.classList.contains('remove-btn')) {
            const label = item.dataset.paymentLabel || item.dataset.paymentId;

            openConfirm(
                'Remove?',
                `You're about to remove ${label}. This cannot be undone.`,
                async () => {
                    try {
                        const data = await apiDelete(ROUTES.remove(item.dataset.paymentId));

                        item.style.transition = 'opacity 0.25s, transform 0.25s';
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.95)';

                        setTimeout(() => {
                            item.remove();
                            if (data.defaultKey !== undefined) {
                                currentDefaultId = data.defaultKey;
                            } else {
                                autoPromoteDefault();
                            }
                            refreshCounts();
                            refreshAllDefaults();
                            updateSummary();
                            showToast(data.message || `${label} removed.`, 'success');
                        }, 250);
                    } catch (err) {
                        showToast(err.message || 'Failed to remove.', 'error');
                    }
                },
                { okText: 'Remove' }
            );
        }
    }

    document.getElementById('momoGrid').addEventListener('click', e =>
        handleGridClick(e, 'add-momo-tile', () => openMomoModal(), id => openMomoModal(id))
    );
    document.getElementById('cardsGrid').addEventListener('click', e =>
        handleGridClick(e, 'add-card-tile', () => openCardModal(), id => openCardModal(id))
    );

    /* ============================================================
        CASH ON DELIVERY
    ============================================================ */
    const codToggle     = document.getElementById('codToggle');
    const codRow        = document.getElementById('codRow');
    const codBadge      = document.getElementById('codBadge');
    const codDefaultBtn = document.getElementById('codDefaultBtn');

    const BADGE_ENABLED  = 'inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-0.5 text-[0.72rem] font-semibold text-green-600';
    const BADGE_DISABLED = 'inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[0.72rem] font-semibold text-gray-500';

    codToggle.addEventListener('change', async function () {
        const enabled = this.checked;

        try {
            const data = await apiPost(ROUTES.codToggle, { enabled });

            if (enabled) {
                codRow.classList.remove('opacity-50');
                codBadge.className = BADGE_ENABLED;
                codBadge.innerHTML = '<i class="fas fa-circle text-[0.55rem]"></i> Enabled';
                codDefaultBtn.disabled = false;
            } else {
                codRow.classList.add('opacity-50');
                codBadge.className = BADGE_DISABLED;
                codBadge.innerHTML = '<i class="fas fa-circle text-[0.55rem]"></i> Disabled';
                codDefaultBtn.disabled = true;
            }

            if (data.defaultKey !== undefined) {
                currentDefaultId = data.defaultKey;
            }
            refreshAllDefaults();
            updateSummary();
            showToast(data.message || 'Updated.', 'success');
        } catch (err) {
            // Revert the checkbox on failure
            this.checked = !enabled;
            showToast(err.message || 'Failed to update.', 'error');
        }
    });

    codDefaultBtn.addEventListener('click', () => {
        if (!codToggle.checked) return;
        openConfirm(
            'Set as default?',
            'Cash on Delivery will be pre-selected at checkout.',
            async () => {
                try {
                    const data = await apiPost(ROUTES.default, {
                        method_type: 'cash_on_delivery',
                    });
                    setDefaultInternal('cod');
                    showToast(data.message || 'Cash on Delivery is now your default.', 'success');
                } catch (err) {
                    showToast(err.message || 'Failed to set default.', 'error');
                }
            },
            { danger: false, okText: 'Set Default' }
        );
    });

    /* ============================================================
        BILLING ADDRESS  (unchanged — still demo)
    ============================================================ */
    document.querySelectorAll('.billing-row, [data-address]').forEach(row => {
        row.addEventListener('click', e => {
            if (e.target.closest('.edit-billing')) return;
            document.querySelectorAll('[data-address]').forEach(r => r.classList.remove('selected'));
            row.classList.add('selected');
            showToast('Billing address updated.', 'success');
        });
    });

    document.getElementById('addBillingBtn')?.addEventListener('click', () => {
        showToast('Add billing address form (demo).', 'info');
    });

    document.querySelectorAll('.edit-billing').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            showToast('Edit billing address (demo).', 'info');
        });
    });

    /* ============================================================
        WALLET (unchanged — still demo)
    ============================================================ */
    document.getElementById('topUpBtn')?.addEventListener('click', () => {
        showToast('Top-up form (demo).', 'info');
    });

    document.getElementById('useWalletBtn')?.addEventListener('click', () => {
        showToast('Wallet will be applied at checkout.', 'success');
    });

    /* ============================================================
        SEED PAYMENTS (driven by window.PAYMENT_PAGE_DATA)
    ============================================================ */
    function seedPayments() {
        const data = window.PAYMENT_PAGE_DATA || { momo: [], cards: [], defaultKey: null, codEnabled: false };

        const momoGrid  = document.getElementById('momoGrid');
        const cardsGrid = document.getElementById('cardsGrid');
        momoGrid.innerHTML  = '';
        cardsGrid.innerHTML = '';

        /* ---- Mobile money ---- */
        (data.momo || []).forEach(d => momoGrid.appendChild(createMomoTile(d)));

        const momoAdd = document.createElement('button');
        momoAdd.type = 'button';
        momoAdd.className = `add-momo-tile ${ADD_TILE_BASE} min-h-[160px]`;
        momoAdd.innerHTML = `
            <span class="${ADD_TILE_ICON}"><i class="fas fa-plus"></i></span>
            <span class="text-sm font-medium">Add Mobile Money</span>
        `;
        momoGrid.appendChild(momoAdd);

        /* ---- Cards ---- */
        (data.cards || []).forEach(d => cardsGrid.appendChild(createCardTile(d)));

        const cardAdd = document.createElement('button');
        cardAdd.type = 'button';
        cardAdd.className = `add-card-tile ${ADD_TILE_BASE} min-h-[190px]`;
        cardAdd.innerHTML = `
            <span class="${ADD_TILE_ICON}"><i class="fas fa-plus"></i></span>
            <span class="text-sm font-medium">Add Card</span>
        `;
        cardsGrid.appendChild(cardAdd);

        /* ---- Restore default + COD state ---- */
        currentDefaultId = data.defaultKey || null;
        codToggle.checked = !!data.codEnabled;

        refreshCounts();
        refreshAllDefaults();
        updateSummary();
    }

    seedPayments();
</script>
@endsection
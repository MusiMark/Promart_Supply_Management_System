@extends('layouts.nonav')

@section('title', 'Payment Methods')

@section('content')
@php
    $mobilePaymentMethods = $paymentMethods->where('type', 'mobile_money');
    $cardPaymentMethods = $paymentMethods->where('type', 'card');
    $defaultMethod = $paymentPreference?->defaultPaymentMethod;
    $codEnabled = $paymentPreference?->cash_on_delivery_enabled ?? true;
    $codIsDefault = $paymentPreference?->default_method_type === 'cash_on_delivery';

    $defaultMethodLabel = match (true) {
        $codIsDefault => 'Cash on Delivery',
        $defaultMethod !== null => ucwords(str_replace('_', ' ', $defaultMethod->provider))
            . ($defaultMethod->last_four ? ' •••• ' . $defaultMethod->last_four : ''),
        default => 'None',
    };
@endphp

<div class="min-h-screen bg-gray-50">
    <header class="bg-white px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <h1 class="text-3xl font-bold text-gray-900">Payment Methods</h1>
            <p class="mt-1 text-gray-600">View your payment options and checkout history.</p>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 lg:flex-row">
            <aside class="w-full lg:w-1/4">
                @include('components.account-setting-menu')

                <section class="mt-6 overflow-hidden rounded-lg bg-white shadow">
                    <h2 class="border-b border-gray-200 p-4 text-lg font-medium text-gray-900">
                        Payment Summary
                    </h2>
                    <dl class="space-y-3 p-5 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-600">Mobile money</dt>
                            <dd class="font-semibold text-gray-900">{{ $mobilePaymentMethods->count() }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-600">Cards</dt>
                            <dd class="font-semibold text-gray-900">{{ $cardPaymentMethods->count() }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-600">Default method</dt>
                            <dd class="text-right font-semibold text-gray-900">{{ $defaultMethodLabel }}</dd>
                        </div>
                    </dl>
                </section>
            </aside>

            <div class="w-full lg:w-3/4">
                @if(session('status'))
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-inside list-disc">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="mb-6 rounded-xl bg-white p-6 shadow-sm">
                    <h2 class="text-base font-semibold text-gray-900">Wallet</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Wallet payments and rewards are not available yet.
                    </p>
                </section>

                <section class="mb-6 rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="font-semibold text-gray-900">Mobile Money</h2>
                        <span class="text-xs text-gray-500">
                            {{ $mobilePaymentMethods->count() }} saved
                        </span>
                    </div>
                    <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                        @forelse($mobilePaymentMethods as $method)
                            <article class="rounded-xl border border-gray-200 p-5">
                                <h3 class="font-semibold text-gray-900">
                                    {{ ucwords(str_replace('_', ' ', $method->provider)) }}
                                </h3>
                                <p class="mt-2 text-sm text-gray-600">
                                    {{ $method->nickname ?: 'Mobile Money' }}
                                    @if($method->last_four)
                                        · •••• {{ $method->last_four }}
                                    @endif
                                </p>

                                @if($method->status !== 'active')
                                    <p class="mt-3 text-sm text-amber-700">
                                        {{ ucfirst($method->status) }} — unavailable for checkout
                                    </p>
                                @elseif(
                                    $paymentPreference?->default_method_type === 'saved_method'
                                    && $paymentPreference?->default_payment_method_id === $method->id
                                )
                                    <span class="mt-3 inline-block text-sm font-semibold text-green-700">
                                        Default
                                    </span>
                                @else
                                    <form method="POST"
                                          action="{{ route('profile.payments.methods.default', $method->id) }}"
                                          class="mt-3">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50">
                                            Set as default
                                        </button>
                                    </form>
                                @endif
                            </article>
                        @empty
                            <p class="text-sm text-gray-500">No saved mobile-money methods.</p>
                        @endforelse
                    </div>
                </section>

                <section class="mb-6 rounded-xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-6 py-4">
                        <h2 class="font-semibold text-gray-900">Cards</h2>
                        <span class="text-xs text-gray-500">{{ $cardPaymentMethods->count() }} saved</span>
                    </div>
                    <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                        @forelse($cardPaymentMethods as $method)
                            <article class="rounded-xl border border-gray-200 p-5">
                                <h3 class="font-semibold text-gray-900">
                                    {{ $method->brand ?? 'Card' }}
                                </h3>
                                <p class="mt-2 text-sm text-gray-600">
                                    {{ $method->nickname ?: 'Payment card' }}
                                    @if($method->last_four)
                                        · •••• {{ $method->last_four }}
                                    @endif
                                </p>

                                @if($method->status !== 'active')
                                    <p class="mt-3 text-sm text-amber-700">
                                        {{ ucfirst($method->status) }} — unavailable for checkout
                                    </p>
                                @elseif(
                                    $paymentPreference?->default_method_type === 'saved_method'
                                    && $paymentPreference?->default_payment_method_id === $method->id
                                )
                                    <span class="mt-3 inline-block text-sm font-semibold text-green-700">
                                        Default
                                    </span>
                                @else
                                    <form method="POST"
                                          action="{{ route('profile.payments.methods.default', $method->id) }}"
                                          class="mt-3">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50">
                                            Set as default
                                        </button>
                                    </form>
                                @endif
                            </article>
                        @empty
                            <p class="text-sm text-gray-500">No saved cards.</p>
                        @endforelse
                    </div>
                    <p class="mx-6 mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4 text-xs text-blue-800">
                        Card details are not collected on this page. Card payments will be added through a provider’s secure payment flow.
                    </p>
                </section>

                <section class="mb-6 rounded-xl bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="font-semibold text-gray-900">Cash on Delivery</h2>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 p-6">
                        <div>
                            <p class="font-medium text-gray-900">Pay in cash when your order arrives</p>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $codEnabled ? 'Available at checkout.' : 'Disabled for your account.' }}
                            </p>
                        </div>
                        @if($codEnabled && ! $codIsDefault)
                            <form method="POST" action="{{ route('profile.payments.default-cod') }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50">
                                    Set as default
                                </button>
                            </form>
                        @elseif($codIsDefault)
                            <span class="text-sm font-semibold text-green-700">Default</span>
                        @endif
                    </div>
                </section>

                <section class="mb-6 rounded-xl bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="font-semibold text-gray-900">Other payment options</h2>
                    </div>
                    <p class="p-6 text-sm text-gray-600">
                        Bank transfer and other online payment options will appear here when a provider is configured.
                    </p>
                </section>

                <section class="mb-6 rounded-xl bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="font-semibold text-gray-900">Billing Addresses</h2>
                    </div>
                    <div class="space-y-3 p-6">
                        @forelse($addresses as $address)
                            <article class="rounded-lg border border-gray-200 p-4">
                                <h3 class="font-medium text-gray-900">
                                    {{ $address->label }}
                                    @if($address->id === $primaryAddressId)
                                        <span class="ml-2 text-xs font-semibold text-blue-700">Primary</span>
                                    @endif
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    {{ implode(', ', array_filter([
                                        $address->address,
                                        $address->city,
                                        $address->region,
                                        $address->country,
                                        $address->zipcode,
                                    ])) }}
                                </p>
                            </article>
                        @empty
                            <p class="text-sm text-gray-500">No addresses saved.</p>
                        @endforelse
                    </div>
                </section>

                <section class="overflow-hidden rounded-xl bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="font-semibold text-gray-900">Recent Transactions</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                                <tr>
                                    <th class="px-4 py-3">Date</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Method</th>
                                    <th class="px-4 py-3">Amount</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentTransactions as $transaction)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ ($transaction->paid_at ?? $transaction->created_at)?->format('M j, Y') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $transaction->order ? 'Order #' . $transaction->order->id : 'Payment' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $transaction->paymentMethod?->provider
                                                ? ucwords(str_replace('_', ' ', $transaction->paymentMethod->provider))
                                                : ucwords(str_replace('_', ' ', $transaction->method_type)) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            UGX {{ number_format((float) $transaction->amount, 0) }}
                                        </td>
                                        <td class="px-4 py-3">{{ ucfirst($transaction->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                            No transactions yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>
@endsection

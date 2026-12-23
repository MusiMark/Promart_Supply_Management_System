@extends('layouts.customer-nonav')

@section('title', 'Notification Settings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-white px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Notification Settings</h1>
            <p class="mt-1 text-sm text-gray-500 sm:text-base">Choose which notification types you want to receive.</p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 lg:flex-row">
            <aside class="w-full lg:w-1/4">
                @include('components.account-setting-menu')
                <div class="mt-6 rounded-lg bg-white p-5 shadow">
                    <h2 class="font-semibold text-gray-900">Notifications Inbox</h2>
                    <p class="mt-2 text-sm text-gray-600">Review your latest account updates and alerts.</p>
                    <a href="{{ route('notifications') }}"
                        class="mt-3 inline-flex text-sm font-semibold text-orange-600 hover:text-orange-700">Open
                        inbox</a>
                </div>
            </aside>

            <main class="w-full space-y-6 lg:w-3/4">
                @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
                    role="status">
                    {{ session('status') }}
                </div>
                @endif

                <section id="notification-preferences" class="rounded-lg bg-white shadow"
                    aria-labelledby="preferences-heading">
                    <div class="border-b border-gray-200 p-5">
                        <h2 id="preferences-heading" class="text-lg font-semibold text-gray-900">Notification
                            Preferences</h2>
                        <p class="mt-1 text-sm text-gray-500">These choices are saved in this browser; notification
                            delivery is not configured in the application yet.</p>
                    </div>
                    <form id="notificationPreferences" class="divide-y divide-gray-200">
                        <div class="p-5">
                            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Delivery
                                channels</h3>
                            <div class="space-y-4">
                                <label class="flex items-start justify-between gap-4">
                                    <span>
                                        <span class="block text-sm font-medium text-gray-900">Email notifications</span>
                                        <span class="mt-1 block text-sm text-gray-500">Receive updates at {{
                                            auth()->user()->email }}.</span>
                                    </span>
                                    <input type="checkbox" name="email"
                                        class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                        checked>
                                </label>
                                <label class="flex items-start justify-between gap-4">
                                    <span>
                                        <span class="block text-sm font-medium text-gray-900">Push notifications</span>
                                        <span class="mt-1 block text-sm text-gray-500">Allow this browser to show
                                            notifications when supported.</span>
                                    </span>
                                    <input type="checkbox" name="push"
                                        class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                </label>
                                <label class="flex items-start justify-between gap-4">
                                    <span>
                                        <span class="block text-sm font-medium text-gray-900">SMS notifications</span>
                                        <span class="mt-1 block text-sm text-gray-500">Receive important account alerts
                                            by text message.</span>
                                    </span>
                                    <input type="checkbox" name="sms"
                                        class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                </label>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Categories</h3>
                            <div class="space-y-4">
                                <label class="flex items-center justify-between gap-4 text-sm">
                                    <span class="font-medium text-gray-900">Order updates</span>
                                    <input type="checkbox" name="orders"
                                        class="h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                        checked>
                                </label>
                                <label class="flex items-center justify-between gap-4 text-sm">
                                    <span class="font-medium text-gray-900">Promotions and offers</span>
                                    <input type="checkbox" name="promotions"
                                        class="h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                        checked>
                                </label>
                                <label class="flex items-center justify-between gap-4 text-sm">
                                    <span class="font-medium text-gray-900">Security alerts</span>
                                    <input type="checkbox" name="security"
                                        class="h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                        checked>
                                </label>
                                <label class="flex items-center justify-between gap-4 text-sm">
                                    <span class="font-medium text-gray-900">Account activity</span>
                                    <input type="checkbox" name="account"
                                        class="h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                        checked>
                                </label>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-4">
                                <span>
                                    <span class="block text-sm font-medium text-gray-900">Quiet hours</span>
                                    <span class="mt-1 block text-sm text-gray-500">Pause non-critical notifications
                                        during your selected hours.</span>
                                </span>
                                <input type="checkbox" name="quiet_hours"
                                    class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                            </div>
                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <label class="block text-sm font-medium text-gray-700">From
                                    <input type="time" name="quiet_from" value="22:00"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                </label>
                                <label class="block text-sm font-medium text-gray-700">To
                                    <input type="time" name="quiet_to" value="07:00"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                </label>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <p id="notificationSaveStatus" class="text-sm text-gray-500" aria-live="polite"></p>
                            <button type="submit"
                                class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">Save
                                Preferences</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>
</div>

<script>
    (() => {
        const form = document.getElementById('notificationPreferences');
        const status = document.getElementById('notificationSaveStatus');
        const storageKey = 'promart.notification.preferences';

        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
            for (const [name, value] of Object.entries(saved)) {
                const field = form.elements.namedItem(name);
                if (field) {
                    if (field.type === 'checkbox') field.checked = Boolean(value);
                    else field.value = value;
                }
            }
        } catch {
            status.textContent = 'Could not load saved preferences from this browser.';
        }

        form.addEventListener('submit', event => {
            event.preventDefault();
            const values = Object.fromEntries(new FormData(form));
            for (const field of form.querySelectorAll('input[type="checkbox"]')) {
                values[field.name] = field.checked;
            }
            try {
                localStorage.setItem(storageKey, JSON.stringify(values));
                status.textContent = 'Preferences saved in this browser.';
            } catch {
                status.textContent = 'Preferences could not be saved in this browser.';
            }
        });
    })();
</script>
@endsection
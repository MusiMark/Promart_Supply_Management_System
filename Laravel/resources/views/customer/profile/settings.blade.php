@extends('layouts.nonav')

@section('title', 'Account Settings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-white px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <nav class="mb-3 flex items-center text-sm text-gray-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-orange-600">Home</a>
                <span class="mx-2" aria-hidden="true">/</span>
                <a href="{{ route('profile') }}" class="hover:text-orange-600">Profile</a>
                <span class="mx-2" aria-hidden="true">/</span>
                <span class="font-medium text-gray-900">Account Settings</span>
            </nav>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Account Settings</h1>
                    <p class="mt-1 text-sm text-gray-500 sm:text-base">Manage your personal information and account preferences.</p>
                </div>
                <a href="{{ route('profile') }}" class="self-start rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:self-auto">
                    Back to Profile
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 lg:flex-row">
            <aside class="w-full lg:w-1/4">
                @include('components.account-setting-menu')
                <section class="mt-6 rounded-lg bg-white p-5 shadow">
                    <h2 class="font-semibold text-gray-900">Account Summary</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-gray-500">Status</dt>
                            <dd class="font-medium text-green-700">Active</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-gray-500">Member since</dt>
                            <dd class="font-medium text-gray-900">{{ auth()->user()->created_at?->format('M Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </section>
            </aside>

            <main class="w-full space-y-6 lg:w-3/4">
                @if (session('status'))
                    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <section class="rounded-lg bg-white shadow" aria-labelledby="account-heading">
                    <div class="border-b border-gray-200 p-5">
                        <h2 id="account-heading" class="text-lg font-semibold text-gray-900">Account</h2>
                        <p class="mt-1 text-sm text-gray-500">Your account identity and related settings.</p>
                    </div>
                    <div class="divide-y divide-gray-200">
                        <a href="{{ route('profile.edit') }}" class="flex items-center justify-between gap-4 p-5 hover:bg-gray-50">
                            <span>
                                <span class="block font-medium text-gray-900">Personal Information</span>
                                <span class="mt-1 block text-sm text-gray-500">Update your name, email, phone number and profile photo.</span>
                            </span>
                            <span class="text-sm font-semibold text-orange-600">Edit</span>
                        </a>
                        <a href="{{ route('profile.security') }}" class="flex items-center justify-between gap-4 p-5 hover:bg-gray-50">
                            <span>
                                <span class="block font-medium text-gray-900">Security</span>
                                <span class="mt-1 block text-sm text-gray-500">Change your password and review available account protection.</span>
                            </span>
                            <span class="text-sm font-semibold text-orange-600">Manage</span>
                        </a>
                        <a href="{{ route('profile.notifications') }}" class="flex items-center justify-between gap-4 p-5 hover:bg-gray-50">
                            <span>
                                <span class="block font-medium text-gray-900">Notifications</span>
                                <span class="mt-1 block text-sm text-gray-500">Choose which notification types you want to receive.</span>
                            </span>
                            <span class="text-sm font-semibold text-orange-600">Manage</span>
                        </a>
                    </div>
                </section>

                <section class="rounded-lg bg-white shadow" aria-labelledby="preferences-heading">
                    <div class="border-b border-gray-200 p-5">
                        <h2 id="preferences-heading" class="text-lg font-semibold text-gray-900">Preferences</h2>
                        <p class="mt-1 text-sm text-gray-500">These choices are saved in this browser.</p>
                    </div>
                    <form id="accountPreferences" class="space-y-5 p-5">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <label class="block text-sm font-medium text-gray-700">Language
                                <select name="language" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                    <option value="en">English</option>
                                    <option value="fr">Français</option>
                                    <option value="es">Español</option>
                                </select>
                            </label>
                            <label class="block text-sm font-medium text-gray-700">Currency
                                <select name="currency" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                    <option value="UGX">UGX — Ugandan Shilling</option>
                                    <option value="KES">KES — Kenyan Shilling</option>
                                    <option value="USD">USD — US Dollar</option>
                                    <option value="EUR">EUR — Euro</option>
                                </select>
                            </label>
                            <label class="block text-sm font-medium text-gray-700">Time Zone
                                <select name="timezone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                    <option value="Africa/Kampala">Africa/Kampala (EAT)</option>
                                    <option value="Africa/Nairobi">Africa/Nairobi (EAT)</option>
                                    <option value="Europe/London">Europe/London</option>
                                    <option value="America/New_York">America/New_York</option>
                                </select>
                            </label>
                            <label class="block text-sm font-medium text-gray-700">Date Format
                                <select name="date_format" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                    <option value="d/m/Y">DD/MM/YYYY</option>
                                    <option value="m/d/Y">MM/DD/YYYY</option>
                                    <option value="Y-m-d">YYYY-MM-DD</option>
                                </select>
                            </label>
                        </div>
                        <fieldset>
                            <legend class="text-sm font-medium text-gray-700">Appearance</legend>
                            <div class="mt-2 flex flex-wrap gap-3">
                                <label class="inline-flex items-center gap-2 rounded-md border border-gray-300 px-3 py-2 text-sm">
                                    <input type="radio" name="appearance" value="light" class="text-orange-600 focus:ring-orange-500" checked>
                                    Light
                                </label>
                                <label class="inline-flex items-center gap-2 rounded-md border border-gray-300 px-3 py-2 text-sm">
                                    <input type="radio" name="appearance" value="dark" class="text-orange-600 focus:ring-orange-500">
                                    Dark
                                </label>
                                <label class="inline-flex items-center gap-2 rounded-md border border-gray-300 px-3 py-2 text-sm">
                                    <input type="radio" name="appearance" value="system" class="text-orange-600 focus:ring-orange-500">
                                    System
                                </label>
                            </div>
                        </fieldset>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p id="accountPreferencesStatus" class="text-sm text-gray-500" aria-live="polite"></p>
                            <button type="submit" class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">Save Preferences</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>
</div>

<script>
    (() => {
        const form = document.getElementById('accountPreferences');
        const status = document.getElementById('accountPreferencesStatus');
        const storageKey = 'promart.account.preferences';

        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
            for (const [name, value] of Object.entries(saved)) {
                const fields = form.elements.namedItem(name);
                if (!fields) continue;
                if (fields instanceof RadioNodeList) {
                    for (const field of fields) field.checked = field.value === value;
                } else {
                    fields.value = value;
                }
            }
        } catch {
            status.textContent = 'Could not load saved preferences from this browser.';
        }

        form.addEventListener('submit', event => {
            event.preventDefault();
            const values = Object.fromEntries(new FormData(form));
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

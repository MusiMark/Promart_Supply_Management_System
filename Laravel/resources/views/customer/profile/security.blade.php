@extends('layouts.customer-nonav')

@section('title', 'Security')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-white px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Security</h1>
            <p class="mt-1 text-sm text-gray-500 sm:text-base">Update your password and review account protection
                options.</p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 lg:flex-row">
            <aside class="w-full lg:w-1/4">
                @include('components.account-setting-menu')
                <div class="mt-6 rounded-lg bg-white p-5 shadow">
                    <h2 class="font-semibold text-gray-900">Need help?</h2>
                    <p class="mt-2 text-sm text-gray-600">If you think someone else can access your account, change your
                        password and contact support.</p>
                </div>
            </aside>

            <main class="w-full space-y-6 lg:w-3/4">
                @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
                    role="status">
                    {{ session('status') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-semibold">We couldn’t update your password.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <section class="rounded-lg bg-white shadow" aria-labelledby="password-heading">
                    <div class="border-b border-gray-200 p-5">
                        <h2 id="password-heading" class="text-lg font-semibold text-gray-900">Change Password</h2>
                        <p class="mt-1 text-sm text-gray-500">Choose a unique password with at least 8 characters.</p>
                    </div>
                    <form action="{{ route('profile.security.password') }}" method="POST" class="space-y-5 p-5">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700">Current
                                Password</label>
                            <input id="current_password" name="current_password" type="password"
                                autocomplete="current-password" required
                                class="mt-1 block w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('current_password') border-red-500 @enderror">
                            @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">New
                                    Password</label>
                                <input id="password" name="password" type="password" autocomplete="new-password"
                                    required minlength="8"
                                    class="mt-1 block w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('password') border-red-500 @enderror">
                                @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    autocomplete="new-password" required minlength="8"
                                    class="mt-1 block w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">Update
                                Password</button>
                        </div>
                    </form>
                </section>

                <section class="rounded-lg bg-white shadow" aria-labelledby="protection-heading">
                    <div class="border-b border-gray-200 p-5">
                        <h2 id="protection-heading" class="text-lg font-semibold text-gray-900">Additional Protection
                        </h2>
                    </div>
                    <div class="divide-y divide-gray-200">
                        <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 class="font-medium text-gray-900">Two-factor authentication</h3>
                                <p class="mt-1 text-sm text-gray-500">An extra verification step is not currently
                                    configured for this account.</p>
                            </div>
                            <span
                                class="inline-flex shrink-0 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">Not
                                enabled</span>
                        </div>
                        <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 class="font-medium text-gray-900">Device and session management</h3>
                                <p class="mt-1 text-sm text-gray-500">This application does not currently provide a
                                    device list or remote sign-out controls.</p>
                            </div>
                            <span
                                class="inline-flex shrink-0 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">Unavailable</span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-medium text-gray-900">Recovery email</h3>
                            <p class="mt-1 text-sm text-gray-500">Your account email is {{ auth()->user()->email }}.
                                Keep it current so you can recover access to your account.</p>
                            <a href="{{ route('profile.edit') }}"
                                class="mt-3 inline-flex text-sm font-semibold text-orange-600 hover:text-orange-700">Review
                                account information</a>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</div>
@endsection
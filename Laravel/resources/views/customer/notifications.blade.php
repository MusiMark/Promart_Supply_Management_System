@extends('layouts.nonav')

@section('title', 'Notifications')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-white px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <nav class="mb-3 flex items-center text-sm text-gray-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-orange-600">Home</a>
                <span class="mx-2" aria-hidden="true">/</span>
                <span class="font-medium text-gray-900">Notifications</span>
            </nav>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Notifications</h1>
                    <p class="mt-1 text-sm text-gray-500 sm:text-base">Your inbox for order updates, offers, and account activity.</p>
                </div>
                <a href="{{ route('profile.notifications') }}" class="self-start rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:self-auto">
                    <i class="fas fa-sliders mr-2" aria-hidden="true"></i>Notification Settings
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            These sample notifications are for preview only; they are not generated from your actual orders or account activity.
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
            <aside class="space-y-6 lg:col-span-1">
                <section class="rounded-lg bg-white p-5 shadow">
                    <h2 class="font-semibold text-gray-900">At a Glance</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Unread</dt>
                            <dd id="unreadTotal" class="font-semibold text-gray-900">0</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Total</dt>
                            <dd id="allTotal" class="font-semibold text-gray-900">0</dd>
                        </div>
                    </dl>
                </section>
                <section class="rounded-lg bg-white p-5 shadow">
                    <h2 class="font-semibold text-gray-900">Notification Settings</h2>
                    <p class="mt-2 text-sm text-gray-600">Choose which notification types you want to receive.</p>
                    <a href="{{ route('profile.notifications') }}" class="mt-3 inline-flex text-sm font-semibold text-orange-600 hover:text-orange-700">Manage preferences</a>
                </section>
            </aside>

            <main class="min-w-0 lg:col-span-3">
                <section class="overflow-hidden rounded-lg bg-white shadow" aria-labelledby="inbox-heading">
                    <div class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 id="inbox-heading" class="text-lg font-semibold text-gray-900">Inbox</h2>
                            <p class="mt-1 text-sm text-gray-500">Showing <span id="visibleTotal">0</span> notifications</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button id="markAllRead" type="button" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-check-double mr-1" aria-hidden="true"></i>Mark all read
                            </button>
                            <button id="clearAll" type="button" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">
                                <i class="fas fa-trash mr-1" aria-hidden="true"></i>Clear all
                            </button>
                        </div>
                    </div>

                    <div id="filterTabs" class="flex gap-2 overflow-x-auto border-b border-gray-200 px-5 py-3">
                        <button type="button" data-filter="all" aria-pressed="true" class="shrink-0 rounded-full bg-orange-100 px-3 py-1.5 text-sm font-medium text-orange-800">All <span data-count="all">0</span></button>
                        <button type="button" data-filter="unread" aria-pressed="false" class="shrink-0 rounded-full px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-100">Unread <span data-count="unread">0</span></button>
                        <button type="button" data-filter="order" aria-pressed="false" class="shrink-0 rounded-full px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-100">Orders <span data-count="order">0</span></button>
                        <button type="button" data-filter="promotion" aria-pressed="false" class="shrink-0 rounded-full px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-100">Offers <span data-count="promotion">0</span></button>
                        <button type="button" data-filter="security" aria-pressed="false" class="shrink-0 rounded-full px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-100">Security <span data-count="security">0</span></button>
                        <button type="button" data-filter="account" aria-pressed="false" class="shrink-0 rounded-full px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-100">Account <span data-count="account">0</span></button>
                    </div>

                    <div id="notificationList" class="divide-y divide-gray-200">
                        @foreach ($notifications as $notification)
                            @php
                                $typeStyle = match ($notification['type']) {
                                    'order' => ['icon' => 'fa-box', 'label' => 'Order update', 'color' => 'bg-blue-100 text-blue-700'],
                                    'security' => ['icon' => 'fa-shield-alt', 'label' => 'Security alert', 'color' => 'bg-red-100 text-red-700'],
                                    'promotion' => ['icon' => 'fa-tag', 'label' => 'Promotion', 'color' => 'bg-pink-100 text-pink-700'],
                                    default => ['icon' => 'fa-user', 'label' => 'Account', 'color' => 'bg-purple-100 text-purple-700'],
                                };
                            @endphp
                            <article
                                data-notification-id="{{ $notification['id'] }}"
                                data-type="{{ $notification['type'] }}"
                                data-unread="{{ $notification['unread'] ? 'true' : 'false' }}"
                                class="notification-item flex gap-4 p-5 {{ $notification['unread'] ? 'bg-orange-50/50' : '' }}"
                            >
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $typeStyle['color'] }}" aria-hidden="true">
                                    <i class="fas {{ $typeStyle['icon'] }}"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                                        <h3 class="font-semibold text-gray-900">{{ $notification['title'] }}</h3>
                                        <time class="shrink-0 text-xs text-gray-500">{{ $notification['time'] }}</time>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600">{{ $notification['message'] }}</p>
                                    <div class="mt-3 flex flex-wrap items-center gap-3">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $typeStyle['color'] }}">{{ $typeStyle['label'] }}</span>
                                        <a href="{{ $notification['link'] }}" class="text-sm font-medium text-orange-700 hover:text-orange-800">{{ $notification['link_text'] }} <span aria-hidden="true">→</span></a>
                                        <span data-unread-label class="{{ $notification['unread'] ? '' : 'hidden' }} text-xs font-semibold text-orange-700">Unread</span>
                                    </div>
                                </div>
                                <div class="flex shrink-0 flex-col gap-2">
                                    <button type="button" data-action="read" class="rounded p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900" aria-label="Mark as read" title="Mark as read">
                                        <i class="fas fa-check" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" data-action="delete" class="rounded p-2 text-gray-500 hover:bg-red-50 hover:text-red-700" aria-label="Delete notification" title="Delete notification">
                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div id="emptyState" class="hidden px-5 py-12 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500" aria-hidden="true">
                            <i class="fas fa-inbox text-xl"></i>
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-900">You’re all caught up</h3>
                        <p id="emptyMessage" class="mt-1 text-sm text-gray-500">No notifications to show in this category.</p>
                    </div>
                    <p id="inboxStatus" class="px-5 pb-4 text-sm text-gray-500" aria-live="polite"></p>
                </section>
            </main>
        </div>
    </div>
</div>

<script>
    (() => {
        const list = document.getElementById('notificationList');
        const emptyState = document.getElementById('emptyState');
        const emptyMessage = document.getElementById('emptyMessage');
        const status = document.getElementById('inboxStatus');
        const userId = @json(auth()->id());
        const storageKey = `promart.notifications.inbox.${userId}`;
        const emptyMessages = {
            all: 'No notifications to show.',
            unread: 'You have no unread notifications.',
            order: 'No order updates to show.',
            promotion: 'No offers to show.',
            security: 'No security alerts to show.',
            account: 'No account activity to show.'
        };
        let currentFilter = 'all';
        let state = { read: [], removed: [] };

        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
            state = {
                read: Array.isArray(saved.read) ? saved.read : [],
                removed: Array.isArray(saved.removed) ? saved.removed : []
            };
        } catch {
            status.textContent = 'Could not load inbox changes saved in this browser.';
        }

        function saveState() {
            try {
                localStorage.setItem(storageKey, JSON.stringify(state));
                status.textContent = '';
            } catch {
                status.textContent = 'Inbox changes could not be saved in this browser.';
            }
        }

        function items() {
            return Array.from(list.querySelectorAll('.notification-item'));
        }

        function matches(item, filter) {
            if (filter === 'all') return true;
            if (filter === 'unread') return item.dataset.unread === 'true';
            return item.dataset.type === filter;
        }

        function refresh() {
            const allItems = items();
            const unread = allItems.filter(item => item.dataset.unread === 'true').length;
            const counts = { all: allItems.length, unread };
            for (const type of ['order', 'promotion', 'security', 'account']) {
                counts[type] = allItems.filter(item => item.dataset.type === type).length;
            }

            for (const element of document.querySelectorAll('[data-count]')) {
                element.textContent = counts[element.dataset.count] ?? 0;
            }
            document.getElementById('unreadTotal').textContent = unread;
            document.getElementById('allTotal').textContent = allItems.length;

            let visible = 0;
            for (const item of allItems) {
                const show = matches(item, currentFilter);
                item.classList.toggle('hidden', !show);
                if (show) visible++;
            }
            document.getElementById('visibleTotal').textContent = visible;
            emptyState.classList.toggle('hidden', visible !== 0);
            emptyMessage.textContent = emptyMessages[currentFilter];
        }

        function markRead(item) {
            item.dataset.unread = 'false';
            item.classList.remove('bg-orange-50/50');
            item.querySelector('[data-unread-label]').classList.add('hidden');
            state.read = [...new Set([...state.read, item.dataset.notificationId])];
        }

        for (const item of items()) {
            const id = item.dataset.notificationId;
            if (state.removed.includes(id)) {
                item.remove();
            } else if (state.read.includes(id)) {
                markRead(item);
            }
        }

        document.getElementById('filterTabs').addEventListener('click', event => {
            const button = event.target.closest('[data-filter]');
            if (!button) return;
            currentFilter = button.dataset.filter;
            for (const tab of document.querySelectorAll('[data-filter]')) {
                const active = tab === button;
                tab.setAttribute('aria-pressed', String(active));
                tab.className = active
                    ? 'shrink-0 rounded-full bg-orange-100 px-3 py-1.5 text-sm font-medium text-orange-800'
                    : 'shrink-0 rounded-full px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-100';
            }
            refresh();
        });

        list.addEventListener('click', event => {
            const button = event.target.closest('[data-action]');
            if (!button) return;
            const item = button.closest('.notification-item');
            if (button.dataset.action === 'read') {
                markRead(item);
                saveState();
                refresh();
            } else if (button.dataset.action === 'delete') {
                state.removed = [...new Set([...state.removed, item.dataset.notificationId])];
                item.remove();
                saveState();
                refresh();
            }
        });

        document.getElementById('markAllRead').addEventListener('click', () => {
            for (const item of items()) markRead(item);
            saveState();
            refresh();
        });

        document.getElementById('clearAll').addEventListener('click', () => {
            const allItems = items();
            if (allItems.length === 0 || !window.confirm(`Clear all ${allItems.length} sample notifications?`)) return;
            state.removed = [...new Set([...state.removed, ...allItems.map(item => item.dataset.notificationId)])];
            list.replaceChildren();
            saveState();
            refresh();
        });

        refresh();
    })();
</script>
@endsection

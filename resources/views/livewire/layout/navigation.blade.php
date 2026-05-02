<?php

use App\Livewire\Actions\Logout;

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: true);
};

?>

<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center text-white">
                    <a href="{{ route('dashboard') }}" wire:navigate>
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Menu -->
                <div class="hidden space-x-6 sm:ms-10 sm:flex items-center">

                    <x-nav-link :href="route('my.dashboard')" :active="request()->routeIs('my.dashboard')" wire:navigate>
                        My Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('create-ticket')" :active="request()->routeIs('create-ticket')">
                        Create Ticket
                    </x-nav-link>

                    @if (auth()->user()->role === 'it')
                        <x-nav-link :href="route('tickets.dashboard')" :active="request()->routeIs('tickets.dashboard')">
                            IT Tickets
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="hidden sm:flex sm:items-center gap-4">

                <!-- 🔔 Notifications -->
                @if (auth()->user()->role === 'it')
                    <div class="relative" x-data="{ open: false }">

                        <!-- Bell -->
                        <button @click="open = !open" class="relative text-lg focus:outline-none">
                            🔔

                            @if (auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-2">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <!-- Dropdown -->
                        <div
                            x-show="open"
                            @click.away="open = false"
                            x-transition
                            class="absolute right-0 mt-3 w-80 bg-white rounded-lg shadow-lg border z-50"
                            style="display: none;"
                        >

                            <div class="p-4 border-b font-bold">
                                Notifications
                            </div>

                            <div class="max-h-80 overflow-y-auto">
                                @forelse (auth()->user()->notifications->take(5) as $notification)
                                    <a
                                        href="{{ route('notifications.read', $notification->id) }}"
                                        class="block p-4 border-b hover:bg-gray-50 {{ $notification->read_at ? '' : 'bg-blue-50' }}"
                                    >
                                        <p class="text-sm font-semibold">
                                            {{ $notification->data['message'] ?? 'New notification' }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </a>
                                @empty
                                    <div class="p-4 text-gray-500 text-sm">
                                        No notifications
                                    </div>
                                @endforelse
                            </div>

                            <div class="p-3 text-center border-t">
                                <a href="{{ route('notifications.index') }}" class="text-blue-600 text-sm hover:underline">
                                    View All
                                </a>
                            </div>

                        </div>
                    </div>
                @endif

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">

                            <div>{{ auth()->user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            Profile
                        </x-dropdown-link>

                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                Log Out
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>

            </div>

            <!-- Mobile Menu -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="p-2 rounded-md text-gray-400 hover:bg-gray-100 focus:outline-none">
                    ☰
                </button>
            </div>

        </div>
    </div>
</nav>
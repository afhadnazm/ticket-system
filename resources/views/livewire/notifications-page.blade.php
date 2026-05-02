<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    public function markAsRead(string $id): void
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function markAllAsRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function with(): array
    {
        return [
            'notifications' => auth()->user()->notifications()->latest()->get(),
        ];
    }
}; ?>

<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Notifications 🔔</h1>

        <button
            wire:click="markAllAsRead"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded"
        >
            Mark All Read
        </button>
    </div>

    <div class="space-y-4">
        @forelse ($notifications as $notification)
            <div class="bg-white p-5 rounded-lg shadow border {{ $notification->read_at ? '' : 'border-blue-500' }}">
                <p class="font-semibold">
                    {{ $notification->data['message'] ?? 'New notification' }}
                </p>

                <p class="text-sm text-gray-500 mt-1">
                    Created by: {{ $notification->data['created_by'] ?? 'Unknown' }}
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    {{ $notification->created_at->diffForHumans() }}
                </p>

                <div class="mt-3 flex gap-3">
                    @if (!empty($notification->data['ticket_id']))
                        <a
                            href="{{ route('tickets.show', $notification->data['ticket_id']) }}"
                            class="text-blue-600 font-semibold hover:underline"
                        >
                            View Ticket
                        </a>
                    @endif

                    @if (!$notification->read_at)
                        <button
                            wire:click="markAsRead('{{ $notification->id }}')"
                            class="text-green-600 font-semibold"
                        >
                            Mark as read
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-lg shadow text-gray-500">
                No notifications yet.
            </div>
        @endforelse
    </div>
</div>
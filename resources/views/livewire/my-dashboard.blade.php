<?php

use App\Models\Ticket;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public string $filter = 'all';

    public function with(): array
    {
        $userId = auth()->id();

        return [
            'totalTickets' => Ticket::where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('taken_by', $userId);
            })->count(),

            'openTickets' => Ticket::where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('taken_by', $userId);
            })
                ->where('status', 'open')
                ->count(),

            'progressTickets' => Ticket::where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('taken_by', $userId);
            })
                ->where('status', 'in_progress')
                ->count(),

            'doneTickets' => Ticket::where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('taken_by', $userId);
            })
                ->where('status', 'done')
                ->count(),

            'tickets' => Ticket::with(['takenBy'])
                ->where(function ($q) use ($userId) {
                    $q->where('user_id', $userId)->orWhere('taken_by', $userId);
                })
                ->when($this->filter === 'open', fn($q) => $q->where('status', 'open'))
                ->when($this->filter === 'in_progress', fn($q) => $q->where('status', 'in_progress'))
                ->when($this->filter === 'done', fn($q) => $q->where('status', 'done'))
                ->latest()
                ->get(),
        ];
    }
}; ?>

<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">My Dashboard</h1>
    <a href="{{ route('create-ticket') }}"
        class="inline-block mb-6 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold shadow">
        + Create New Ticket
    </a>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500">My Tickets</p>
            <h2 class="text-2xl font-bold">{{ $totalTickets }}</h2>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500">Open</p>
            <h2 class="text-2xl font-bold">{{ $openTickets }}</h2>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500">In Progress</p>
            <h2 class="text-2xl font-bold">{{ $progressTickets }}</h2>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500">Done</p>
            <h2 class="text-2xl font-bold">{{ $doneTickets }}</h2>
        </div>
    </div>

    <div class="mb-6 flex flex-wrap gap-2">
        <button wire:click="$set('filter', 'all')" class="px-4 py-2 bg-gray-300 rounded-lg">
            All
        </button>

        <button wire:click="$set('filter', 'open')" class="px-4 py-2 bg-blue-300 rounded-lg">
            Open
        </button>

        <button wire:click="$set('filter', 'in_progress')" class="px-4 py-2 bg-yellow-300 rounded-lg">
            In Progress
        </button>

        <button wire:click="$set('filter', 'done')" class="px-4 py-2 bg-green-300 rounded-lg">
            Done
        </button>
    </div>

    <div class="space-y-4">
        @forelse ($tickets as $ticket)
            @php
                $statusColors = [
                    'open' => 'bg-gray-200 text-gray-800',
                    'in_progress' => 'bg-yellow-200 text-yellow-800',
                    'done' => 'bg-green-200 text-green-800',
                ];
            @endphp

            <div class="bg-white p-5 rounded-lg shadow border">
                <div class="flex justify-between items-center gap-4">
                    <div>
                        <h2 class="text-lg font-bold">{{ $ticket->title }}</h2>

                        <p class="text-gray-600 mt-1">
                            {{ $ticket->description }}
                        </p>

                        <div class="mt-3 space-y-1 text-sm">
                            <p>
                                Taken by:
                                <strong>{{ $ticket->takenBy?->name ?? 'Nobody yet' }}</strong>
                            </p>

                            <p>
                                Status:
                                <span class="px-2 py-1 rounded text-sm {{ $statusColors[$ticket->status] }}">
                                    {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                                </span>
                            </p>

                            <p>
                                Created:
                                <strong>{{ $ticket->created_at->diffForHumans() }}</strong>
                            </p>
                        </div>

                        <a href="{{ route('tickets.show', $ticket) }}"
                            class="inline-block mt-3 text-blue-600 font-semibold hover:underline">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-lg shadow text-gray-500">
                You have not created any tickets yet.
            </div>
        @endforelse
    </div>
</div>

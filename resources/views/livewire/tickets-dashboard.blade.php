<?php

use App\Models\Ticket;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public string $filter = 'all';
    public string $search = '';

    public function takeTicket(int $ticketId): void
    {
        if (auth()->user()->role !== 'it') {
            return;
        }

        $ticket = Ticket::findOrFail($ticketId);

        if ($ticket->taken_by === null) {
            $ticket->update([
                'taken_by' => auth()->id(),
                'status' => 'open',
            ]);
        }
    }

    public function startProgress(int $ticketId): void
    {
        $ticket = Ticket::findOrFail($ticketId);

        if ($ticket->taken_by === auth()->id()) {
            $ticket->update([
                'status' => 'in_progress',
            ]);
        }
    }

    public function markDone(int $ticketId): void
    {
        $ticket = Ticket::findOrFail($ticketId);

        if ($ticket->taken_by === auth()->id()) {
            $ticket->update([
                'status' => 'done',
            ]);
        }
    }

    public function with(): array
    {
        return [
            'totalTickets' => Ticket::count(),
            'openTickets' => Ticket::where('status', 'open')->count(),
            'progressTickets' => Ticket::where('status', 'in_progress')->count(),
            'doneTickets' => Ticket::where('status', 'done')->count(),
            'tickets' => Ticket::with(['user', 'takenBy'])
                ->when($this->filter === 'open', fn($q) => $q->where('status', 'open'))
                ->when($this->filter === 'my', fn($q) => $q->where('taken_by', auth()->id()))
                ->when($this->filter === 'done', fn($q) => $q->where('status', 'done'))
                ->when($this->search, function ($q) {
                    $q->where(function ($query) {
                        $query->where('title', 'like', '%' . $this->search . '%')->orWhere('description', 'like', '%' . $this->search . '%');
                    });
                })
                ->latest()
                ->get(),
        ];
    }
}; ?>

<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Tickets Dashboard 🎫</h1>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500">Total Tickets</p>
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

    <input type="text" wire:model.live="search" placeholder="Search tickets..."
        class="w-full mb-4 border rounded-lg p-3" />

    <div class="mb-6 flex flex-wrap gap-2">
        <button wire:click="$set('filter', 'all')" class="px-4 py-2 bg-gray-300 rounded-lg">
            All
        </button>

        <button wire:click="$set('filter', 'open')" class="px-4 py-2 bg-blue-300 rounded-lg">
            Open
        </button>

        <button wire:click="$set('filter', 'my')" class="px-4 py-2 bg-yellow-300 rounded-lg">
            My Tickets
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

            <div class="border rounded-lg p-5 bg-white shadow-md hover:shadow-lg transition">
                <div class="flex justify-between items-center gap-4">
                    <div>
                        <h2 class="font-bold text-lg">{{ $ticket->title }}</h2>

                        <p class="text-gray-600 mt-1">
                            {{ $ticket->description }}
                        </p>

                        <div class="mt-3 space-y-1 text-sm">
                            <p>
                                Created by:
                                <strong>{{ $ticket->user->name }}</strong>
                            </p>

                            <p>
                                Taken by:
                                <strong>{{ $ticket->takenBy?->name ?? 'Nobody' }}</strong>
                            </p>

                            <p>
                                Status:
                                <span class="px-2 py-1 rounded text-sm {{ $statusColors[$ticket->status] }}">
                                    {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                                </span>
                            </p>
                        </div>

                        <a href="{{ route('tickets.show', $ticket) }}"
                            class="inline-block mt-3 text-blue-600 font-semibold hover:underline">
                            View Details
                        </a>
                    </div>

                    <div class="flex flex-col gap-2 items-end">
                        @if ($ticket->taken_by === null && auth()->user()->role === 'it')
                            <button wire:click="takeTicket({{ $ticket->id }})"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold shadow-md transition">
                                Take Ticket
                            </button>
                        @endif

                        @if ($ticket->taken_by === auth()->id() && $ticket->status === 'open')
                            <button wire:click="startProgress({{ $ticket->id }})"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-lg text-sm font-semibold shadow-md transition">
                                Start Progress
                            </button>
                        @endif

                        @if ($ticket->taken_by === auth()->id() && $ticket->status === 'in_progress')
                            <button wire:click="markDone({{ $ticket->id }})"
                                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg text-sm font-semibold shadow-md transition">
                                Mark Done
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-lg shadow text-gray-500">
                No tickets found.
            </div>
        @endforelse
    </div>
</div>

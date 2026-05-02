<?php

use App\Models\Ticket;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public Ticket $ticket;

    public string $comment = '';

    public function mount(Ticket $ticket): void
    {
        $this->ticket = $ticket->load(['user', 'takenBy', 'comments.user', 'attachments']);
    }

    public function addComment(): void
    {
        $this->validate([
            'comment' => ['required', 'string'],
        ]);

        $this->ticket->comments()->create([
            'user_id' => auth()->id(),
            'body' => $this->comment,
        ]);

        $this->comment = '';

        $this->ticket->load(['user', 'takenBy', 'comments.user', 'attachments']);
    }
}; ?>

<div class="max-w-4xl mx-auto p-6">
    <a href="{{ route('tickets.dashboard') }}" class="text-blue-600 hover:underline">
        ← Back to Tickets
    </a>

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-2">{{ $ticket->title }}</h1>

        <p class="text-gray-700 mb-4">{{ $ticket->description }}</p>

        @php
            $statusColors = [
                'open' => 'bg-gray-200 text-gray-800',
                'in_progress' => 'bg-yellow-200 text-yellow-800',
                'done' => 'bg-green-200 text-green-800',
            ];
        @endphp

        <div class="space-y-2 text-sm">
            <p><strong>Created by:</strong> {{ $ticket->user->name }}</p>
            <p><strong>Taken by:</strong> {{ $ticket->takenBy?->name ?? 'Nobody' }}</p>

            <p>
                <strong>Status:</strong>
                <span class="px-2 py-1 rounded text-sm {{ $statusColors[$ticket->status] }}">
                    {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                </span>
            </p>

            <p><strong>Created at:</strong> {{ $ticket->created_at->format('Y-m-d H:i') }}</p>
        </div>
    </div>

    @if ($ticket->attachments->count())
        <div class="mt-6 bg-white p-6 rounded-lg shadow" x-data="{ open: false, image: '' }">
            <h2 class="text-xl font-bold mb-4">Attachments 📎</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($ticket->attachments as $attachment)
                    <div class="border rounded-lg p-2 bg-gray-50">
                        @if (str_starts_with($attachment->type, 'image'))
                            <img src="{{ asset('storage/' . $attachment->path) }}"
                                class="w-full h-32 object-cover rounded cursor-pointer hover:scale-105 transition"
                                @click="image = '{{ asset('storage/' . $attachment->path) }}'; open = true">
                        @else
                            <a href="{{ asset('storage/' . $attachment->path) }}" target="_blank"
                                class="text-blue-600 hover:underline text-sm">
                                📄 Download File
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- ONE image viewer modal only -->
            <div x-show="open" x-transition
                class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 p-4"
                @click.self="open = false" style="display: none;">
                <button type="button" class="absolute top-5 right-5 bg-red-600 text-white px-4 py-2 rounded-lg"
                    @click="open = false">
                    ✕
                </button>

                <img :src="image" class="max-w-full max-h-[90vh] rounded shadow-lg">
            </div>
        </div>
    @endif

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Comments 💬</h2>

        <div class="space-y-3 mb-4">
            @forelse ($ticket->comments as $ticketComment)
                <div
                    class="p-3 rounded {{ $ticketComment->user_id === auth()->id() ? 'bg-blue-100' : 'bg-gray-100' }}">
                    <div class="flex justify-between">
                        <strong>{{ $ticketComment->user->name }}</strong>
                        <span class="text-xs text-gray-500">
                            {{ $ticketComment->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <p class="mt-1">{{ $ticketComment->body }}</p>
                </div>
            @empty
                <p class="text-gray-500">No comments yet — start the conversation 👇</p>
            @endforelse
        </div>

        <form wire:submit="addComment" class="space-y-3">
            <textarea wire:model="comment" class="w-full border p-2 rounded" rows="3" placeholder="Write a comment..."></textarea>

            @error('comment')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                Send Comment
            </button>
        </form>
    </div>
</div>

<?php

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\NewTicketCreated;
use Illuminate\Support\Facades\Notification;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component
{
    use WithFileUploads;

    public string $title = '';
    public string $description = '';
    public array $attachments = [];

    public function createTicket(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:4096'],
        ]);

        // Create ticket
        $ticket = Ticket::create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'description' => $this->description,
            'status' => 'open',
        ]);

        // Save attachments
        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('ticket-attachments', 'public');

            $ticket->attachments()->create([
                'path' => $path,
                'type' => $attachment->getMimeType(),
            ]);
        }

        // 🔔 Send notification to IT users
        $itUsers = User::where('role', 'it')->get();
        Notification::send($itUsers, new NewTicketCreated($ticket));

        // Reset form
        $this->reset('title', 'description', 'attachments');

        session()->flash('success', 'Ticket created successfully!');
    }

    public function removeAttachment($index): void
    {
        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
    }
}; ?>

<div class="max-w-2xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Create Ticket 🎫</h1>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form
        wire:submit="createTicket"
        class="space-y-4"
        x-data="{ files: [] }"
        x-on:paste.window="
            let pastedFiles = [...$event.clipboardData.files];
            pastedFiles.forEach(file => files.push(file));
            $wire.uploadMultiple('attachments', files);
        "
    >
        <div>
            <label class="block font-medium mb-1">Title</label>
            <input
                type="text"
                wire:model="title"
                class="w-full border rounded p-2"
                placeholder="Example: Internet not working"
            >
            @error('title')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Description</label>
            <textarea
                wire:model="description"
                class="w-full border rounded p-2"
                rows="5"
                placeholder="Explain the problem..."
            ></textarea>
            @error('description')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Attachments</label>

            <div class="border-2 border-dashed rounded-lg p-4 bg-gray-50">
                <p class="text-sm text-gray-600 mb-2">
                    Upload files or copy an image and press CTRL + V here.
                </p>

                <input
                    type="file"
                    wire:model="attachments"
                    multiple
                    class="w-full border rounded p-2 bg-white"
                >

                @error('attachments.*')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if (count($attachments) > 0)
                <div class="mt-3 grid grid-cols-3 gap-3">
                    @foreach ($attachments as $index => $file)
                        <div class="relative border rounded-lg p-2 bg-white shadow-sm">

                            <!-- Remove button -->
                            <button
                                type="button"
                                wire:click="removeAttachment({{ $index }})"
                                class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded-full hover:bg-red-600"
                            >
                                ✕
                            </button>

                            @if (str_starts_with($file->getMimeType(), 'image'))
                                <img
                                    src="{{ $file->temporaryUrl() }}"
                                    class="w-full h-24 object-cover rounded"
                                >
                            @else
                                <div class="text-xs text-gray-600">
                                    📄 File
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition"
        >
            Create Ticket
        </button>
    </form>
</div>
<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('my.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Volt::route('/create-ticket', 'create-ticket')
    ->middleware(['auth'])
    ->name('create-ticket');

Volt::route('/tickets', 'tickets-dashboard')
    ->middleware(['auth'])
    ->name('tickets.dashboard');
Volt::route('/tickets/{ticket}', 'ticket-details')
    ->middleware(['auth'])
    ->name('tickets.show');
Volt::route('/my-dashboard', 'my-dashboard')
    ->middleware(['auth'])
    ->name('my.dashboard');
Volt::route('/create-ticket', 'create-ticket')
    ->middleware(['auth'])
    ->name('create-ticket');
Volt::route('/notifications', 'notifications-page')
    ->middleware(['auth'])
    ->name('notifications.index');


Route::get('/notifications/read/{id}', function ($id) {
    $notification = auth()->user()
        ->notifications()
        ->where('id', $id)
        ->first();

    if ($notification) {
        $notification->markAsRead();

        return redirect()->route('tickets.show', $notification->data['ticket_id']);
    }

    return redirect()->back();
})->middleware('auth')->name('notifications.read');

require __DIR__ . '/auth.php';

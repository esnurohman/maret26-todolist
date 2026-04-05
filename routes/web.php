<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});
Route::middleware(['auth'])->group(function () {
    // baris kode lainnya

    // tambahkan route
    Route::get('todos', \App\Livewire\Todos\Index::class)->name('todos.index');
    Route::get('todos/create', \App\Livewire\Todos\Create::class)->name('todos.create');
    Route::get('todos/edit/{todo}', \App\Livewire\Todos\Edit::class)->name('todos.edit');
    Route::get('todos/{todo}', \App\Livewire\Todos\Show::class)->name('todos.show');
});

require __DIR__.'/settings.php';
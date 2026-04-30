<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::view('/chat', 'chat')->name('chat');
    Route::view('/collections', 'collections.index')->name('collections.index');
    Route::view('/collections/create', 'collections.create')->name('collections.create');
});

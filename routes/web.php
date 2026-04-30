<?php

use App\Http\Controllers\Admin\LoanManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\CollectionsController;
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

    Route::resource('books', CollectionsController::class)->parameters([
        'books' => 'book',
    ]);

    Route::redirect('/collections', '/books');
    Route::redirect('/collections/create', '/books/create');
    Route::redirect('/collections/{book}/edit', '/books/{book}/edit');
    Route::redirect('/collections/{book}', '/books/{book}');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('loans', LoanManagementController::class);
        Route::resource('users', UserManagementController::class);
    });
});

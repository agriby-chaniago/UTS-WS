<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LibraryChatController;
use App\Http\Controllers\Api\LoanController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\GroqController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'throttle:30,1'])->group(function (): void {
    Route::post('/groq/chat', GroqController::class)->name('api.groq.chat');
});

Route::apiResource('books', BookController::class)->names('api.books');
Route::apiResource('loans', LoanController::class)->names('api.loans');
Route::apiResource('users', UserController::class)->names('api.users');
Route::post('/library/chat', LibraryChatController::class)->name('api.library.chat');

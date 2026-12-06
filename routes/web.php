<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConversationController;

Route::get('/', function () {
    return view('welcome');
});


// Guest-only routes
Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated-only routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ConversationController::class, 'index'])
        ->name('dashboard');

    Route::post('/chats/message', [ConversationController::class, 'sendMessage'])
        ->name('chats.message');

    Route::post('/chats/generate', [ConversationController::class, 'generateWebsite']
    )->name('chats.generate');

    Route::patch('/chats/{conversation}/rename', [ConversationController::class, 'rename'])
        ->name('chats.rename');

    Route::delete('/chats/{conversation}', [ConversationController::class, 'destroy'])
        ->name('chats.delete');
});
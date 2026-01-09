<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Invite routes
    Route::get('/invite', [InviteController::class, 'create'])->name('invite.create');
    Route::post('/invite', [InviteController::class, 'store'])->name('invite.store');

    // Short URL routes
    Route::get('/short-url/create', [ShortUrlController::class, 'create'])->name('short-url.create');
    Route::post('/short-url', [ShortUrlController::class, 'store'])->name('short-url.store');
});

require __DIR__.'/auth.php';

// Public short URL redirect route - must be last to avoid conflicts
Route::get('/{shortCode}', [ShortUrlController::class, 'redirect'])->name('short-url.redirect');

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return view('test');
})->name('test');

Route::get('/widget', function () {
    return view('widget.index');
})->name('widget');

Route::post('/api/ticket', function () {
    return "";
})->name('api.ticket');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/show/{id}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/edit/{id}', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::post('/update/{id}', [TicketController::class, 'update'])->name('tickets.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

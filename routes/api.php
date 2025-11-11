<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->post('/tickets', [TicketController::class,'create'])->name('api.tickets.create');
Route::middleware('api')->get('/tickets/statistics/{period}', [TicketController::class,'statistics'])->name('api.tickets.statistics');



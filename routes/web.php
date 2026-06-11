<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

// Web Routes - Frontend
Route::get('/', [WebController::class, 'index'])->name('home');
Route::get('/search', [WebController::class, 'search'])->name('search');
Route::get('/detail/{platform}/{id}', [WebController::class, 'detail'])->name('detail');
Route::get('/watch/{platform}/{id}', [WebController::class, 'watch'])->name('watch');

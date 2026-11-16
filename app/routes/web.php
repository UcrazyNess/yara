<?php

use App\Livewire\Index;
use App\Livewire\Dashboard\Auth;
use App\Livewire\Dashboard\Index as DashboardIndex;
use Illuminate\Support\Facades\Route;

Route::get("/", Index::class)->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/auth', Auth::class)
        ->name('auth');
});


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', DashboardIndex::class)
        ->name('user.dashboard');

});

<?php

use App\Livewire\Index;
use App\Livewire\Auth;
use App\Livewire\Dashboard\Admin\Workspace;
use App\Livewire\Dashboard\Index as DashboardIndex;
use Illuminate\Support\Facades\Route;

Route::get("/", Index::class)->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/auth', Auth::class)
        ->name('login');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardIndex::class)
        ->name('user.dashboard');

});

Route::middleware('auth')->group(function () {
    Route::get('/admin/workspace', Workspace::class)->name('admin.workspace');
});

<?php

use App\Livewire\Index;
use App\Livewire\Auth;
use App\Livewire\Dashboard\Admin\Workspace;
use App\Livewire\Dashboard\Index as DashboardIndex;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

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


Route::middleware('auth')->post('/admin/posts/upload-image', function (Request $request) {
    $request->validate([
        'image' => ['required', 'image', 'max:5120'], // تا ۵ مگابایت
    ]);

    $path = $request->file('image')->store('posts/inline', 'public');

    return response()->json([
        'url' => Storage::disk('public')->url($path),
    ]);
})->name('admin.posts.upload-image');

<?php

use App\Livewire\Dashboard\Index;
use Illuminate\Support\Facades\Route;

Route::get("/",Index::class)->name('home');

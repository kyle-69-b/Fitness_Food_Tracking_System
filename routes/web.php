<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardSection;
use App\Livewire\DiarySection;
use App\Livewire\AddMealSection;
use App\Livewire\ProgressSection;
use App\Livewire\MoreSection;

// Livewire v3-style routes
Route::get('/', DashboardSection::class)->name('dashboard');
Route::get('/diary', DiarySection::class)->name('diary');
Route::get('/add-meal', AddMealSection::class)->name('add-meal');
Route::get('/progress', ProgressSection::class)->name('progress');
Route::get('/more', MoreSection::class)->name('more');

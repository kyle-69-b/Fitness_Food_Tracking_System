<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\DashboardSection;
use App\Http\Livewire\DiarySection;
use App\Http\Livewire\AddMealSection;
use App\Http\Livewire\ProgressSection;
use App\Http\Livewire\MoreSection;
use App\Http\Livewire\detailedReport;

// Livewire v3-style routes
Route::get('/', DashboardSection::class)->name('dashboard');
Route::get('/diary', DiarySection::class)->name('diary');
Route::get('/add-meal', AddMealSection::class)->name('add-meal');
Route::get('/progress', ProgressSection::class)->name('progress');
Route::get('/more', MoreSection::class)->name('more');
Route::get('/detailed-report', detailedReport::class)->name('detailed-report');

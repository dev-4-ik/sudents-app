<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Courses;
use App\Livewire\Students;

Route::view('/', 'welcome')->name('home');

Route::get('/courses', Courses::class)->name('courses');
Route::get('/students', Students::class)->name('students');


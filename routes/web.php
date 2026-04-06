<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\PageController::class, 'showIndex'])->name('index');
Route::get('/about', [App\Http\Controllers\PageController::class, 'showAbout'])->name('about');
Route::get('/contact', [App\Http\Controllers\PageController::class, 'showContact'])->name('contact');
Route::get('/services', [App\Http\Controllers\PageController::class, 'showService'])->name('service');
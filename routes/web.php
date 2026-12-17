<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/collection', [SiteController::class, 'collection'])->name('collection');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/custom-orders', [SiteController::class, 'customOrders'])->name('custom');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');

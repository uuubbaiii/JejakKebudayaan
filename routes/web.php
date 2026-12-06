<?php

use App\Http\Controllers\CultureController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public pages: the homepage and each published culture's detail page.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/budaya/{slug}/{category}', [CultureController::class, 'showCategory'])->name('culture.category');
Route::get('/budaya/{slug}', [CultureController::class, 'show'])->name('culture.show');

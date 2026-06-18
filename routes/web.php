<?php

use App\Http\Controllers\BookingAvailabilityController;
use App\Http\Controllers\DjController;
use App\Http\Controllers\MediaVideoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DjController::class, 'index'])->name('dj.index');
Route::get('/media/videos/{file}', MediaVideoController::class)
    ->where('file', '[^/]+')
    ->name('media.video');
Route::get('/api/availability', BookingAvailabilityController::class)
    ->middleware('throttle:60,1')
    ->name('availability');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/manifest.webmanifest', [SiteController::class, 'manifest'])->name('manifest');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

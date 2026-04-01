<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;

// Rate limiter: max 5 invii per IP ogni 10 minuti
RateLimiter::for('contact-form', function ($request) {
    return Limit::perMinutes(10, 5)->by($request->ip());
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/chi-siamo', [PageController::class, 'chiSiamo'])->name('chi-siamo');
Route::get('/alloggi', [PageController::class, 'alloggi'])->name('alloggi');
Route::get('/ristorante', [PageController::class, 'ristorante'])->name('ristorante');
Route::get('/attivita', [PageController::class, 'attivita'])->name('attivita');
Route::get('/galleria', [PageController::class, 'galleria'])->name('galleria');
Route::get('/contatti', [PageController::class, 'contatti'])->name('contatti');

Route::post('/contatti', [ContactController::class, 'store'])
    ->middleware('throttle:contact-form')
    ->name('contatti.store');

// Sitemap XML
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

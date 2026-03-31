<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/chi-siamo', [PageController::class, 'chiSiamo'])->name('chi-siamo');
Route::get('/alloggi', [PageController::class, 'alloggi'])->name('alloggi');
Route::get('/ristorante', [PageController::class, 'ristorante'])->name('ristorante');
Route::get('/attivita', [PageController::class, 'attivita'])->name('attivita');
Route::get('/galleria', [PageController::class, 'galleria'])->name('galleria');
Route::get('/contatti', [PageController::class, 'contatti'])->name('contatti');

Route::post('/contatti', [ContactController::class, 'store'])->name('contatti.store');

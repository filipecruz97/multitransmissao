<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/servicos', [SiteController::class, 'services'])->name('services');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/produtos', [SiteController::class, 'products'])->name('products');
Route::get('/carros-antigos', [SiteController::class, 'classics'])->name('classics');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

Route::post('/contato', [SiteController::class, 'submitContact'])
    ->middleware('throttle:10,1')
    ->name('contact.submit');

Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

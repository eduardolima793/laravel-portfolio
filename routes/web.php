<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/en');
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
Route::get('/robots.txt', [PageController::class, 'robots']);
Route::prefix('{locale}')->where(['locale' => implode('|', array_keys(config('app.site_locales')))])->group(function (): void {
    Route::get('/', [PageController::class, 'page'])->name('home');
    foreach (PageController::PAGES as $page) {
        Route::get($page, [PageController::class, 'page'])->name($page);
    }
    Route::get('projects/{slug}', [PublicationController::class, 'show'])->name('project');
    Route::get('journal/{slug}', [PublicationController::class, 'show'])->name('article');
    Route::post('contact', ContactController::class)->middleware('throttle:contact')->name('submit');
    Route::get('media/{type}/{id}', MediaController::class)->whereNumber('id')->name('media');
});

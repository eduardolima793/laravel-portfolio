<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\SiteIndexController;
use App\Http\Middleware\SetSiteLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/en');
Route::get('/sitemap.xml', [SiteIndexController::class, 'sitemap']);
Route::get('/robots.txt', [SiteIndexController::class, 'robots']);
Route::prefix('{locale}')->where(['locale' => implode('|', array_keys(config('app.site_locales')))])->middleware(SetSiteLocale::class)->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('about', [PageController::class, 'about'])->name('about');
    Route::get('experience', [PageController::class, 'experience'])->name('experience');
    Route::get('projects', [PageController::class, 'projects'])->name('projects');
    Route::get('journal', [PageController::class, 'journal'])->name('journal');
    Route::get('cv', [PageController::class, 'cv'])->name('cv');
    Route::get('contact', [PageController::class, 'contact'])->name('contact');
    Route::get('privacy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('projects/{slug}', [PublicationController::class, 'project'])->name('project');
    Route::get('journal/{slug}', [PublicationController::class, 'article'])->name('article');
    Route::post('contact', ContactController::class)->middleware('throttle:contact')->name('submit');
    Route::get('media/{type}/{id}', MediaController::class)->whereNumber('id')->name('media');
});

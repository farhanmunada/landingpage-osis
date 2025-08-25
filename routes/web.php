<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Firefly\FilamentBlog\Http\Controllers\PostController;
use App\Http\Controllers\ProkerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BlogController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Newsletter subscription
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

// Static pages
Route::prefix('pages')->group(function () {
    Route::view('profile', 'pages.profile')->name('profile');
    Route::view('contact', 'pages.contact')->name('contact');
    Route::view('privacy-policy', 'pages.privacy')->name('privacy');
    Route::view('terms-of-service', 'pages.terms')->name('terms');
    Route::view('sitemap', 'pages.sitemap')->name('sitemap');
});

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

// Program Kerja routes
Route::prefix('proker')->name('proker.')->group(function () {
    Route::get('/', [ProkerController::class, 'index'])->name('index');
    Route::get('/kategori/{slug}', [ProkerController::class, 'kategori'])->name('kategori');
    Route::get('/{slug}', [ProkerController::class, 'show'])->name('show');
});

// Event routes
Route::prefix('event')->name('event.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{id}', [EventController::class, 'show'])->name('show');
});

// Anggota OSIS routes
Route::prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/', [AnggotaController::class, 'index'])->name('index');
    Route::get('/{slug}', [AnggotaController::class, 'show'])->name('show');
});

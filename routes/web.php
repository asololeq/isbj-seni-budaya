<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\{
    DashboardController,
    NewsController,
    AnnouncementController,
    StudyProgramController,
    FacilityController,
    ArtworkController,
    ExhibitionController,
    UserController
};

// Web Routes - Public
Route::get('/', [App\Http\Controllers\PublicController::class, 'home'])->name('home');
Route::get('/profil', [App\Http\Controllers\PublicController::class, 'profile'])->name('profile');
Route::get('/program-studi', [App\Http\Controllers\PublicController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [App\Http\Controllers\PublicController::class, 'studyProgramDetail'])->name('study-programs.show');
Route::get('/fasilitas', [App\Http\Controllers\PublicController::class, 'facilities'])->name('facilities.index');
Route::get('/berita', [App\Http\Controllers\PublicController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [App\Http\Controllers\PublicController::class, 'newsDetail'])->name('news.show');
Route::get('/pengumuman', [App\Http\Controllers\PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [App\Http\Controllers\PublicController::class, 'announcementDetail'])->name('announcements.show');
Route::get('/karya', [App\Http\Controllers\PublicController::class, 'artworks'])->name('artworks.index');
Route::get('/karya/{slug}', [App\Http\Controllers\PublicController::class, 'artworkDetail'])->name('artworks.show');
Route::get('/pameran', [App\Http\Controllers\PublicController::class, 'exhibitions'])->name('exhibitions.index');
Route::get('/pameran/{slug}', [App\Http\Controllers\PublicController::class, 'exhibitionDetail'])->name('exhibitions.show');
Route::get('/kontak', [App\Http\Controllers\PublicController::class, 'contact'])->name('contact');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Admin-only routes (Editor gets 403 Forbidden)
        Route::middleware(AdminMiddleware::class)->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });

        // Content management routes (authorized per Policy)
        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('artworks', ArtworkController::class)->except(['show']);
        Route::resource('exhibitions', ExhibitionController::class)->except(['show']);
    });
});

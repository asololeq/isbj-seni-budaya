<?php

use Illuminate\Support\Facades\Route;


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


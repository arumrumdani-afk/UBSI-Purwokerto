<?php

use App\Http\Controllers\{AdminController, AuthController, RegistrationController, SiteController};
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/profil', [SiteController::class, 'profile'])->name('profile');
Route::get('/kontak', [SiteController::class, 'contact'])->name('contact');
Route::get('/jelajahi-studi', [SiteController::class, 'findStudy'])->name('study.find');
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->middleware('throttle:10,1')->name('registration.store');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/pendaftar', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings');
    Route::put('/pengaturan', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/preview', [AdminController::class, 'preview'])->middleware('throttle:60,1')->name('preview');
    Route::get('/konten/{resource}', [AdminController::class, 'index'])->name('content.index');
    Route::get('/konten/{resource}/tambah', [AdminController::class, 'create'])->name('content.create');
    Route::post('/konten/{resource}', [AdminController::class, 'save'])->name('content.store');
    Route::get('/konten/{resource}/{id}/edit', [AdminController::class, 'edit'])->whereNumber('id')->name('content.edit');
    Route::put('/konten/{resource}/{id}', [AdminController::class, 'save'])->whereNumber('id')->name('content.update');
    Route::delete('/konten/{resource}/{id}', [AdminController::class, 'destroy'])->whereNumber('id')->name('content.destroy');
});
Route::get('/{resource}', [SiteController::class, 'listing'])->whereIn('resource', ['program-studi', 'fasilitas', 'berita', 'agenda'])->name('listing');
Route::get('/{resource}/{slug}', [SiteController::class, 'detail'])->whereIn('resource', ['program-studi', 'berita', 'agenda'])->name('detail');

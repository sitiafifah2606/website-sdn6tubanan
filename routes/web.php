<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminGuruController;
use App\Http\Controllers\Admin\AdminPrestasiController;
use App\Http\Controllers\Admin\AdminGaleriController;
use App\Http\Controllers\Admin\AdminContactController;

use App\Models\Guru;
/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/


Route::get('/',[HomeController::class, 'index'])->name('home');
Route::get('/profil',[ProfileController::class, 'index'])->name('profile');
Route::get('/guru',[GuruController::class, 'index'])->name('guru');
Route::get('/guru/{id}',[GuruController::class, 'show'])->name('guru.show');
Route::get('/prestasi',[PrestasiController::class, 'index'])->name('prestasi');
Route::get('/galeri',[GaleriController::class, 'index'])->name('galeri');
Route::get('/contact',[ContactController::class, 'index'])->name('contact');
Route::post('/contact',[ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

//admin login

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Panel (dengan middleware auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // Manage guru
    Route::resource('guru', AdminGuruController::class)->except(['show']);
    
    // Manage prestasi
    Route::resource('prestasi', AdminPrestasiController::class)->except(['show']);
    
    // Manage Galleri
    Route::resource('galeri', AdminGaleriController::class)->except(['show']);
    
});

 
// ================== TES DATABASE ==================



Route::get('/tes', function () {
    return Guru::all();
});
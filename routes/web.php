<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AttractionController as AdminAttractionController;
use App\Http\Controllers\Admin\AccommodationController as AdminAccommodationController;
use App\Http\Controllers\Admin\ProvinceController as AdminProvinceController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\AttractionController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityTypeController;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
    }
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('attractions', AdminAttractionController::class);
    Route::resource('accommodations', AdminAccommodationController::class);
    Route::resource('users', UserController::class);
    
    // Add new routes
    Route::resource('provinces', AdminProvinceController::class);
    Route::resource('reviews', AdminReviewController::class);
});

require __DIR__.'/auth.php';

Route::get('/phpinfo', function() {
    return response(phpinfo())->header('Content-Type', 'text/plain');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/provinces', [ProvinceController::class, 'index'])->name('provinces.index');
    Route::get('/provinces/{province}', [ProvinceController::class, 'show'])->name('provinces.show');

    Route::get('/accommodations', [AccommodationController::class, 'index'])->name('accommodations.index');
    Route::get('/accommodations/{accommodation}', [AccommodationController::class, 'show'])->name('accommodations.show');

    Route::get('/attractions', [AttractionController::class, 'index'])->name('attractions.index');
    Route::get('/attractions/{attraction}', [AttractionController::class, 'show'])->name('attractions.show');
});

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
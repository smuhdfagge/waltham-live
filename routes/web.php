<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Public site routes
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/what-we-do', [SiteController::class, 'whatWeDo'])->name('what-we-do');
Route::get('/vision-mission', [SiteController::class, 'visionMission'])->name('vision-mission');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/directors', [SiteController::class, 'directors'])->name('directors');
Route::get('/management', [SiteController::class, 'management'])->name('management');
Route::get('/proposal', [SiteController::class, 'proposal'])->name('proposal');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

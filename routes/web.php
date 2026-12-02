<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\ContactPageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEBSITE PUBLIK
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/', function () {
//     return view('home');
// })->name('home');

// About
// Route::get('/about', function () {
//     return view('about');
// })->name('about');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Collections
Route::get('/collections', function () {
    return view('collection');
})->name('collections');

// Contact
// Route::get('/contact', function () {
//     return view('contact');
// })->name('contact');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/home-page', [HomePageController::class, 'index'])
        ->name('admin.home-page');

    Route::put('/home-page', [HomePageController::class, 'update'])
        ->name('admin.home-page.update');

    Route::get('/about-page', [AboutPageController::class, 'index'])
        ->name('admin.about-page');

    Route::put('/about-page', [AboutPageController::class, 'update'])
        ->name('admin.about-page.update');

    Route::get('/contact-page', [ContactPageController::class, 'index'])
        ->name('admin.contact-page');

        Route::put('/contact-page', [ContactPageController::class, 'update'])
        ->name('admin.contact-page.update');

    // Route::get('/company-profile', function () {
    //     return view('admin.company-profile');
    // })->name('admin.company-profile');

    Route::get('/company-profile', [CompanyProfileController::class, 'index'])
        ->name('admin.company-profile');

    Route::put('/company-profile', [CompanyProfileController::class, 'update'])
        ->name('admin.company-profile.update');
});


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\GalleryPageController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\ContactPageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use \App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEBSITE PUBLIK
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

// Collections
Route::get('/collections', [CollectionController::class, 'index'])->name('collections');

Route::get('/product/{slug}', [ProductDetailController::class, 'show'])->name('product.detail');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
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

    Route::get('/gallery', [GalleryPageController::class, 'index'])
        ->name('admin.gallery');

    Route::post('/gallery', [GalleryPageController::class, 'store'])
        ->name('admin.gallery.store');

    Route::get('/gallery/{gallery}/edit', [GalleryPageController::class, 'edit'])
        ->name('admin.gallery.edit');

    Route::put('/gallery/{gallery}', [GalleryPageController::class, 'update'])
        ->name('admin.gallery.update');

    Route::delete('/gallery/{gallery}', [GalleryPageController::class, 'destroy'])
        ->name('admin.gallery.destroy');

    Route::patch('/gallery/{gallery}/toggle-active', [GalleryPageController::class, 'toggleStatus'])
        ->name('admin.gallery.status');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('admin.categories');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('admin.categories.store');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('admin.categories.update');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('admin.categories.destroy');

    Route::patch('/categories/{category}/status', [CategoryController::class, 'toggleStatus'])
        ->name('admin.categories.status');

    Route::get('/collections', [CategoryController::class, 'index'])
        ->name('admin.collections');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('admin.products.store');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('admin.products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('admin.products.destroy');
    
        Route::patch('/products/{product}/status', [ProductController::class, 'toggleStatus'])
        ->name('admin.products.status');

    // Route::get('/company-profile', function () {
    //     return view('admin.company-profile');
    // })->name('admin.company-profile');

        Route::get('/company-profile', [CompanyProfileController::class, 'index'])
        ->name('admin.company-profile');

        Route::put('/company-profile', [CompanyProfileController::class, 'update'])
        ->name('admin.company-profile.update');

        Route::get('/orders', [OrderController::class, 'index'])
        ->name('admin.orders');

        Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('admin.orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
        ->name('admin.orders.store');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('admin.orders.show');

        Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])
        ->name('admin.orders.confirm');

        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->name('admin.orders.cancel');

        Route::get('/reports', [ReportController::class, 'index'])
        ->name('admin.reports');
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

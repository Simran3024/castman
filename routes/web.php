<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/home-2', 'pages.home-2')->name('home.2');
Route::view('/home-3', 'pages.home-3')->name('home.3');
Route::view('/home-4', 'pages.home-4')->name('home.4');
Route::view('/home-5', 'pages.home-5')->name('home.5');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/pricing', 'pages.pricing')->name('pricing');
Route::view('/projects', 'pages.projects')->name('projects');
Route::view('/project-details', 'pages.project-details')->name('project.details');
Route::view('/services', 'pages.services')->name('services');
Route::view('/service-details', 'pages.service-details')->name('service.details');
Route::view('/team', 'pages.team')->name('team');
Route::view('/team-details', 'pages.team-details')->name('team.details');
Route::view('/testimonials', 'pages.testimonials')->name('testimonials');
Route::view('/news', 'pages.news')->name('news');
Route::view('/news-details', 'pages.news-details')->name('news.details');
Route::view('/shop', 'pages.shop')->name('shop');
Route::view('/shop-sidebar', 'pages.shop-sidebar')->name('shop.sidebar');
Route::view('/product-details', 'pages.product-details')->name('shop.product');
Route::view('/cart', 'pages.cart')->name('cart');
Route::view('/checkout', 'pages.checkout')->name('checkout');
Route::view('/404', 'pages.404')->name('error.404');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// ---- Dynamic detail pages (content managed from the admin panel) ----
Route::get('/blog/{slug}', [FrontController::class, 'blog'])->name('news.show');
Route::get('/service/{slug}', [FrontController::class, 'service'])->name('service.show');
Route::get('/product/{slug}', [FrontController::class, 'product'])->name('product.show');
Route::get('/project/{slug}', [FrontController::class, 'project'])->name('project.show');

// ---- Admin panel ----
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('password', [Admin\AuthController::class, 'password'])->name('password');
        Route::post('password', [Admin\AuthController::class, 'updatePassword'])->name('password.update');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('index');

        $modules = [
            'products' => Admin\ProductController::class,
            'productCategories' => Admin\ProductCategoryController::class,
            'services' => Admin\ServiceController::class,
            'blogs' => Admin\BlogController::class,
            'banners' => Admin\BannerController::class,
            'galleries' => Admin\GalleryController::class,
            'testimonials' => Admin\TestimonialController::class,
        ];
        foreach ($modules as $name => $controller) {
            $uri = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $name));
            Route::post("$uri/delete-selected", [$controller, 'destroyMany'])->name("$name.destroyMany");
            Route::resource($uri, $controller)->except('show')->names([
                'index' => "$name.index", 'create' => "$name.create", 'store' => "$name.store",
                'edit' => "$name.edit", 'update' => "$name.update", 'destroy' => "$name.destroy",
            ])->parameters([$uri => 'id']);
        }

        Route::get('enquiries', [Admin\EnquiryController::class, 'index'])->name('enquiries.index');
        Route::post('enquiries/delete-selected', [Admin\EnquiryController::class, 'destroyMany'])->name('enquiries.destroyMany');
        Route::get('enquiries/{id}', [Admin\EnquiryController::class, 'show'])->name('enquiries.show');
        Route::delete('enquiries/{id}', [Admin\EnquiryController::class, 'destroy'])->name('enquiries.destroy');
    });
});

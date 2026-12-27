
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;

// الصفحات الثابتة
Route::controller(PageController::class)->group(function () {

    Route::get('/', 'home')->name('home');

    Route::get('/about', 'about')->name('about');

    Route::get('/contact', 'contact')->name('contact');

});

// الصفحة الرابعة باستخدام Route::view
Route::view('/offers', 'offers')->name('offers');

// المنتجات
Route::resource('products', ProductController::class)
    ->only(['index', 'show']);

// صفحة الخطأ 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

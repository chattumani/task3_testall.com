<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\SetAppLocale; 

Route::middleware(['web', SetAppLocale::class])->group(function () {

    // Default English routes
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
    Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::post('/subscribe', [HomeController::class, 'storeContact'])->name('subscribe');
Route::get('/thank-you', [HomeController::class, 'thankyou'])->name('thankyou');
    // Multi-language routes
    Route::prefix('{lang}')
        ->middleware(SetAppLocale::class)  
        ->where(['lang' => 'ar|cs|de|da|en|es|fr|fil|fi|el|hr|hu|id|is|it|ja|ko|nl|no|pl|pt|ro|ru|sk|sv|tr|zh'])
        ->group(function () {
            Route::get('/', [HomeController::class, 'index']);
            Route::get('/about', [HomeController::class, 'about']);
            Route::get('/privacy-policy', [HomeController::class, 'privacy']);
            Route::get('/terms-and-conditions', [HomeController::class, 'terms']);
            Route::get('/contact', [HomeController::class, 'contact']);
            Route::post('/subscribe', [HomeController::class, 'storeContact']);
        Route::get('/thank-you', [HomeController::class, 'thankyou'])->name('thankyou');
		});
});

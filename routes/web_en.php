<?php

use App\Presentation\Http\Controllers\Frontend\FrontendPageController;
use App\Presentation\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::prefix('en')->name('frontend.en.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/about-us', [FrontendPageController::class, 'about'])->name('about');
    Route::get('/faqs', [FrontendPageController::class, 'faqs'])->name('faqs');
    Route::get('/network', [FrontendPageController::class, 'network'])->name('network');
    Route::get('/news-events', [FrontendPageController::class, 'news'])->name('news');
    Route::get('/partners', [FrontendPageController::class, 'partner'])->name('partner');
    Route::get('/products', [FrontendPageController::class, 'product'])->name('product');
    Route::get('/services', [FrontendPageController::class, 'service'])->name('service');
    Route::get('/support', [FrontendPageController::class, 'support'])->name('support');
});

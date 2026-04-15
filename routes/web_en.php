<?php

use App\Presentation\Http\Controllers\Frontend\FrontendPageController;
use App\Presentation\Http\Controllers\Frontend\HomeController;
use App\Presentation\Http\Controllers\Frontend\NewsController;
use App\Presentation\Http\Controllers\Frontend\StationListController;
use Illuminate\Support\Facades\Route;

Route::prefix('en')->name('frontend.en.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/about-us', [FrontendPageController::class, 'about'])->name('about');
    Route::get('/faqs', [FrontendPageController::class, 'faqs'])->name('faqs');
    // Old network route is disabled. Use station-list instead.
    // Route::get('/network', [FrontendPageController::class, 'network'])->name('network');
    Route::get('/station-list', StationListController::class)->name('station-list');
    Route::get('/news-events', [NewsController::class, 'index'])->name('news');
    Route::get('/news-events/{slug}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/partners', [FrontendPageController::class, 'partner'])->name('partner');
    Route::get('/products', [FrontendPageController::class, 'product'])->name('product');
    Route::get('/services', [FrontendPageController::class, 'service'])->name('service');
    Route::get('/support', [FrontendPageController::class, 'support'])->name('support');
});

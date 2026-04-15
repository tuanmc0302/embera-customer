<?php

use App\Presentation\Http\Controllers\Frontend\FrontendPageController;
use App\Presentation\Http\Controllers\Frontend\HomeController;
use App\Presentation\Http\Controllers\Frontend\NewsController;
use App\Presentation\Http\Controllers\Frontend\StationListController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('frontend.home');
Route::get('/about-us', [FrontendPageController::class, 'about'])->name('frontend.about');
Route::get('/faqs', [FrontendPageController::class, 'faqs'])->name('frontend.faqs');
// Old network route is disabled. Use station-list instead.
// Route::get('/network', [FrontendPageController::class, 'network'])->name('frontend.network');
Route::get('/station-list', StationListController::class)->name('frontend.station-list');
Route::get('/news-events', [NewsController::class, 'index'])->name('frontend.news');
Route::get('/news-events/{slug}', [NewsController::class, 'show'])->name('frontend.news.show');
Route::get('/partners', [FrontendPageController::class, 'partner'])->name('frontend.partner');
Route::get('/products', [FrontendPageController::class, 'product'])->name('frontend.product');
Route::get('/services', [FrontendPageController::class, 'service'])->name('frontend.service');
Route::get('/support', [FrontendPageController::class, 'support'])->name('frontend.support');

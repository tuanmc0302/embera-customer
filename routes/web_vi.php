<?php

use App\Presentation\Http\Controllers\Frontend\FrontendPageController;
use App\Presentation\Http\Controllers\Frontend\HomeController;
use App\Presentation\Http\Controllers\Frontend\NewsController;
use App\Presentation\Http\Controllers\Frontend\StationListController;
use Illuminate\Support\Facades\Route;

Route::prefix('vi')->name('frontend.vi.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/gioi-thieu', [FrontendPageController::class, 'about'])->name('about');
    Route::get('/faqs', [FrontendPageController::class, 'faqs'])->name('faqs');
    // Route::get('/mang-luoi', [FrontendPageController::class, 'network'])->name('network');
    Route::get('/danh-sach-diem-may', StationListController::class)->name('station-list');
    Route::get('/tin-tuc', [NewsController::class, 'index'])->name('news');
    Route::get('/tin-tuc/{slug}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/doi-tac', [FrontendPageController::class, 'partner'])->name('partner');
    Route::get('/san-pham', [FrontendPageController::class, 'product'])->name('product');
    Route::get('/dich-vu', [FrontendPageController::class, 'service'])->name('service');
    Route::get('/ho-tro', [FrontendPageController::class, 'support'])->name('support');
});

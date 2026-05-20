<?php

use App\Presentation\Http\Controllers\Frontend\FrontendPageController;
use App\Presentation\Http\Controllers\Frontend\HomeController;
use App\Presentation\Http\Controllers\Frontend\NewsController;
use App\Presentation\Http\Controllers\Frontend\StationListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/vi/{path?}', function (Request $request, ?string $path = null) {
    $target = '/'.ltrim((string) $path, '/');
    $query = $request->getQueryString();

    if ($query) {
        $target .= '?'.$query;
    }

    return redirect($target, 301);
})->where('path', '.*');

Route::get('/', HomeController::class)->name('frontend.home');
Route::redirect('/support', '/ho-tro', 301);
Route::get('/gioi-thieu', [FrontendPageController::class, 'about'])->name('frontend.about');
Route::get('/faqs', [FrontendPageController::class, 'faqs'])->name('frontend.faqs');
// Route::get('/mang-luoi', [FrontendPageController::class, 'network'])->name('frontend.network');
Route::get('/danh-sach-diem-may', StationListController::class)->name('frontend.station-list');
Route::get('/tin-tuc', [NewsController::class, 'index'])->name('frontend.news');
Route::get('/tin-tuc/{slug}', [NewsController::class, 'show'])->name('frontend.news.show');
Route::get('/doi-tac', [FrontendPageController::class, 'partner'])->name('frontend.partner');
Route::get('/san-pham', [FrontendPageController::class, 'product'])->name('frontend.product');
Route::get('/dich-vu', [FrontendPageController::class, 'service'])->name('frontend.service');
Route::get('/ho-tro', [FrontendPageController::class, 'support'])->name('frontend.support');

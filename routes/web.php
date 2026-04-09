<?php

use App\Presentation\Http\Controllers\Frontend\FrontendPageController;
use App\Presentation\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

$frontendRoutes = function (string $namePrefix = 'frontend.') {
    Route::get('/', HomeController::class)->name($namePrefix.'home');
    Route::get('/gioi-thieu', [FrontendPageController::class, 'about'])->name($namePrefix.'about');
    Route::get('/faqs', [FrontendPageController::class, 'faqs'])->name($namePrefix.'faqs');
    Route::get('/mang-luoi', [FrontendPageController::class, 'network'])->name($namePrefix.'network');
    Route::get('/tin-tuc', [FrontendPageController::class, 'news'])->name($namePrefix.'news');
    Route::get('/doi-tac', [FrontendPageController::class, 'partner'])->name($namePrefix.'partner');
    Route::get('/san-pham', [FrontendPageController::class, 'product'])->name($namePrefix.'product');
    Route::get('/dich-vu', [FrontendPageController::class, 'service'])->name($namePrefix.'service');
    Route::get('/ho-tro', [FrontendPageController::class, 'support'])->name($namePrefix.'support');
};

$frontendRoutes();

Route::prefix('vi')->group(function () use ($frontendRoutes) {
    $frontendRoutes('frontend.vi.');
});

<?php

use App\Presentation\Http\Controllers\Api\Map\AvailableShopsController;
use App\Presentation\Http\Controllers\Api\V1\SystemStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/map/shops', AvailableShopsController::class)->name('api.map.shops');
Route::get('/active-shops', AvailableShopsController::class)->name('api.active.shops');

Route::prefix('v1')->group(function () {
    Route::get('/system/status', SystemStatusController::class)->name('api.v1.system.status');
});

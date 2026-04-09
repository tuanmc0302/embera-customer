<?php

namespace App\Presentation\Http\Controllers\Api\Map;

use App\Http\Controllers\Controller;
use App\UseCases\Map\GetAvailableShops;
use Illuminate\Http\JsonResponse;

class AvailableShopsController extends Controller
{
    public function __invoke(GetAvailableShops $getAvailableShops): JsonResponse
    {
        return response()->json($getAvailableShops->handle());
    }
}

<?php

namespace App\Presentation\Http\Controllers\Api\V1;

use App\Application\System\UseCases\GetSystemStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class SystemStatusController extends Controller
{
    public function __invoke(GetSystemStatus $getSystemStatus): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $getSystemStatus->handle(),
        ]);
    }
}

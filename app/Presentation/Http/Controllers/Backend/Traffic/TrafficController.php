<?php

namespace App\Presentation\Http\Controllers\Backend\Traffic;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\UseCases\Traffic\GetGoogleAnalyticsTrafficOverview;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrafficController extends BackendController
{
    public function __invoke(Request $request, GetGoogleAnalyticsTrafficOverview $getGoogleAnalyticsTrafficOverview): View
    {
        $days = (int) $request->integer('days', 7);
        $days = max(1, min(90, $days));

        return view('backend.traffic.index', [
            'days' => $days,
            'report' => $getGoogleAnalyticsTrafficOverview->handle($days),
        ]);
    }
}

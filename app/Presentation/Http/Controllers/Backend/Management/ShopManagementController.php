<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use App\UseCases\Shop\GetPaginatedShops;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class ShopManagementController extends Controller
{
    public function __invoke(Request $request, GetPaginatedShops $getPaginatedShops): View
    {
        $data = $getPaginatedShops->handle([
            'keyword' => $request->string('keyword')->toString(),
            'province' => $request->string('province')->toString(),
            'available' => $request->string('available')->toString(),
        ]);

        return view('backend.management.shops', $data);
    }
}

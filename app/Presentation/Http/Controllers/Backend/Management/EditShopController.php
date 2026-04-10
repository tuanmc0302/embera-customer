<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use App\Models\WpShop;
use App\UseCases\Shop\FindShop;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class EditShopController extends Controller
{
    public function __invoke(WpShop $shop, FindShop $findShop): View
    {
        return view('backend.management.shops-edit', [
            'shop' => $findShop->handle($shop->id),
        ]);
    }
}

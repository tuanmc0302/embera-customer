<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use App\Models\WpShop;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\UseCases\Shop\DeleteShop;
use Illuminate\Http\RedirectResponse;

class DestroyShopController extends BackendController
{
    public function __invoke(WpShop $shop, DeleteShop $deleteShop): RedirectResponse
    {
        $deleteShop->handle($shop->id);

        return $this->redirectWithSuccess('admin.shops.index', 'Đã xóa điểm đặt máy thành công.');
    }
}

<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use App\Models\WpShop;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Management\StoreShopRequest;
use App\UseCases\Shop\UpdateShop;
use Illuminate\Http\RedirectResponse;

class UpdateShopController extends BackendController
{
    public function __invoke(StoreShopRequest $request, WpShop $shop, UpdateShop $updateShop): RedirectResponse
    {
        $updateShop->handle($shop->id, $request->validated());

        return $this->redirectWithSuccess('admin.shops.index', 'Đã cập nhật điểm đặt máy thành công.');
    }
}

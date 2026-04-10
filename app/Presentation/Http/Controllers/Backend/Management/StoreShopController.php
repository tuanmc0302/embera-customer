<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Management\StoreShopRequest;
use App\UseCases\Shop\CreateShop;
use Illuminate\Http\RedirectResponse;

class StoreShopController extends BackendController
{
    public function __invoke(StoreShopRequest $request, CreateShop $createShop): RedirectResponse
    {
        $createShop->handle($request->validated());

        return $this->redirectWithSuccess('admin.shops.index', 'Đã tạo điểm đặt máy mới thành công.');
    }
}

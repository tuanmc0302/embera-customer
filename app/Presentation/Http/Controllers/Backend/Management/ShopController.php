<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use App\Models\WpShop;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Management\StoreShopRequest;
use App\UseCases\Shop\CreateShop;
use App\UseCases\Shop\DeleteShop;
use App\UseCases\Shop\FindShop;
use App\UseCases\Shop\GetPaginatedShops;
use App\UseCases\Shop\UpdateShop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends BackendController
{
    public function index(Request $request, GetPaginatedShops $getPaginatedShops): View
    {
        $data = $getPaginatedShops->handle([
            'keyword' => $request->string('keyword')->toString(),
            'province' => $request->string('province')->toString(),
            'available' => $request->string('available')->toString(),
        ]);

        return view('backend.management.shops', $data);
    }

    public function create(): View
    {
        return view('backend.management.shops-create');
    }

    public function store(StoreShopRequest $request, CreateShop $createShop): RedirectResponse
    {
        $createShop->handle($request->validated());

        return $this->redirectWithSuccess('admin.shops.index', 'Đã tạo điểm đặt máy mới thành công.');
    }

    public function edit(WpShop $shop, FindShop $findShop): View
    {
        return view('backend.management.shops-edit', [
            'shop' => $findShop->handle($shop->id),
        ]);
    }

    public function update(WpShop $shop, StoreShopRequest $request, UpdateShop $updateShop): RedirectResponse
    {
        $updateShop->handle($shop->id, $request->validated());

        return $this->redirectWithSuccess('admin.shops.index', 'Đã cập nhật điểm đặt máy thành công.');
    }

    public function destroy(WpShop $shop, DeleteShop $deleteShop): RedirectResponse
    {
        $deleteShop->handle($shop->id);

        return $this->redirectWithSuccess('admin.shops.index', 'Đã xóa điểm đặt máy thành công.');
    }
}

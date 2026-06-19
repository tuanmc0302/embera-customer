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
use Illuminate\Support\Facades\Http;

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

    public function sync(): RedirectResponse
    {
        try {
            $response = Http::get('https://embera.tech/api/devices-directory');
            if ($response->failed()) {
                return redirect()->route('admin.shops.index')->with('status', 'Lấy danh sách thiết bị từ API thất bại.');
            }

            $devices = $response->json('data', []);
            
            // Nhóm thiết bị theo shop_code và kiểm tra có thiết bị online
            $deviceShops = collect($devices)
                ->groupBy('shop_code')
                ->map(function ($items, $shopId) {
                    $hasOnline = $items->contains(fn ($d) => ($d['status'] ?? '') === 'online');

                    // Mặc định tắt shop CN18075 VN18367
                    if (in_array($shopId, ['CN18075', 'VN18367'])) {
                        $hasOnline = false;
                    }

                    $name = $items->first()['shop_name'] ?? 'Cửa hàng mới';
                    return [
                        'available' => $hasOnline ? 1 : 0,
                        'name' => $name,
                    ];
                });

            $existingShops = WpShop::query()->pluck('shop_id')->toArray();
            $now = now();

            $addedCount = 0;
            $updatedCount = 0;

            foreach ($deviceShops as $shopId => $data) {
                if (in_array($shopId, $existingShops)) {
                    // Chỉ cập nhật trạng thái available
                    WpShop::query()
                        ->where('shop_id', $shopId)
                        ->update([
                            'available' => $data['available'],
                            'last_updated' => $now,
                            'updated_at' => $now,
                        ]);
                    $updatedCount++;
                } else {
                    // Nếu có shop mới thì thêm shop mới
                    WpShop::create([
                        'shop_id' => $shopId,
                        'shop_name' => $data['name'],
                        'available' => $data['available'],
                        'country_code' => '84',
                        'currency' => 'VND',
                        'last_updated' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $addedCount++;
                }
            }

            // Tắt các shop còn lại không có trong danh sách thiết bị từ API
            $allDeviceShopIds = $deviceShops->keys()->all();
            $deactivatedCount = WpShop::query()
                ->whereNotIn('shop_id', $allDeviceShopIds)
                ->update([
                    'available' => 0,
                    'last_updated' => $now,
                    'updated_at' => $now,
                ]);

            return $this->redirectWithSuccess(
                'admin.shops.index',
                "Đồng bộ thành công! Đã thêm {$addedCount} cửa hàng mới, cập nhật trạng thái {$updatedCount} cửa hàng, tắt {$deactivatedCount} cửa hàng."
            );

        } catch (\Throwable $e) {
            return redirect()->route('admin.shops.index')->with('status', 'Lỗi đồng bộ: ' . $e->getMessage());
        }
    }

    public function destroy(WpShop $shop, DeleteShop $deleteShop): RedirectResponse
    {
        $deleteShop->handle($shop->id);

        return $this->redirectWithSuccess('admin.shops.index', 'Đã xóa điểm đặt máy thành công.');
    }
}

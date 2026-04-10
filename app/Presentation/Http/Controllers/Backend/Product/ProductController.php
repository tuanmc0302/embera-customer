<?php

namespace App\Presentation\Http\Controllers\Backend\Product;

use App\Models\ProductItem;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Product\StoreProductItemRequest;
use App\UseCases\Product\CreateProductItem;
use App\UseCases\Product\DeleteProductItem;
use App\UseCases\Product\FindProductItem;
use App\UseCases\Product\GetPaginatedProductItems;
use App\UseCases\Product\UpdateProductItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends BackendController
{
    public function index(Request $request, GetPaginatedProductItems $getPaginatedProductItems): View
    {
        return view('backend.products.index', $getPaginatedProductItems->handle([
            'locale' => $request->string('locale')->toString(),
        ]));
    }

    public function create(): View
    {
        return view('backend.products.create');
    }

    public function store(StoreProductItemRequest $request, CreateProductItem $createProductItem): RedirectResponse
    {
        $createProductItem->handle($request->validated());

        return $this->redirectWithSuccess('admin.products.index', 'Đã tạo mẫu trạm sạc thành công.');
    }

    public function edit(ProductItem $product, FindProductItem $findProductItem): View
    {
        return view('backend.products.edit', [
            'item' => $findProductItem->handle($product->id),
        ]);
    }

    public function update(ProductItem $product, StoreProductItemRequest $request, UpdateProductItem $updateProductItem): RedirectResponse
    {
        $updateProductItem->handle($product->id, $request->validated());

        return $this->redirectWithSuccess('admin.products.index', 'Đã cập nhật mẫu trạm sạc thành công.');
    }

    public function destroy(ProductItem $product, DeleteProductItem $deleteProductItem): RedirectResponse
    {
        $deleteProductItem->handle($product->id);

        return $this->redirectWithSuccess('admin.products.index', 'Đã xóa mẫu trạm sạc thành công.');
    }
}

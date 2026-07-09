<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\product\StoreProductRequest;
use App\Http\Requests\product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        return ProductResource::collection(
            $this->productService->index($request->all())
        );
    }

    public function show($id, Request $request)
    {
          $product = $this->productService->show($id);
        if ($request->query('mode') !== 'admin') {
            $this->productService->increaseView($id);
        }

        return new ProductResource(
            $product->fresh([
                'category',
                'brand',
                'images',
                'specifications'
            ])
        );
    }

    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->store(
            $request->validated()
        );

        return response()->json([
            'success'=>true,
            'message'=>'Thêm sản phẩm thành công.',
            'data'=>new ProductResource($product)
        ],201);
    }

    public function update(UpdateProductRequest $request,$id)
    {
        $product=$this->productService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'success'=>true,
            'message'=>'Cập nhật sản phẩm thành công.',
            'data'=>new ProductResource($product)
        ]);
    }
    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'message'=>'Xóa thành công.'
        ]);
    }

    public function increaseView($id)
    {
        $this->productService->increaseView($id);

        return response()->json([
            'success'=>true
        ]);
    }
    public function related(int $id)
    {
        $products = $this->productService->getRelatedProducts($id);

        return ProductResource::collection($products);
    }
}
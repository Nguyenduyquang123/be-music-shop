<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brand\StoreBrandRequest;
use App\Http\Requests\Brand\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Services\BrandService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BrandController extends Controller
{
    public function __construct(
        protected BrandService $brandService
    ) {}

    /**
     * Danh sách thương hiệu
     */
    public function index(Request $request)
    {
        return BrandResource::collection(
            $this->brandService->index($request->all())
        );
    }

    /**
     * Chi tiết thương hiệu
     */
    public function show(int $id): BrandResource
    {
        return new BrandResource(
            $this->brandService->show($id)
        );
    }

    /**
     * Thêm thương hiệu
     */
    public function store(StoreBrandRequest $request): JsonResponse
    {
        $brand = $this->brandService->store(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Thêm thương hiệu thành công.',
            'data' => new BrandResource($brand),
        ], 201);
    }

    /**
     * Cập nhật thương hiệu
     */
    public function update(UpdateBrandRequest $request, int $id): JsonResponse
    {
        $brand = $this->brandService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thương hiệu thành công.',
            'data' => new BrandResource($brand),
        ]);
    }

    /**
     * Xóa thương hiệu
     */
    public function destroy(int $id): JsonResponse
    {
        $this->brandService->destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Xóa thương hiệu thành công.',
        ]);
    }
}
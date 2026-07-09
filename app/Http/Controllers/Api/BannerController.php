<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BannerService;
use App\Http\Requests\Banner\StoreBannerRequest;
use App\Http\Requests\Banner\UpdateBannerRequest;
use App\Http\Resources\BannerResource;

class BannerController extends Controller
{
    public function __construct(private BannerService $service) {}

    public function index()
    {
        return BannerResource::collection($this->service->getAll());
    }

    public function store(StoreBannerRequest $request)
    {
        $image  = $request->hasFile('image') ? $request->file('image') : null;
        $banner = $this->service->create($request->validated(), $image);

        return response()->json([
            'message' => 'Thêm banner thành công',
            'data'    => new BannerResource($banner),
        ], 201);
    }

    public function update(UpdateBannerRequest $request, int $id)
    {
        $image  = $request->hasFile('image') ? $request->file('image') : null;
        $banner = $this->service->update($id, $request->validated(), $image);

        return response()->json([
            'message' => 'Cập nhật banner thành công',
            'data'    => new BannerResource($banner),
        ]);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Đã xóa banner']);
    }
}
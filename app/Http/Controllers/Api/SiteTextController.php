<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SiteTextService;
use App\Http\Resources\SiteTextResource;
use Illuminate\Http\Request;

class SiteTextController extends Controller
{
    public function __construct(private SiteTextService $service) {}

    public function index()
    {
        return SiteTextResource::collection($this->service->getAll());
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['value' => 'required|string']);

        $siteText = $this->service->update($id, $request->value);

        return response()->json([
            'message' => 'Cập nhật thành công',
            'data'    => new SiteTextResource($siteText),
        ]);
    }
}
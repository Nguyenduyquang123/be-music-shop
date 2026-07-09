<?php 
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductInquiryService; 
use App\Http\Requests\productInquiry\StoreProductInquiryRequest; 
use App\Http\Requests\productInquiry\UpdateProductInquiryRequest; 
use Illuminate\Http\Request; 
use App\Http\Resources\ProductInquiryResource;

class ProductInquiryController extends Controller
{
    public function __construct(
        private ProductInquiryService $service
    ) {}

public function index(Request $request)
{
    return ProductInquiryResource::collection(

        $this->service->getList(
            $request->all()
        )

    );
}

    public function store(StoreProductInquiryRequest $request)
    {
        $data=$this->service->create(
            $request->validated()
        );

        return response()->json([
            'message'=>'Gửi yêu cầu thành công.',
            'data'=>$data
        ],201);
    }

    public function show($id)
    {
        $inquiry = $this->service->findById($id);

        if (!$inquiry) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy yêu cầu',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $inquiry,
        ]);
    }

  public function update(UpdateProductInquiryRequest $request,$id)
{
    return response()->json([

        'message'=>'Cập nhật thành công.',

        'data'=>$this->service->update(
            $id,
            $request->validated()
        )

    ]);
}

    public function destroy($id)
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy yêu cầu',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa yêu cầu',
        ]);
    }
}

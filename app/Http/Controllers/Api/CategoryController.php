<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\category\StoreCategoryRequest;
use App\Http\Requests\category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ){}

    public function index(Request $request)
    {
        return CategoryResource::collection(

            $this->categoryService
                ->index($request->all())

        );
    }

    public function show($id)
    {
        return new CategoryResource(

            $this->categoryService
                ->show($id)

        );
    }

    public function store(StoreCategoryRequest $request)
    {
        return response()->json([

            'success'=>true,

            'message'=>'Thêm danh mục thành công.',

            'data'=>new CategoryResource(

                $this->categoryService
                    ->store($request->validated())

            )

        ],201);
    }

    public function update(UpdateCategoryRequest $request,$id)
    {
        return response()->json([

            'success'=>true,

            'message'=>'Cập nhật thành công.',

            'data'=>new CategoryResource(

                $this->categoryService
                    ->update($id,$request->validated())

            )

        ]);
    }

    public function destroy($id)
    {
        $this->categoryService->destroy($id);

        return response()->json([

            'success'=>true,

            'message'=>'Xóa thành công.'

        ]);
    }
}
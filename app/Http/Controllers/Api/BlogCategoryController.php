<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Services\BlogCategoryService;

use App\Http\Resources\BlogCategoryResource;

use App\Http\Requests\blogCategory\StoreBlogCategoryRequest;

use App\Http\Requests\blogCategory\UpdateBlogCategoryRequest;

class BlogCategoryController extends Controller
{
    public function __construct(
        private BlogCategoryService $service
    ){}

    public function index(Request $request)
    {
        return BlogCategoryResource::collection(
            $this->service->index(
                $request->all()
            )
        );
    }

    public function show($id)
    {
        return new BlogCategoryResource(
            $this->service->show($id)
        );
    }

    public function store(
        StoreBlogCategoryRequest $request
    ){

        return response()->json([

            'message'=>'Thêm thành công.',

            'data'=>new BlogCategoryResource(

                $this->service->store(
                    $request->validated()
                )

            )

        ],201);

    }

    public function update(
        UpdateBlogCategoryRequest $request,
        $id
    ){

        return response()->json([

            'message'=>'Cập nhật thành công.',

            'data'=>new BlogCategoryResource(

                $this->service->update(
                    $id,
                    $request->validated()
                )

            )

        ]);

    }

    public function destroy($id)
    {

        $this->service->destroy($id);

        return response()->json([

            'message'=>'Xóa thành công.'

        ]);

    }
}
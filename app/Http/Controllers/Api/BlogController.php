<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BlogService;
use App\Http\Requests\blog\StoreBlogRequest;
use App\Http\Requests\blog\UpdateBlogRequest;
use Illuminate\Http\Request;
use App\Http\Resources\BlogResource;

class BlogController extends Controller
{
    public function __construct(private BlogService $service) {}

    public function index(Request $request)
    {
        $blogs = $this->service->listBlogs($request->all());
        return BlogResource::collection($blogs);
    }

    public function store(StoreBlogRequest $request)
    {
        $thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail') : null;
        $blog = $this->service->createBlog($request->validated(), $thumbnail);

        return response()->json([
            'message' => 'Thêm mới thành công',
            'data'    => new BlogResource($blog->load(['blogCategory', 'user'])),
        ], 201);
    }

    public function show($id)
    {
        $blog = $this->service->show($id);

        return response()->json([
            'message' => 'Lấy thông tin thành công',
            'data'    => new BlogResource($blog),
        ]);
    }

    public function update(UpdateBlogRequest $request, $id)
    {
        $blog      = $this->service->findBlog($id);
        $thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail') : null;
        $updated   = $this->service->updateBlog($blog, $request->validated(), $thumbnail);

        return response()->json([
            'message' => 'Cập nhật thành công',
            'data'    => new BlogResource($updated),
        ]);
    }

    public function destroy($id)
    {
        $blog = $this->service->findBlog($id);
        $this->service->deleteBlog($blog);

        return response()->json(['message' => 'Xóa thành công']);
    }
    public function related(int $id)
    {
        try {
            $blogs = $this->service->getRelatedBlogs($id);

            return response()->json([
                'success' => true,
                'message' => 'Lấy bài viết liên quan thành công.',
                'data' => $blogs,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
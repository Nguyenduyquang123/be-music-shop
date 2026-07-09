<?php

namespace App\Repositories;

use App\Models\Blog;
use App\Repositories\Interfaces\BlogRepositoryInterface;

class BlogRepository extends BaseRepository implements BlogRepositoryInterface
{
    public function __construct(Blog $model)
    {
        parent::__construct($model);
    }

    public function getList(array $filters = [])
    {
        return $this->model
            ->with(['blogCategory', 'user'])
            ->when(!empty($filters['keyword']), function ($q) use ($filters) {
                // Tìm theo title, không phải name
                $q->where('title', 'like', '%' . $filters['keyword'] . '%');
            })
            ->when(isset($filters['is_published']), function ($q) use ($filters) {
                $q->where('is_published', $filters['is_published']);
            })
            ->when(!empty($filters['category_id']), function ($q) use ($filters) {
                $q->where('blog_category_id', $filters['category_id']);
            })
            ->latest()
            ->paginate(10);
    }

    public function findBlog(int|string $id)
    {
        return $this->model->with(['blogCategory', 'user'])->findOrFail($id);
    }

    public function createBlog(array $data)
    {
        return $this->model->create($data);
    }

    public function updateBlog($blog, array $data)
    {
        $blog->update($data);
        return $blog->fresh(['blogCategory', 'user']);
    }

    public function deleteBlog($blog)
    {
        return $blog->delete();
    }

    public function incrementView($blog)
    {
        // Dùng increment để tránh race condition
        $blog->increment('view_count');
    }

    public function getRelatedBlogs(int $blogId, int $limit = 1)
    {
        $blog = $this->model->findOrFail($blogId);

        return $this->model
            ->where('blog_category_id', $blog->blog_category_id)
            ->where('id', '!=', $blogId)
            ->where('is_published', true)
            ->with(['blogCategory', 'user'])
            ->take(1)
            ->get();
    }
}
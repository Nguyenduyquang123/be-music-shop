<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Repositories\Interfaces\BlogRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogService
{
    public function __construct(private BlogRepositoryInterface $repo) {}

    public function listBlogs(array $filters = [])
    {
        return $this->repo->getList($filters);
    }

    public function findBlog($id)
    {
        return $this->repo->findBlog($id);
    }

    public function createBlog(array $data, ?UploadedFile $thumbnailFile = null)
    {
        if ($thumbnailFile) {
            $data['thumbnail'] = $thumbnailFile->store('blogs', 'public');
        }

        $data['slug']    = Str::slug($data['title']);
        $data['user_id'] = Auth::id();

        if (!empty($data['is_published'])) {
            $data['published_at'] = now();
        }

        return $this->repo->createBlog($data);
    }

    public function updateBlog($blog, array $data, ?UploadedFile $thumbnailFile = null)
    {
        if ($thumbnailFile) {
            if ($blog->thumbnail) {
                Storage::disk('public')->delete($blog->thumbnail);
            }
            $data['thumbnail'] = $thumbnailFile->store('blogs', 'public');
        }

        if (isset($data['is_published']) && $data['is_published'] && !$blog->published_at) {
            $data['published_at'] = now();
        }

        return $this->repo->updateBlog($blog, $data);
    }

    public function deleteBlog($blog)
    {
        if ($blog->thumbnail) {
            Storage::disk('public')->delete($blog->thumbnail);
        }

        return $this->repo->deleteBlog($blog);
    }

    public function show($id)
    {
        // Dùng findBlog từ repo, load đúng tên relationship
        $blog = $this->repo->findBlog($id);

        if (!$blog) {
            abort(404, 'Blog not found.');
        }

        return $blog->load(['blogCategory', 'user']);
    }

    public function getRelatedBlogs(int $blogId, int $limit = 4)
    {
        return $this->repo->getRelatedBlogs($blogId, $limit);
    }
}
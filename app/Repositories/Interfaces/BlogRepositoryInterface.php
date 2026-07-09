<?php

namespace App\Repositories\Interfaces;

interface BlogRepositoryInterface
{
    public function getList(array $filters = []);

    public function findBlog(int|string $id);

    public function createBlog(array $data);

    public function updateBlog($blog, array $data);

    public function deleteBlog($blog);

    public function incrementView($blog);

    public function getRelatedBlogs(int $blogId, int $limit = 4);
}
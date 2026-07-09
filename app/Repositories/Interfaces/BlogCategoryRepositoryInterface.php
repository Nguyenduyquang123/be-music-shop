<?php

namespace App\Repositories\Interfaces;

use App\Models\BlogCategory;

interface BlogCategoryRepositoryInterface
{
    public function getList(array $filters=[]);

    public function findById(int|string $id);

    public function createCategory(array $data);

    public function updateCategory(
        BlogCategory $category,
        array $data
    );

    public function deleteCategory(
        BlogCategory $category
    );
}
<?php

namespace App\Repositories\Interfaces;

interface CategoryRepositoryInterface extends BaseRepositoryInterface
{
    public function getList(array $filters = []);

    public function createCategory(array $data);

    public function updateCategory(int $id,array $data);

    public function deleteCategory(int $id);
}
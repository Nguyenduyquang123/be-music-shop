<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function getList(array $filters = [])
    {
        return $this->model
            ->when(isset($filters['keyword']), function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['keyword'] . '%');
            })
            ->latest()
            ->paginate(10);
    }

    public function createCategory(array $data)
    {
        return $this->model->create($data);
    }

    public function updateCategory(int $id, array $data)
    {
        $category = $this->findById($id);

        $category->update($data);

        return $category->fresh();
    }

    public function deleteCategory(int $id)
    {
        return $this->findById($id)->delete();
    }
}
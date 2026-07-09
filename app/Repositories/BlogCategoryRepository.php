<?php

namespace App\Repositories;

use App\Models\BlogCategory;
use App\Repositories\Interfaces\BlogCategoryRepositoryInterface;

class BlogCategoryRepository extends BaseRepository implements BlogCategoryRepositoryInterface
{
    public function __construct(
        BlogCategory $model
    ){
        parent::__construct($model);
    }

    public function getList(array $filters=[])
    {
        $query=$this->model;

        if(!empty($filters['keyword'])){

            $query->where(
                'name',
                'like',
                '%'.$filters['keyword'].'%'
            );

        }

        if(isset($filters['is_active'])){

            $query->where(
                'is_active',
                $filters['is_active']
            );

        }

        return $query
            ->latest()
            ->paginate(
                $filters['per_page']??10
            );
    }

    public function createCategory(array $data)
    {
        return $this->model->create($data);
    }

    public function updateCategory(
        BlogCategory $category,
        array $data
    ){

        $category->update($data);

        return $category->fresh();

    }

    public function deleteCategory(
        BlogCategory $category
    ){

        return $category->delete();

    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Repositories\Interfaces\BlogCategoryRepositoryInterface;

class BlogCategoryService
{
    public function __construct(
        private BlogCategoryRepositoryInterface $repository
    ){}

    public function index(array $filters=[])
    {
        return $this->repository
            ->getList($filters);
    }

    public function show($id)
    {
        return $this->repository
            ->findById($id);
    }

    public function store(array $data)
    {
        return DB::transaction(function() use($data){

            if(isset($data['image'])){

                $data['image']=$data['image']
                    ->store(
                        'blog-categories',
                        'public'
                    );

            }

            $data['slug']=Str::slug(
                $data['name']
            );

            return $this->repository
                ->createCategory($data);

        });
    }

    public function update($id,array $data)
    {
        return DB::transaction(function() use($id,$data){

            $category=$this->repository
                ->findById($id);

            if(isset($data['image'])){

                if($category->image){

                    Storage::disk('public')
                        ->delete($category->image);

                }

                $data['image']=$data['image']
                    ->store(
                        'blog-categories',
                        'public'
                    );

            }

            $data['slug']=Str::slug(
                $data['name']
            );

            return $this->repository
                ->updateCategory(
                    $category,
                    $data
                );

        });
    }

    public function destroy($id)
    {
        return DB::transaction(function() use($id){

            $category=$this->repository
                ->findById($id);

            if($category->image){

                Storage::disk('public')
                    ->delete($category->image);

            }

            $this->repository
                ->deleteCategory($category);

        });
    }
}
<?php
namespace App\Services;

use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryService
{
    public function __construct(
        private CategoryRepositoryInterface $categoryRepository
    ) {}

    public function index(array $filters=[])
    {
        return $this->categoryRepository
            ->getList($filters);
    }

    public function store(array $data)
    {
    $data['slug']=Str::slug($data['name']);

    if(isset($data['image'])){

        $data['image']=$data['image']
            ->store('categories','public');

    }

    return $this->categoryRepository
        ->createCategory($data);
    }

    public function update($id,array $data)
  {
      $category=$this->categoryRepository
          ->findById($id);

      if(!$category){

          abort(404);

      }

      $data['slug']=Str::slug($data['name']);

      if(isset($data['image'])){

          if($category->image){

              Storage::disk('public')
                  ->delete($category->image);

          }

          $data['image']=$data['image']
              ->store('categories','public');

      }

      return $this->categoryRepository
          ->updateCategory($id,$data);
  }
  public function show($id)
{
    return $this->categoryRepository->findById($id);
}

    public function destroy($id)
    {
        return $this->categoryRepository
                ->deleteCategory($id);
    }
}


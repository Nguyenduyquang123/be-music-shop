<?php
namespace App\Repositories;

use App\Models\Brand;
use App\Repositories\Interfaces\BrandRepositoryInterface;

class BrandRepository extends BaseRepository implements BrandRepositoryInterface
{
    public function __construct(Brand $model)
    {
        parent::__construct($model);
    }

    public function getList(array $filters = [])
    {
        return $this->model->query()->paginate(10);
    }

    public function createBrand(array $data)
    {
        return $this->model->create($data);
    }

    public function updateBrand(int $id, array $data)
    {
        $brand = $this->model->findOrFail($id);
        $brand->update($data);
        return $brand;
    }

    public function deleteBrand(int $id)
    {
        return $this->model->destroy($id);
    }
}
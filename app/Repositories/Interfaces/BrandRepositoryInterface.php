<?php

namespace App\Repositories\Interfaces;

interface BrandRepositoryInterface extends BaseRepositoryInterface
{
    public function getList(array $filters = []);

    public function createBrand(array $data);

    public function updateBrand(int $id, array $data);

    public function deleteBrand(int $id);
}
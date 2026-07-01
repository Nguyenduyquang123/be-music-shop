<?php

namespace App\Repositories\Interfaces;

interface ProductSpecificationRepositoryInterface extends BaseRepositoryInterface
{
    public function createMany(int $productId,array $specifications);
}
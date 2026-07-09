<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function getList(array $filters = []);

    public function findProduct(int $id);

    public function createProduct(array $data);

    public function updateProduct(Product $product, array $data);

   public function getRelatedProducts(int $productId, int $limit = 4);
   
    public function deleteProduct(Product $product);

    public function incrementViewCount(Product $product);
}
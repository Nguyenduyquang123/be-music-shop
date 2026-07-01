<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function getList(array $filters = [])
    {
        $query = $this->model
            ->with([
                'category',
                'brand',
                'images',
                'specifications'
            ]);

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        switch ($filters['sort'] ?? 'latest') {

            case 'price_asc':
                $query->orderBy('price');
                break;

            case 'price_desc':
                $query->orderByDesc('price');
                break;

            case 'popular':
                $query->orderByDesc('view_count');
                break;

            default:
                $query->latest();
                break;
        }

        return $query->paginate($filters['per_page'] ?? 10);
    }

    public function findProduct(int $id)
    {
        return $this->model
            ->with([
                'category',
                'brand',
                'images',
                'specifications'
            ])
            ->find($id);
    }

    public function createProduct(array $data)
    {
        return $this->model->create($data);
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);

        return $product->fresh([
            'category',
            'brand',
            'images',
            'specifications'
        ]);
    }

    public function deleteProduct(Product $product)
    {
        return $product->delete();
    }

    public function incrementViewCount(Product $product)
    {
        $product->increment('view_count');
    }
}
<?php

namespace App\Repositories;

use App\Models\ProductInquiry;
use App\Repositories\Interfaces\ProductInquiryInterface;

class ProductInquiryRepository extends BaseRepository implements ProductInquiryInterface
{
    public function __construct(ProductInquiry $model)
    {
        parent::__construct($model);
    }

    public function getList(array $filters = [])
    {
        $query = $this->model->with('product');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['phone'])) {
            $query->where('phone', 'like', '%' . $filters['phone'] . '%');
        }

        return $query->latest()->paginate($filters['per_page'] ?? 10);
    }

    public function findById(string|int $id)
    {
        return $this->model
            ->with('product')
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(string|int $id, array $data)
    {
        $inquiry = $this->findById($id);

        $inquiry->update($data);

        return $inquiry->fresh('product');
    }

    public function delete(string|int $id)
    {
        return $this->findById($id)->delete();
    }
}
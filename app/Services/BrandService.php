<?php

namespace App\Services;

use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BrandService
{
    public function __construct(
        private BrandRepositoryInterface $brandRepository
    ) {}

    public function index(array $filters = [])
    {
        return $this->brandRepository
            ->getList($filters);
    }

    public function store(array $data)
    {
        $data['slug'] = Str::slug($data['name']);

        if (isset($data['logo'])) {

            $data['logo'] = $data['logo']
                ->store('brands', 'public');
        }

        return $this->brandRepository
            ->createBrand($data);
    }

    public function update($id, array $data)
    {
        $brand = $this->brandRepository
            ->findById($id);

        if (!$brand) {
            abort(404);
        }

        $data['slug'] = Str::slug($data['name']);

        if (isset($data['logo'])) {

            if ($brand->logo) {
                Storage::disk('public')
                    ->delete($brand->logo);
            }

            $data['logo'] = $data['logo']
                ->store('brands', 'public');
        }

        return $this->brandRepository
            ->updateBrand($id, $data);
    }

    public function show($id)
    {
        return $this->brandRepository
            ->findById($id);
    }

    public function destroy($id)
    {
        $brand = $this->brandRepository
            ->findById($id);

        if (!$brand) {
            abort(404);
        }

        if ($brand->logo) {
            Storage::disk('public')
                ->delete($brand->logo);
        }

        return $this->brandRepository
            ->deleteBrand($id);
    }
}
<?php
namespace App\Repositories;

use App\Models\Banner;
use App\Repositories\Interfaces\BannerRepositoryInterface;

class BannerRepository implements BannerRepositoryInterface
{
    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Banner::orderBy('sort_order')->get();
    }

    public function findOrFail(int $id)
    {
        return Banner::findOrFail($id);
    }

    public function create(array $data)
    {
        return Banner::create($data);
    }

    public function update($banner, array $data)
    {
        $banner->update($data);
        return $banner->fresh();
    }

    public function delete($banner): bool
    {
        return $banner->delete();
    }
}
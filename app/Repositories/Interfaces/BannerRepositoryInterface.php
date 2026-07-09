<?php
namespace App\Repositories\Interfaces;

interface BannerRepositoryInterface
{
    public function getAll(): \Illuminate\Database\Eloquent\Collection;
    public function findOrFail(int $id);
    public function create(array $data);
    public function update($banner, array $data);
    public function delete($banner): bool;
}
<?php
namespace App\Repositories\Interfaces;

use App\Models\AboutContent;

interface AboutContentRepositoryInterface extends BaseRepositoryInterface
{
    public function find(int $id): ?AboutContent;
    public function get();
    public function update(int $id,array $data);
}

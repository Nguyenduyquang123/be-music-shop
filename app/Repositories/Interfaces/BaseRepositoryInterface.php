<?php

namespace App\Repositories\Interfaces;

interface BaseRepositoryInterface
{
    public function getAll(array $columns = ['*']);

    public function paginate(int $perPage = 10);

    public function findById(int|string $id);

    public function create(array $data);

    public function update(int|string $id, array $data);

    public function delete(int|string $id);
}
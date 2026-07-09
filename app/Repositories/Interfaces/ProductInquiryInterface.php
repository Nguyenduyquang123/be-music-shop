<?php 
namespace App\Repositories\Interfaces; 

interface ProductInquiryInterface
{
    public function findById(string|int $id);

    public function create(array $data);

    public function update(string|int $id, array $data);

    public function delete(string|int $id);

    public function getList(array $filters = []);
}

<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);

    public function findByPhone(string $phone);

    public function updateLastLogin(int $id);

    public function changePassword(int $id, string $password);

    public function updateProfile(int $id, array $data);

     public function createUser(array $data);

     public function updateUser(int $id, array $data);
     
      public function deleteUser(int $id);

}
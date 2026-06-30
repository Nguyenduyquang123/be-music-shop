<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email)
    {
        return $this->model
            ->where('email', $email)
            ->first();
    }

    public function findByPhone(string $phone)
    {
        return $this->model
            ->where('phone', $phone)
            ->first();
    }

    public function updateLastLogin(int $id)
    {
        $user = $this->findById($id);

        if (!$user) {
            return null;
        }

        $user->update([
            'last_login_at' => now(),
        ]);

        return $user;
    }
    public function create(array $data)
    {
        return $this->model->create($data);
    }
    public function changePassword(int $id, string $password)
    {
        $user = $this->findById($id);

        if (!$user) {
            return false;
        }

        $user->update([
            'password' => Hash::make($password)
        ]);

        return true;
    }
    public function updateProfile(int $id, array $data)
    {
        $user = $this->findById($id);

        if (!$user) {
            return null;
        }

        $user->update($data);

        return $user->fresh();
    }
    public function createUser(array $data)
    {
        return $this->model->create($data);
    }

    public function updateUser(int $id, array $data)
    {
        $user = $this->findById($id);

        if (!$user) {
            return null;
        }

        $user->update($data);

        return $user->fresh();
    }

    public function deleteUser(int $id)
    {
        $user = $this->findById($id);

        if (!$user) {
            return false;
        }

        return $user->delete();
    }
}
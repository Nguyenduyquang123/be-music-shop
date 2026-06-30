<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {
    }

    public function index()
    {
        return $this->userRepository->paginate(10);
    }

    public function show($id)
    {
        return $this->userRepository->findById($id);
    }

    public function store(array $data)
    {
        if ($this->userRepository->findByEmail($data['email'])) {

            throw ValidationException::withMessages([
                'email' => ['Email đã tồn tại']
            ]);

        }

        $data['password'] = Hash::make($data['password']);

        return $this->userRepository->createUser($data);
    }

    public function update($id, array $data)
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            abort(404);
        }

        $email = $this->userRepository->findByEmail($data['email']);

        if ($email && $email->id != $id) {

            throw ValidationException::withMessages([
                'email' => ['Email đã tồn tại']
            ]);

        }

        if (!empty($data['password'])) {

            $data['password'] = Hash::make($data['password']);

        } else {

            unset($data['password']);

        }

        return $this->userRepository->updateUser($id, $data);
    }

    public function destroy($id)
    {
        return $this->userRepository->deleteUser($id);
    }
}
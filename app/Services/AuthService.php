<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {
    }

    public function login(array $data)
    {
        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['Email không tồn tại.'],
            ]);
        }

        if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['Sai mật khẩu.'],
            ]);
        }

        $token = $user->createToken('admin')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
    public function register(array $data)
    {
        $user = $this->userRepository->create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout($user)
    {
        $user->currentAccessToken()->delete();
    }
    public function me($user)
    {
        return $user;
    }
    public function changePassword(User $user, array $data): void
    {
        if (!Hash::check($data['current_password'], $user->password)) {

            throw ValidationException::withMessages([
                'current_password' => [
                    'Mật khẩu hiện tại không đúng.'
                ]
            ]);
        }

        $this->userRepository->changePassword(
            $user->id,
            $data['password']
        );
    }
    public function updateProfile(User $user, array $data)
    {
        return $this->userRepository->updateProfile(
            $user->id,
            $data
        );
    }
}
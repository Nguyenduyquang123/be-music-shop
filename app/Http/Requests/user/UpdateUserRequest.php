<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'full_name' => 'required|max:150',

            'email' => 'required|email',

            'phone' => 'required|max:15',

            'password' => 'nullable|min:6',

            'role' => 'required|in:admin,staff'

        ];
    }
}
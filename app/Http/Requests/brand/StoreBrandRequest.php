<?php
namespace App\Http\Requests\brand;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
  {
      return [

          'name' => 'required|max:150',

          'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp',

          'description' => 'nullable',

          'is_active' => 'boolean',

      ];
  }

}
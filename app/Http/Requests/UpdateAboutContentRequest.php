<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
         'hero_title' => 'nullable|string|max:255',
        'hero_subtitle' => 'nullable|string|max:500',
        'story_title' => 'nullable|string|max:255',
        'story_content' => 'nullable|string',
        'founded_year' => 'nullable|string|max:255',
        'location' => 'nullable|string|max:255',

        'stats' => 'nullable|array',
        'stats.*.label' => 'nullable|string',
        'stats.*.value' => 'nullable|string',
        'stats.*.suffix' => 'nullable|string',

        'features' => 'nullable|array',
        'features.*.title' => 'nullable|string',
        'features.*.desc' => 'nullable|string',

        'team' => 'nullable|array',
        'team.*.name' => 'nullable|string',
        'team.*.role' => 'nullable|string',
        'team.*.desc' => 'nullable|string',
        'team.*.avatar' => 'nullable|string',
        
        ];
    }
}

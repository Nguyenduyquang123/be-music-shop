<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutContent extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'story_title',
        'story_content',
        'founded_year',
        'location',
        'stats',
        'features',
        'team',
    ];

    protected $casts = [
        'stats' => 'array',
        'features' => 'array',
        'team' => 'array',
    ];
}
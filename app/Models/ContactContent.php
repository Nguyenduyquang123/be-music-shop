<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactContent extends Model
{
    protected $fillable = [
        'address',
        'phone',
        'email',
        'working_hours',
        'zalo_link',
        'facebook_link',
        'youtube_link',
        'map_embed',
    ];
}
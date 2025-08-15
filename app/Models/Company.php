<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'application_name',
        'tagline',
        'address',
        'city',
        'description',
        'phone',
        'email',
        'icon',
        'image',
        'google_maps',
        'facebook',
        'youtube',
        'instagram',
        'google_maps_embed',
        'about_us_content'
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name' => 'Dummy Company',
        'application_name' => 'Dummy App',
        'tagline' => 'The best dummy company for testing',
        'address' => '123 Dummy Street',
        'city' => 'Dummytown',
        'description' => 'This is a dummy company description used for testing purposes.',
        'phone' => '081234567890',
        'email' => 'dummy@example.com',
        'icon' => 'images/company/icon.png',
        'image' => 'images/company/image.png',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'note',
        'landing_page_displayed',
        'navigation_displayed',
        'index',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subcategories()
    {
        return $this->hasMany(Subcategory::class);
    }

    public function products()
    {
        return $this->hasManyThrough(
            Product::class,      // model akhir
            Subcategory::class,  // model perantara
            'category_id',       // FK di subcategories yang menunjuk ke categories
            'subcategory_id',    // FK di products yang menunjuk ke subcategories
            'id',                // PK di categories
            'id'                 // PK di subcategories
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'subcategory_id',
        'brand_id',
        'unit_id',
        'code',
        'name',
        'description',
        'original_price',
        'sale_price',
        'discounted_sale_price1',
        'discounted_sale_price2',
        'rating',
        'new_label',
        'featured_product',
        'index',
    ];

    protected $casts = [
        'original_price'            => 'decimal:0',   // atau :2
        'sale_price'                => 'decimal:0',   // atau :2
        'discounted_sale_price1'    => 'decimal:0',   // atau :2
        'discounted_sale_price2'    => 'decimal:0',   // atau :2
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class)->orderBy('index');
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class)->orderBy('index');
    }
}
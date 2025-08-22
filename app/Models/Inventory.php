<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'note',
        'quantity',
        'purchase_price',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:0', // rupiah tanpa desimal
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
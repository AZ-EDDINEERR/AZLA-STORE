<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'category', 'price', 'old_price', 'image', 'description',
        'sizes', 'badge', 'is_featured', 'is_new', 'in_stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'in_stock' => 'boolean',
        ];
    }
}

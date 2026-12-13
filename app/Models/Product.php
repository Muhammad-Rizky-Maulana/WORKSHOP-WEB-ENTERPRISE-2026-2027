<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'menu_section',
        'description',
        'price_hot',
        'price_cold',
        'price',
        'stock',
        'image',
        'status',
        'is_best_seller',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'price_hot' => 'decimal:2',
        'price_cold' => 'decimal:2',
        'is_best_seller' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
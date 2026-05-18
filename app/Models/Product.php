<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image_url',
        'category_id',
        'stock',
        'is_active',

    ];
    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean'
    ];
    // Товар может встречаться во многих заказах
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    // Связь с категорией
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Скоуп для активных товаров
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Форматированная цена
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, '.', ' ') . ' грн';
    }
}

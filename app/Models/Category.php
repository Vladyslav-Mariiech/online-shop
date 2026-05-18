<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image_url',
    ];

    // Одна категория имеет много товаров
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    // Для получения активных товаров
    public function activeProducts()
    {
        return $this->hasMany(Product::class);
    }

    // Метод для получения URL категории
    public function getUrlAttribute()
    {
        return route('categories.show', $this->id);
    }
}

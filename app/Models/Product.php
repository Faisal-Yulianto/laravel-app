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
        'image_url',
        'price',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(productVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }


    public function scopeCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', '%' . $search . '%');
    }

    public function scopeMinPrice($query, $minPrice)
    {
        if (is_numeric($minPrice)) {
            return $query->where('price', '>=', $minPrice);
        }
        return $query;
    }

    public function scopeMaxPrice($query, $maxPrice)
    {
        if (is_numeric($maxPrice)) {
            return $query->where('price', '<=', $maxPrice);
        }
        return $query;
    }

    public function scopeSortBy($query, $sort)
    {
        return $query
            ->when($sort === 'name_asc', fn($q) => $q->orderBy('name', 'asc'))
            ->when($sort === 'name_desc', fn($q) => $q->orderBy('name', 'desc'))
            ->when($sort === 'price_asc', fn($q) => $q->orderBy('price', 'asc'))
            ->when($sort === 'price_desc', fn($q) => $q->orderBy('price', 'desc'))
            ->when(!$sort, fn($q) => $q->orderBy('id', 'asc')); 
    }
}

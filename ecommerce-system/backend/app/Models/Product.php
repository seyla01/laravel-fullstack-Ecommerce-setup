<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'olfactory_family_id',
        'name',
        'description',
        'price',
        'original_price',
        'stock',
        'image',
        'intensity',
        'volume',
        'story',
        'notes',
        'concentration',
        'longevity',
        'sillage',
        'is_limited_edition',
        'is_bestseller',
        'is_new_arrival',
        'gender',
        'season',
    ];

    protected $casts = [
        'notes' => 'array',
        'is_limited_edition' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new_arrival' => 'boolean',
        'longevity' => 'integer',
        'sillage' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function olfactoryFamily()
    {
        return $this->belongsTo(OlfactoryFamily::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeBestsellers($query)
    {
        return $query->where('is_bestseller', true);
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_new_arrival', true);
    }

    public function scopeLimitedEdition($query)
    {
        return $query->where('is_limited_edition', true);
    }

    public function scopeByIntensity($query, $intensity)
    {
        return $query->where('intensity', $intensity);
    }

    public function scopeByOlfactoryFamily($query, $familyId)
    {
        return $query->where('olfactory_family_id', $familyId);
    }
}

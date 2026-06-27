<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku', 'name', 'slug', 'product_category_id', 'description',
        'short_description', 'price', 'original_price', 'cost_price',
        'stock_quantity', 'weight_kg', 'dimensions_cm',
        'is_featured', 'is_active', 'is_on_sale', 'views_count',
        'shopee_url', 'tiktok_shop_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_on_sale' => 'boolean',
        'weight_kg' => 'decimal:2',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOnSale($query)
    {
        return $query->where('is_on_sale', true);
    }

    // Accessors
    public function getDiscountPercentageAttribute()
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return 0;
        }

        return round(((($this->original_price - $this->price) / $this->original_price) * 100));
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images()->where('is_primary', true)->first() ?? $this->images()->first();
    }

    // Helper Methods
    public function isInStock()
    {
        return $this->stock_quantity > 0 || $this->variants()->sum('stock_quantity') > 0;
    }
}

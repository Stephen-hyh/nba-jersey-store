<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jersey extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'team_id',
        'player_id',
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'edition',
        'season',
        'brand',
        'sku',
        'stock_quantity',
        'is_featured',
        'is_active',
        'view_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the team that the jersey belongs to.
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get the player that the jersey belongs to.
     */
    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    /**
     * Get the images for the jersey.
     */
    public function images()
    {
        return $this->hasMany(JerseyImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary image for the jersey.
     */
    public function primaryImage()
    {
        return $this->hasOne(JerseyImage::class)->where('is_primary', true);
    }

    /**
     * Get the sizes for the jersey.
     */
    public function sizes()
    {
        return $this->hasMany(JerseySize::class);
    }

    /**
     * Get the categories for the jersey.
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Get the reviews for the jersey.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the wishlists that contain this jersey.
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Get the order items for this jersey.
     */
    public function orderItems()
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }

    /**
     * Scope a query to only include active jerseys.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include featured jerseys.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to only include in-stock jerseys.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    /**
     * Check if jersey is on sale.
     */
    public function isOnSale()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * Get the display price (sale price if available, otherwise regular price).
     */
    public function getDisplayPriceAttribute()
    {
        return $this->isOnSale() ? $this->sale_price : $this->price;
    }

    /**
     * Get the discount percentage.
     */
    public function getDiscountPercentageAttribute()
    {
        if (!$this->isOnSale()) {
            return 0;
        }
        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    /**
     * Increment view count.
     */
    public function incrementViewCount()
    {
        $this->increment('view_count');
    }
}

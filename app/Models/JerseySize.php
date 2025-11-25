<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JerseySize extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'jersey_id',
        'size',
        'stock_quantity',
    ];

    /**
     * Get the jersey that owns the size.
     */
    public function jersey()
    {
        return $this->belongsTo(Jersey::class);
    }

    /**
     * Check if size is in stock.
     */
    public function isInStock()
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Scope a query to only include in-stock sizes.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }
}

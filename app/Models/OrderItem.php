<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'jersey_id',
        'jersey_name',
        'size',
        'quantity',
        'unit_price',
        'subtotal',
        'price', // Alias for unit_price
        'total', // Alias for subtotal
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Get the order that owns the order item.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the jersey for the order item.
     */
    public function jersey()
    {
        return $this->belongsTo(Jersey::class);
    }

    /**
     * Accessor for price (alias for unit_price).
     */
    public function getPriceAttribute()
    {
        return $this->unit_price;
    }

    /**
     * Accessor for total (alias for subtotal).
     */
    public function getTotalAttribute()
    {
        return $this->subtotal;
    }

    /**
     * Mutator for price (sets unit_price).
     */
    public function setPriceAttribute($value)
    {
        $this->attributes['unit_price'] = $value;
    }

    /**
     * Mutator for total (sets subtotal).
     */
    public function setTotalAttribute($value)
    {
        $this->attributes['subtotal'] = $value;
    }
}

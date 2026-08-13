<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dress extends Model
{
    use HasFactory, SoftDeletes; // Added SoftDeletes to match migration

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'size',
        'color',
        'quantity',
        'gender',
        'discount',
        'rental_price',
        'image',
        'detail_image1',
        'detail_image2',
        'status'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'dress_id');
    }

    // Accessors
    /**
     * Get price after discount
     * Usage: $dress->final_price
     */
    public function getFinalPriceAttribute()
    {
        return $this->rental_price - ($this->discount ?? 0);
    }

    /**
     * Check if specifically available
     */
    public function getIsAvailableAttribute()
    {
        return $this->status === 'available' && $this->quantity > 0;
    }

    // Scopes
    public function scopeMen($query)
    {
        return $query->where('gender', 'male');
    }

    public function scopeWomen($query)
    {
        return $query->where('gender', 'female');
    }
  /**
 * Calculate the true discount percentage
 * Usage: {{ $dress->discount_percentage }}%
 */
public function getDiscountPercentageAttribute()
{
    // Check if price is greater than 0 to avoid "Division by Zero" error
    if ($this->rental_price > 0 && $this->discount > 0) {
        // Corrected Math: (Discount / Price) * 100
        return round(($this->discount / $this->rental_price) * 100);
    }

    return 0;
}
}


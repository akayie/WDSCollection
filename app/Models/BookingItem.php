<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'item_id',
        'item_type', // Stores the Model Class (e.g., App\Models\Dress)
        'qty',
        'price'
    ];

    /**
     * Get the parent itemable model (Dress or Package).
     */
    public function itemable()
    {
        // This links 'item_id' and 'item_type' to the correct model automatically
        return $this->morphTo(__FUNCTION__, 'item_type', 'item_id');
    }

    /**
     * Link back to the main booking.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'dress_id',
    'package_id',
    'customer_name',
    'customer_email', // <-- ADD THIS LINE
    'customer_phone',
    'booking_date',
    'return_date',
    'pickup_date',
    'total_amount',
    'deposit_amount',
    'transaction_id',
    'status',
    'payment_receipt',
    'note'
];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
protected $casts = [
    'booking_date' => 'date',
    'return_date'  => 'date',
    'created_at'   => 'datetime',
];
    public function dress()
    {
        return $this->belongsTo(Dress::class, 'dress_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function getFormattedAmountAttribute()
{
    return number_format($this->total_amount) . ' MMK';
}

/**
 * Get a Bootstrap badge class based on status
 */
public function getStatusBadgeAttribute()
{
    return match($this->status) {
        'pending'   => 'bg-warning text-dark',
        'confirmed' => 'bg-primary',
        'picked_up' => 'bg-info',
        'returned', 'completed' => 'bg-success',
        'cancelled' => 'bg-danger',
        default     => 'bg-secondary',
    };
}
}

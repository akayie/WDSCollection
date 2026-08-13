<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', // Add this!
        'name',
        'description',
        'price',
        'discount',
        'qty',
        'image1',
        'image2',
        'image3',
        'image4',
        'image5',
        'status'
    ];

    /**
     * Relationship: A package belongs to a Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    /**
     * Relationship: One package can be part of many bookings.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'package_id');
    }

    /**
     * Accessor: Calculate actual price after discount.
     * Use it in Blade like: {{ $package->final_price }}
     */
    public function getFinalPriceAttribute()
    {
        // အကယ်၍ discount ကို % (ရာခိုင်နှုန်း) နဲ့ တွက်ချင်ရင် အောက်ပါ logic ကို သုံးပါ
        if ($this->discount > 0) {
            // ရာခိုင်နှုန်းဖြင့် နှုတ်ခြင်း (ဥပမာ- 10%)
            $discountAmount = ($this->discount / 100) * $this->price;
            return $this->price - $discountAmount;
        }

        return $this->price;
    }

    /**
     * Accessor: လျှော့ပေးလိုက်သော ငွေပမာဏ သီးသန့်ကို သိလိုလျှင်
     */
    public function getDiscountPercentageAttribute()
{
    // Check if price is greater than 0 to avoid "Division by Zero" error
    if ($this->price > 0 && $this->discount > 0) {
        // Corrected Math: (Discount / Price) * 100
        return round(($this->discount / $this->price) * 100);
    }

    return 0;
}

}

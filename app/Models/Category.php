<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes; // တစ်ကြောင်းတည်း ရေးလို့ရပါတယ်

    protected $table = 'categories';
    protected $fillable = [
        'name',
        'image'
    ];

    // Category တစ်ခုအောက်မှာ Dress တွေ အများကြီးရှိနိုင်တဲ့ relationship
    public function dresses()
    {
        return $this->hasMany(Dress::class);
    }
    public function packages()
    {
        return $this->hasMany(Package::class, 'category_id');
    }
}

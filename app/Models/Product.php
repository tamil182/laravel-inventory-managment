<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'image',
        'model',
    ];

    // 🔗 One product can appear in many orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'product_id');
    }
}

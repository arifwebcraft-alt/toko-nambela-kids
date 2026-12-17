<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
   protected $fillable = [
    'category_id', 'name', 'slug', 'description',
    'price', 'cost_price', 'stock', 'sizes',
    'image', 'image_2', 'image_3'
];

    public function category() { return $this->belongsTo(Category::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}

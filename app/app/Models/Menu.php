<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Review;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
        'status'
    ];

  
public function category()
{
    return $this->belongsTo(Category::class);
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

public function reviews()
{
    return $this->hasMany(Review::class);
}
}

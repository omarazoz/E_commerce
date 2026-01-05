<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'category_id',
        'image_path',
    ];


    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class , 'category_id');
    }

    public function Cart()
    {
        return $this->hasMany(Cart::class);
    }

    public function images()
    {
        return $this->hasMany(Product_photo::class, 'product_id');
    }

}

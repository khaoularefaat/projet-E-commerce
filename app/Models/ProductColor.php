<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{
    protected $fillable = ['product_id','name','code'];

    

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class, 'color_id');
    }
   
    public function sizes()
    {
        return $this->hasMany(ProductSize::class, 'color_id'); 
    }
    public function items()
    {
    return $this->hasMany(OrderItem::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = ['categorie_id','user_id','name','price','stock','description','has_colors'];

    public function colors() {
        return $this->hasMany(ProductColor::class);
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
    public function reviews(){
    return $this->hasMany(Review::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class);
    }
    public function sizes()
{
    return $this->hasMany(ProductSize::class);
}
public function items()
{
    return $this->hasMany(OrderItem::class);
}

public function category()
    {
        return $this->belongsTo(Category::class,'categorie_id');
    }
public function inquiries()
{
    return $this->hasMany(ProductInquiry::class);
}

}

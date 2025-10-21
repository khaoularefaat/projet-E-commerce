<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [ 'order_id','product_id','color_id','quantity','size','total'];
    public function product() {
        return $this->belongsTo(Product::class);
    }
    public function color() {
        return $this->belongsTo(ProductColor::class, 'color_id');
    }
    public function order() {
        return $this->belongsTo(Order::class, 'order_id');
    }
}

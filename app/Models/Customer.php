<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['user_id','first_name','last_name','email','phone','company','address','apartment','city','postcode','country','zone',];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
     
}

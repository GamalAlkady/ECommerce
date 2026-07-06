<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    use HasFactory;
    protected $fillable=['phone','addresses','postal_code','user_id','country_id'];

    protected $casts=[
      'addresses'=>AsArrayObject::class
    ];

    public function phone():Attribute{
        return Attribute::get(function ($value){return $this->country_id.$value;});
    }
//    protected function addresses(): Attribute
//    {
//        return Attribute::make(
//            get: fn ($value) => json_decode($value, true),
//            set: fn ($value) => json_encode($value),
//        );
//    }
}

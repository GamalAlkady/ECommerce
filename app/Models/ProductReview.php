<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $fillable=['user_id','product_id','rate','review','status','created_at'];

//    protected function created_at():Attribute{
//        return Attribute::make(
//            get: fn($value) => Carbon::parse($value)->translatedFormat('l j F Y')
//        );
//    }
    public function createdAt()
    {
        return  \Carbon\Carbon::parse($this->created_at)->translatedFormat('l j F Y');
    }
    public function user_info(){
        return $this->hasOne('App\User','id','user_id');
    }

    public static function getAllReview(){
        return ProductReview::with('user_info')->paginate(10);
    }
    public static function getAllUserReview(){
        return ProductReview::where('user_id',auth()->user()->id)->with('user_info')->paginate(10);
    }

    public function product(){
        return $this->hasOne(Product::class,'id','product_id');
    }

}

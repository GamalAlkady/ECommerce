<?php

namespace App\Models;

use App\Models\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Builder
 */
class Currency extends Model
{
//    use HasUuids;
    public $timestamps=false;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable=['code','name','active','base'];


    protected static function booted()
    {
        static::addGlobalScope('orderBy',function (Builder $builder){
            $builder->orderByDesc('base');
        });
    }

    /**
     * ////////////////////////////////////////////////////////////// Attributes
     */
    protected function code(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper($value)
        );
    }

    /**
     * ////////////////////////////////////////////////////////////// Static Function
     */
    public static function getBase(){
        return self::firstWhere('base',1);
    }

    public function shipping(){
        return $this->hasOne(Shipping::class);
    }

//    public function coupon(){
//        return $this->hasOne(Coupon::class);
//    }
}

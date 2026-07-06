<?php

namespace App\Repositories\Coupon;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;


class CouponRepository extends BaseRepository implements ICouponRepository
{

    public function __construct(\App\Models\Coupon $model)
    {
        parent::__construct($model);
    }

}

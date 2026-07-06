<?php

namespace App\Repositories\Shipping;

use App\Models\Shipping;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;


class ShippingRepository extends BaseRepository implements IShippingRepository
{

    public function __construct(Shipping $model)
    {
        parent::__construct($model);
    }
}

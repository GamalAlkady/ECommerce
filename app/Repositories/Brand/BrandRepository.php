<?php

namespace App\Repositories\Brand;

use App\Models\Brand;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;


class BrandRepository extends BaseRepository implements IBrandRepository
{

    public function __construct(Brand $model)
    {
        parent::__construct($model);
    }
}

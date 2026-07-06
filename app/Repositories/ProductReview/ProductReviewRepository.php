<?php

namespace App\Repositories\ProductReview;


use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class ProductReviewRepository extends BaseRepository implements IProductReviewRepository
{

    public function __construct(\App\Models\ProductReview $model)
    {
        parent::__construct($model);
    }

}

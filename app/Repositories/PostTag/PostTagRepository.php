<?php

namespace App\Repositories\PostTag;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class PostTagRepository extends BaseRepository implements IPostTagRepository
{

    public function __construct(\App\Models\PostTag $model)
    {
        parent::__construct($model);
    }

}

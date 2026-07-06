<?php

namespace App\Repositories\PostCategory;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class PostCategoryRepository extends BaseRepository implements IPostCategoryRepository
{

    public function __construct(\App\Models\PostCategory $model)
    {
        parent::__construct($model);
    }
}

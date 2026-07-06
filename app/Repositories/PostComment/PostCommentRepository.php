<?php

namespace App\Repositories\PostComment;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class PostCommentRepository extends BaseRepository
{

    public function __construct(\App\Models\PostComment $model)
    {
        parent::__construct($model);
    }

}

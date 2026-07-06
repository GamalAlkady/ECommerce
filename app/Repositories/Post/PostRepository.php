<?php

namespace App\Repositories\Post;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class PostRepository extends BaseRepository implements IPostRepository
{
    public function __construct(\App\Models\Post $model)
    {
        parent::__construct($model);
    }
}

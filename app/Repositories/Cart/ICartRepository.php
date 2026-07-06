<?php

namespace App\Repositories\Cart;

use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;

interface ICartRepository extends IBaseRepository
{
    public function update(Model $model, array $data): array;
}

<?php

namespace App\Repositories\Order;

use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;

interface IOrderRepository extends IBaseRepository
{
    public function update(Model $model, array $data): array;
}

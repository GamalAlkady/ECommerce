<?php

namespace App\Repositories\Currency;

use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;

interface ICurrencyRepository extends IBaseRepository
{
    public function update(Model $model, array $data): array;

    public function getArray();
}

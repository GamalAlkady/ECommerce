<?php

namespace App\Repositories\Banner;

use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;

interface IBannerRepository extends IBaseRepository
{
    public function update(Model $model, array $data): array;

}

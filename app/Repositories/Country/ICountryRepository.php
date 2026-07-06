<?php

namespace App\Repositories\Country;

use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;

interface ICountryRepository extends IBaseRepository
{

    public function getArray();
}

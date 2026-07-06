<?php

namespace App\Repositories\Country;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Model;


class CountryRepository extends BaseRepository implements ICountryRepository
{

    public function __construct(\App\Models\Country $model)
    {
        parent::__construct($model,null);
    }

    public function getArray($column='name',$key='id'): array
    {
        return $this->pluck($column,$key);
    }
}

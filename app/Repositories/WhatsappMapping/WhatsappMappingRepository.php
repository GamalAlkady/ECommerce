<?php

namespace App\Repositories\WhatsappMapping;

use App\Repositories\BaseRepository\BaseRepository;


class WhatsappMappingRepository extends BaseRepository implements IWhatsappMappingRepository
{

    public function __construct(\App\Models\WhatsappTemplatesMapping $model)
    {
        parent::__construct($model,'active',1);
    }

    public function getWithBaseTemplate($where)
    {
       return $this->builder->where($where)->with('templates')->first();
    }

    public function getByCategory($category)
    {
        return $this->builder->where('category',$category)->get();
    }
}

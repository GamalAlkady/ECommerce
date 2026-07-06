<?php

namespace App\Repositories\Whatsapp;

use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Support\Facades\DB;


class WhatsappRepository extends BaseRepository implements IWhatsappRepository
{

    public function __construct(\App\Models\WhatsappTemplate $model)
    {
        parent::__construct($model,null);
    }

    public function getTemplateWithMapping($where)
    {
        $templates = $this->builder->selection();
//        dd($this->builder->get());
        $templates->withWhereHas('template_map', function ($builder) use ($where) {
            $builder->where($where);
//                $builder->select('template_id','send_to');
        });
        return $templates->get();

//        return DB::table('whatsapp_templates')
//            ->join('whatsapp_templates_mappings','whatsapp_templates.id','=','whatsapp_templates_mappings.template_id')
//            ->where($where)
//            ->first();
    }
}

<?php

namespace App\Repositories\Whatsapp;

use App\Repositories\BaseRepository\IBaseRepository;

interface IWhatsappRepository extends IBaseRepository
{
    function getTemplateWithMapping($where);
}

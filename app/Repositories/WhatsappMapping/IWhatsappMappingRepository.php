<?php

namespace App\Repositories\WhatsappMapping;

use App\Repositories\BaseRepository\IBaseRepository;

interface IWhatsappMappingRepository extends IBaseRepository
{
    function getWithBaseTemplate($where);
    function getByCategory($category);
}

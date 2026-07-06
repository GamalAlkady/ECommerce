<?php

namespace App\Repositories\User;

use App\Repositories\BaseRepository\IBaseRepository;

interface IUserRepository extends IBaseRepository
{
    function saveInfo($data);
}

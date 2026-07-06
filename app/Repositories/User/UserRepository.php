<?php

namespace App\Repositories\User;
use App\Models\UserInfo;
use App\Repositories\BaseRepository\BaseRepository;
use App\User;

class UserRepository extends BaseRepository implements IUserRepository {

    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function saveInfo($user_info)
    {
        auth()->user()->userInfo()->updateOrCreate(['user_id'=>auth()->id()],$user_info);
    }
}

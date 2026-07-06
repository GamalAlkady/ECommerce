<?php

namespace App\Repositories\Auth;

use Illuminate\Http\JsonResponse;

interface IAuthRepository
{
    public function login(array $data): JsonResponse;

    public function register(array $data): JsonResponse;

}

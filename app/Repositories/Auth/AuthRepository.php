<?php

namespace App\Repositories\Auth;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\GeneralTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class AuthRepository implements IAuthRepository {

    use GeneralTrait;

    public function login(array $data): JsonResponse
    {
        $user=User::withoutGlobalScopes()->firstWhere(['email'=>$data['email']]);
        if (!$user){
            throw new \Exception("Sorry, user does not exist.", ResponseAlias::HTTP_NOT_FOUND);
        }

        if (!$this->isValidPassword($data['password'],$user->getAuthPassword())){
            throw new \Exception("Sorry, Password does not match.", ResponseAlias::HTTP_UNAUTHORIZED);
        }

        $token=$user->createToken("authToken");
        return (new UserResource($user))->additional(['access_token'=>$token->plainTextToken])->ok('login');
    }

    public function register(array $data): JsonResponse
    {
        $user=User::create($this->prepareDataForRegister($data));
        if (!$user){
            throw new \Exception("Sorry, user does not registered, Please try again", ResponseAlias::HTTP_NOT_FOUND);
        }

        $token=$user->createToken("authToken");
        return (new UserResource($user))->additional(['access_token'=>$token->plainTextToken])->ok('User Created');
    }

    public function isValidPassword(string $password,string $hashed_password): bool
    {
        return Hash::check($password,$hashed_password);
    }

    public function prepareDataForRegister(array $data): array
    {
        return[
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>$data['password'],
        ];
    }
}

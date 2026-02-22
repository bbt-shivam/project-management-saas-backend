<?php

namespace App\Services\Core\Auth;

use App\Repositories\Contracts\Core\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class LoginService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected UserRepositoryInterface $repo
    )
    { }

    public function login(array $credentials){
        $user = $this->repo->findByEmail($credentials['email']);

        if(!$user || !Hash::check($credentials['password'], $user->password)){
            throw new \Exception('Invalid credentials');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];

    }
}

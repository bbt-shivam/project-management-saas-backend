<?php

namespace App\Repositories\Eloquent\Core\Auth;

use App\Models\User;
use App\Repositories\Contracts\Core\Auth\AuthRepositoryInterface;

class AuthRepository implements AuthRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createUser(array $data): User
    {
        return User::create($data);
    }
}

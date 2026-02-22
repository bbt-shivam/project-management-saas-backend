<?php

namespace App\Repositories\Eloquent\Core;

use App\Models\User;
use App\Repositories\Contracts\Core\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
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

    public function findByEmail(string $email)
    {
        return User::where('email',$email)->first();
    }

    public function findWithRelations(int $id, array $relations){
        return User::with($relations)->find($id);
    }
}

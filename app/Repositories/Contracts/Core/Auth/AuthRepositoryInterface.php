<?php

namespace App\Repositories\Contracts\Core\Auth;

interface AuthRepositoryInterface
{
    public function createUser(array $data);
}

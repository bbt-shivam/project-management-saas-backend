<?php

namespace App\Repositories\Contracts\Core;

interface UserRepositoryInterface
{
    public function createUser(array $data);
    
    public function findByEmail(string $email);

    public function findWithRelations(int $id, array $ralations);
}

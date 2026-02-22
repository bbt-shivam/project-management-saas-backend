<?php

namespace App\Services\Core\Auth;

use App\Repositories\Contracts\Core\UserRepositoryInterface;
use App\Services\Core\Tenant\TenantService;
use Illuminate\Support\Facades\Hash;

class RegistrationService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected TenantService $tenantService,
        protected UserRepositoryInterface $repo
    )
    {}

    public function register(array $data){
        $tenant = $this->tenantService->createTenant($data['company']);
        return $this->repo->createUser([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'tenant_id' => $tenant->id 
        ]);
    }
}

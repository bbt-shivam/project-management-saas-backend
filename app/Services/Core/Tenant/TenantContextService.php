<?php

namespace App\Services\Core\Tenant;

use App\Models\Tenant\Tenant;

class TenantContextService
{
    
    protected ?Tenant $tenant = null;
    
    public function __construct()
    {
        //
    }

    public function setTenant(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function getTenant(): Tenant
    {
        return $this->tenant;
    }

    public function getTenantId(): ?int 
    {
        return $this->tenant?->id;
    }
}

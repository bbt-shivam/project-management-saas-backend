<?php

namespace App\Services\Core\Tenant;

use App\Models\Tenant\Tenant;
use Illuminate\Support\Str;

class TenantService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createTenant(string $name): Tenant
    {
        return Tenant::create([
            'name' => $name,
            'api_key' => Str::uuid()
        ]);
    }
}

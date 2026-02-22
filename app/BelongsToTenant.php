<?php
namespace App;

use App\Models\Scopes\TenantScope;
use App\Services\Core\Tenant\TenantContextService;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $tenant = app(TenantContextService::class)->getTenant();

            if ($tenant && empty($model->tenant_id)) {
                $model->tenant_id = $tenant->id;
            }
        });
    }
}
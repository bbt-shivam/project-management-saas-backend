<?php
namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Services\Core\Tenant\TenantContextService;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $tenant = app(TenantContextService::class)->getTenant();

        if ($tenant) {
            $builder->where('tenant_id', $tenant->id);
        }
    }
}
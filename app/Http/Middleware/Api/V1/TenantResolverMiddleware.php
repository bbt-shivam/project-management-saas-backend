<?php

namespace App\Http\Middleware\Api\V1;

use App\Services\Core\Tenant\TenantContextService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantResolverMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if(!$user){
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        $tenant = $user->tanant;
        if(!$tenant){
            return response()->json([
                'message' => 'Tenant Not found'
            ], 404);
        }

        app(TenantContextService::class)->setTenant($tenant);

        return $next($request);
    }
}

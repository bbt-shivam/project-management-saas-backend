<?php

namespace App\Http\Controllers\Api\V1\Core\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Core\Auth\RegistrationRequest;
use App\Services\Core\Auth\RegistrationService;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $request, RegistrationService $service)
    {
        $user = $service->register($request->validated());

        return response()->json([
            'message' => 'Tenant registered successfully',
            'user' => $user
        ]);
    }
}

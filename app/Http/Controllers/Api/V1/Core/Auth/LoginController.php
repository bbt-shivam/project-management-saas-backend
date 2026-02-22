<?php

namespace App\Http\Controllers\Api\V1\Core\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Core\Auth\LoginRequest;
use App\Services\Core\Auth\LoginService;
use Illuminate\Http\Request;

class LoginController extends Controller
{

    public function __construct(protected readonly LoginService $service){}

    public function store(LoginRequest $request){
        try {
            $data = $this->service->login($request->validated());

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $data['user'],
                    'token' => $data['token']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }   
}

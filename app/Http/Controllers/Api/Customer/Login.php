<?php

namespace App\Http\Controllers\Api\Customer;

use \Illuminate\Http\JsonResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Domain\Auth\DTO\RegisterData;
use App\Http\Requests\RegisterRequest;
use App\Domain\Auth\Services\AuthService;

class Login extends Controller
{
    /**
     * @var AuthService
     */
    protected $auth;

    /**
     * Constructor
     * 
     * @param AuthService $auth
     */
    public function __construct(AuthService $auth) {
        $this->auth = $auth;
    }

    /**
     * @param RegisterRequest $request
     * @return JsonResponse 
     */
    public function createUser(RegisterRequest $request)
    {
        $user = $this->auth->register(
            new RegisterData(...$request->only(['name','email','password']))
        );

        auth()->login($user);
        $request->session()->regenerate();

        return response()->json(['message' => 'Registro exitoso'], 201);
    }

    /**
     * @param LoginRequest $request
     * @return JsonResponse 
     */
    public function validateLogin(LoginRequest $request)
    {
        $res = $this->auth->login(
            $request->email,
            $request->password,
            $request->boolean('remember')
        );

        $status = $res->ok ? 200 : 422;
        return response()->json(['message' => $res->message], $status);
    }
}
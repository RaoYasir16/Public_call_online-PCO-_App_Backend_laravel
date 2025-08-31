<?php

namespace App\Http\Controllers\API\Auth;

use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Requests\API\Auth\SocialLoginRequest;
use App\Services\UserService;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * Constructor
     *
     * @param UserService $service
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * Login
     *
     * @unauthenticated
     * @param LoginRequest $request
     * @return JsonResponse
     * @throws AuthenticationException
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $data['token'] = $this->service->attemptLogin($request->validated());
        return $this->returnJsonResponse(
            "Login successful",
            $data
        );
    }

    /**
     * Social Login
     *
     * @unauthenticated
     * @throws GuzzleException
     * @throws Exception
     */
    public function socialLogin(SocialLoginRequest $request): JsonResponse
    {
        try {
            $responseData['token'] = $this->service->socialLogin($request->validated());
        } catch (Exception $e) {
            dd($e);
        }
        return $this->returnJsonResponse('Login successful', $responseData);
    }

    /**
     * Logout
     *
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        // Revoke all tokens
        $request->user()?->tokens()->delete();

        return $this->returnJsonResponse('Successfully Logged Out');
    }

    /**
     * Register
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['user_type'] = UserTypeEnum::CUSTOMER;
        $validatedData['status'] = UserStatus::ACTIVE;
        $this->service->create($validatedData);
        $data['token'] = $this->service->attemptLogin($request->validated());
        return $this->returnJsonResponse(
            "Registered successful",
            $data
        );
    }
}

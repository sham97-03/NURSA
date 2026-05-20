<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use App\Http\Requests\Auth\ChangePasswordRequest;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function login(LoginRequest $request) {

        $data = $this->authService
            ->login(
                $request->validated()
            );

        if (
            isset($data['success']) &&
            $data['success'] === false
        ) {

            return $this->errorResponse(
                $data['message'],
                $data['status']
            );

        }

        return $this->successResponse(
            $data,
            'Login successful'
        );

    }

    public function logout(){
            $this->authService->logout();

            return $this->successResponse(
                null,
                'Logged out successfully'
            );
        }
   public function changePassword(ChangePasswordRequest $request) {

            $data = $this->authService
                ->changePassword(
                    request()->user(),
                    $request->validated()
                );

            if (
                isset($data['success']) &&
                $data['success'] === false
            ) {

                return $this->errorResponse(
                    $data['message'],
                    $data['status']
                );

            }

            return $this->successResponse(
                null,
                'Password changed successfully'
            );

}
}

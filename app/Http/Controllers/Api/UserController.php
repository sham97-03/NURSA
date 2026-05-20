<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreEmployeeRequest;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function storeEmployee(StoreEmployeeRequest $request) {

    $data = $this->userService
        ->storeEmployee(
            $request->validated()
        );

    return $this->successResponse(
        $data,
        'Employee created successfully',
        201
    );

}
}

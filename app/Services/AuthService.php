<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(array $data)
    {
        if (!Auth::attempt($data)) {

           return [
            'success' => false,
            'message' => 'Invalid credentials',
            'status' => 401
        ];
        }

        $user = User::query()
            ->with('roles.permissions')
            ->find(Auth::id());

        $user->update([
            'last_login_at' => now()
        ]);

        $token = $user
            ->createToken('api-token')
            ->plainTextToken;

        return [

            'token' => $token,

            'user' => $user,

            'roles' => $user->getRoleNames(),

            'permissions' =>
                $user->getAllPermissions()

        ];
    }

    public function logout()
    {
        request()
            ->user()
            ->currentAccessToken()
            ->delete();

        return [];
    }
    public function changePassword($user,array $data) {

        if (!Hash::check(
            $data['current_password'],
            $user->password
        )) {

            return [
            'success' => false,
            'message' =>'Current password is incorrect',
            'status' => 422
        ];
        }

        $user->update([

            'password' => Hash::make(
                $data['new_password']
            ),

            'must_change_password' => false

        ]);

        return [];
        }
}

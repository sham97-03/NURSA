<?php

namespace App\Services;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\JobTitle;

class UserService
{
    public function storeEmployee(array $data)
    {
        return DB::transaction(function () use ($data) {

            $temporaryPassword = Str::random(10);

            $user = User::create([

                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,

                'password' => Hash::make(
                    $temporaryPassword
                ),

                'must_change_password' => true,
                'profile_completed' => false,
                'status' => 'active'

            ]);

            $user->assignRole('employee');

            $jobTitle = JobTitle::with(
                'permissions'
            )->findOrFail(
                $data['job_title_id']
            );

            $user->givePermissionTo(
                $jobTitle->permissions
            );

            Employee::create([

                'user_id' => $user->id,

                'employee_number' =>
                    $data['employee_number'],

                'job_title_id' =>
                    $data['job_title_id']

            ]);

           return [

                'temporary_password' =>
                    $temporaryPassword,

                'user' => $user

            ];

            });
    }
}

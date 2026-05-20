<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest
    extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'first_name' => [
                'required',
                'string',
                'max:255'
            ],

            'last_name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email'
            ],

            'phone' => [
                'nullable',
                'string'
            ],

            'employee_number' => [
                'required',
                'string',
                'unique:employees,employee_number'
            ],

            'job_title_id' => [
                'required',
                'exists:job_titles,id'
            ],

        ];
    }
}

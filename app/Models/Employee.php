<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\JobTitle;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'employee_number',
        'job_title',

    ];
    public function jobTitle()
    {
        return $this->belongsTo(
            JobTitle::class
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Permission;
use App\Models\Employee;

class JobTitle extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',
        'display_name'

    ];

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class
        );
    }
    public function employees()
    {
        return $this->hasMany(
            Employee::class
        );
    }
}

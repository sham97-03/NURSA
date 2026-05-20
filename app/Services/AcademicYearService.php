<?php

namespace App\Services;

use App\Models\AcademicYear;

class AcademicYearService
{
    public function store(array $data)
    {
        return AcademicYear::create([

            'name' => $data['name'],

            'start_date' =>
                $data['start_date'],

            'end_date' =>
                $data['end_date'],

            'is_active' => false

        ]);
    }
}

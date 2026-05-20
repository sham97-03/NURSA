<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AcademicYearService;

use App\Http\Requests\AcademicYear\StoreAcademicYearRequest;

class AcademicYearController
    extends Controller
{
    public function __construct(
        protected AcademicYearService
        $academicYearService
    ) {}

    public function store(
        StoreAcademicYearRequest $request
    ) {

        $academicYear = $this
            ->academicYearService
            ->store(
                $request->validated()
            );

        return $this->successResponse(
            $academicYear,
            'Academic year created successfully',
            201
        );

    }
}

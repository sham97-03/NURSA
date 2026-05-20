<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\JobTitle;

class JobTitleSeeder extends Seeder
{
    public function run(): void
    {

        JobTitle::create([

            'name' => 'student_affairs',

            'display_name' =>
                'Student Affairs'

        ]);

        JobTitle::create([

            'name' => 'exam_officer',

            'display_name' =>
                'Exam Officer'

        ]);

        JobTitle::create([

            'name' => 'schedule_coordinator',

            'display_name' =>
                'Schedule Coordinator'

        ]);

        JobTitle::create([

            'name' => 'training_coordinator',

            'display_name' =>
                'Training Coordinator'

        ]);

    }
}

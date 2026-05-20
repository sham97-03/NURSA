<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'job_title_permission',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId(
                    'job_title_id'
                )
                ->constrained()
                ->cascadeOnDelete();

                $table->foreignId(
                    'permission_id'
                )
                ->constrained()
                ->cascadeOnDelete();

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'job_title_permission'
        );
    }
};

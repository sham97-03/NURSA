<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (
            Blueprint $table
        ) {

            $table->foreignId(
                'job_title_id'
            )
            ->nullable()
            ->constrained()
            ->nullOnDelete();

            $table->dropColumn(
                'job_title'
            );

        });
    }

    public function down(): void
    {
        Schema::table('employees', function (
            Blueprint $table
        ) {

            $table->string('job_title')
                ->nullable();

            $table->dropForeign([
                'job_title_id'
            ]);

            $table->dropColumn(
                'job_title_id'
            );

        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {

            $table->string('salary')->nullable();

            $table->string('type')->nullable();

            $table->string('modality')->nullable();

            $table->text('skills')->nullable();

            $table->string('company')->nullable();

            $table->string('logo')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {

            $table->dropColumn([
                'salary',
                'type',
                'modality',
                'skills',
                'company',
                'logo'
            ]);

        });
    }
};
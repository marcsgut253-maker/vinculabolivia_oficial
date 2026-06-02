<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {

            $table->id();

            // trabajador que postula
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // empleo al que postula
            $table->foreignId('job_post_id')
                  ->constrained()
                  ->onDelete('cascade');

            // mensaje opcional
            $table->text('message')->nullable();

            // CV PDF
            $table->string('cv')->nullable();

            // estado
            $table->string('status')
                  ->default('pendiente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
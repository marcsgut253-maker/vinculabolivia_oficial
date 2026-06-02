<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // 🔥 CAMPOS NUEVOS
            $table->string('role')->default('trabajador');

            // trabajador
            $table->string('ci')->nullable();
            $table->string('telefono')->nullable();

            // empresa
            $table->string('company_name')->nullable();
            $table->string('nit')->nullable();
            $table->string('sector')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
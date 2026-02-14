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
        // Tabla de usuarios con campos adicionales requeridos
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');   // user_id identificador unico
            $table->string('cedula', 11); // Dato obligatorio de longitu maxima de 11 caracteres
            $table->string('name', 100);  // Dato obligatorio de longitud maxima de 100 caracteres
            $table->string('email')->unique();    // Dato obligatorio y unico
            $table->timestamp('email_verified_at')->nullable(); // Dato opcional para verificar la creacion del email
            $table->string('celular', 10)->nullable();  // Dato opcional con longitud maxima de 10 caracteres
            $table->string('password');           // Dato obligatorio para la seguridad de la cuenta
            $table->date('fecha_nacimiento');     // Dato obligatorio para verificar la edad del usuario
            $table->foreignId('city_id')->constrained();        // Dato obligatorio para verificar la ciudad del usuario
            $table->boolean('is_admin')->default(false); // Dato para identificar si el usuario es administrador
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

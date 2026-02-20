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
        // 1. Tabla de Usuarios (Ajustada para Zampa)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // El nombre de usuario para el login
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('avatar')->nullable(); // Foto de perfil
            
            // Relación con Roles (Admin, Chef, Client)
            // La ponemos nullable por ahora para que no de error al migrar
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null');
            
            $table->boolean('is_active')->default(true); // Para banear usuarios si es necesario
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Tablas de sistema (Estas se quedan casi igual)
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
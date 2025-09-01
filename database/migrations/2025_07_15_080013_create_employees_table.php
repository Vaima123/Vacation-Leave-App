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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique(); // Unique Employee ID for business logic
            $table->string('full_name');
            $table->string('designation'); // e.g., Lecturer, MA, HOD, Dean, Registrar, Bursar, VC
            $table->string('department');
            $table->string('faculty');
            $table->string('mobile_number');
            $table->string('email')->unique(); // Email for login, must be unique
            $table->string('password'); // Hashed password for login
            $table->enum('category', ['Academic', 'Executive Officer', 'Academic Support']); // Employee category
            $table->rememberToken(); // For "remember me" functionality in authentication
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
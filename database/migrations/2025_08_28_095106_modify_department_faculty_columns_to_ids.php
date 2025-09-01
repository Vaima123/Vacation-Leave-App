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
        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            // Drop existing string columns
            $table->dropColumn(['department', 'faculty']);
        });

        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            // Add new ID columns
            $table->unsignedBigInteger('department_id')->nullable()->after('employee_no');
            $table->unsignedBigInteger('faculty_id')->nullable()->after('department_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            // Drop ID columns
            $table->dropColumn(['department_id', 'faculty_id']);
        });

        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            // Add back string columns
            $table->string('department')->nullable()->after('employee_no');
            $table->string('faculty')->nullable()->after('department');
        });
    }
};

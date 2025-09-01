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
            // Add department_id and faculty_id columns after employee_no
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
            $table->dropColumn(['department_id', 'faculty_id']);
        });
    }
};

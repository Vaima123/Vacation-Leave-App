<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vacation_leave_requests')) {
            Schema::create('vacation_leave_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('employee_no');
                $table->string('leave_type');
                $table->date('commencement_date');
                $table->date('completion_date');
                $table->boolean('falls_within_vacation_period');
                $table->text('purpose_remarks')->nullable();
                $table->string('vacation_period_pdf')->nullable();
                $table->string('work_coverage_pdf')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('vacation_leave_travels')) {
            Schema::create('vacation_leave_travels', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('request_id');
                $table->string('country');
                $table->dateTime('from_datetime');
                $table->dateTime('to_datetime');
                $table->timestamps();
                $table->foreign('request_id')->references('id')->on('vacation_leave_requests')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vacation_leave_travels');
        Schema::dropIfExists('vacation_leave_requests');
    }
};













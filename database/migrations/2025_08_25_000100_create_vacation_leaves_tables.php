<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vacation_leaves')) {
            Schema::create('vacation_leaves', function (Blueprint $table) {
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

        if (!Schema::hasTable('vacation_leaves_travels')) {
            Schema::create('vacation_leaves_travels', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('vacation_leave_id');
                $table->string('country');
                $table->date('from_date');
                $table->date('to_date');
                $table->timestamps();
                $table->foreign('vacation_leave_id')->references('id')->on('vacation_leaves')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vacation_leaves_travels');
        Schema::dropIfExists('vacation_leaves');
    }
};













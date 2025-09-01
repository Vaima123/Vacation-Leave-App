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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();

            // Link to Employee (Foreign Key)
            // Ensures that each leave application is associated with a registered employee.
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            // Basic Information (Auto-filled from Employee data, non-editable by applicant after submission)
            $table->string('applicant_name');
            $table->string('designation');
            $table->string('department');
            $table->string('faculty');
            $table->string('email');
            $table->string('mobile');
            $table->string('category'); // Employee category (Academic, Executive Officer, Academic Support)

            // Details of Vacation Leave Requested
            $table->string('leave_type')->nullable(); // NEW: Dedicated field for leave type (e.g., Annual, Sick, Casual)
            $table->date('commencement_date');
            $table->date('completion_date');
            $table->integer('duration_months')->nullable(); // Calculated duration in months
            $table->integer('duration_days')->nullable();   // Calculated duration in days
            $table->boolean('falls_within_vacation_period'); // Yes/No if within faculty vacation period
            $table->text('purpose_remarks')->nullable(); // Purpose of leave and any other remarks (can be combined with leave_type conceptually)

            // Overseas Travel Details
            $table->string('travel_country')->nullable();
            $table->date('travel_from_date')->nullable();
            $table->date('travel_to_date')->nullable();

            // Record of previous Vacation leave taken
            $table->text('previous_leave_records')->nullable();

            // Arrangements made to cover the applicant’s work
            $table->string('teaching_cover_person')->nullable();
            $table->string('administrative_cover_person')->nullable();
            $table->string('other_cover_person')->nullable();

            // Applicant's Declaration (Date will be set automatically by system)
            $table->date('applicant_declaration_date');

            // MA (Manager/Admin) Approval Fields (Initial Review Stage)
            $table->enum('ma_status', ['pending', 'reviewed', 'rejected_by_ma'])->default('pending'); // Status of MA review
            $table->text('ma_remarks')->nullable(); // Remarks from MA
            $table->date('ma_date')->nullable(); // Date of MA review
            $table->string('ma_signature_name')->nullable(); // Signature name of MA
            // Flag to control if MA (or applicant) can edit the basic application data
            $table->boolean('ma_can_edit_applicant_data')->default(true);

            // HOD Approval Fields
            $table->enum('hod_status', ['pending', 'recommended', 'not recommended', 'skipped'])->default('pending'); // Added 'skipped' status
            $table->text('hod_remarks')->nullable();
            $table->date('hod_date')->nullable();
            $table->string('hod_signature_name')->nullable();

            // Dean Approval Fields
            $table->enum('dean_status', ['pending', 'recommended', 'not recommended', 'skipped'])->default('pending'); // Added 'skipped' status
            $table->text('dean_remarks')->nullable();
            $table->date('dean_date')->nullable();
            $table->string('dean_signature_name')->nullable();

            // VC Approval Fields (Final Decision Stage)
            $table->enum('vc_status', ['pending', 'approved', 'not approved'])->default('pending');
            $table->text('vc_remarks')->nullable();
            $table->date('vc_date')->nullable();
            $table->string('vc_signature_name')->nullable();

            // MA Final Review Status (After VC's final decision)
            $table->enum('ma_final_review_status', ['pending', 'acknowledged'])->default('pending');
            $table->text('ma_final_review_remarks')->nullable();
            $table->date('ma_final_review_date')->nullable();

            // Removed Registrar and Bursar specific fields as per new simplified paths

            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
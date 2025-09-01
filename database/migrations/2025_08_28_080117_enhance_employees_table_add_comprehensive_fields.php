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
        Schema::table('employees', function (Blueprint $table) {
            // Personal Information
            $table->string('first_name')->nullable()->after('employee_no');
            $table->string('middle_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_name');
            $table->string('initials')->nullable()->after('last_name');
            $table->date('date_of_birth')->nullable()->after('initials');
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable()->after('date_of_birth');
            $table->string('national_id')->nullable()->after('gender');
            $table->string('passport_number')->nullable()->after('national_id');
            
            // Contact Information
            $table->string('mobile_no')->nullable()->after('passport_number');
            $table->string('home_phone')->nullable()->after('mobile_no');
            $table->string('email')->nullable()->after('home_phone');
            $table->string('emergency_contact_name')->nullable()->after('email');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_relationship')->nullable()->after('emergency_contact_phone');
            
            // Address Information
            $table->text('permanent_address')->nullable()->after('emergency_contact_relationship');
            $table->text('current_address')->nullable()->after('permanent_address');
            $table->string('city')->nullable()->after('current_address');
            $table->string('state_province')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('state_province');
            $table->string('country')->nullable()->after('postal_code');
            
            // Employment Information
            $table->string('employee_id')->nullable()->after('country');
            $table->string('designation')->nullable()->after('employee_id');
            $table->string('department')->nullable()->after('designation');
            $table->string('faculty')->nullable()->after('department');
            $table->date('date_of_appointment')->nullable()->after('faculty');
            $table->date('date_of_confirmation')->nullable()->after('date_of_appointment');
            $table->string('employment_status')->nullable()->after('date_of_confirmation');
            $table->string('employment_type')->nullable()->after('employment_status');
            $table->decimal('basic_salary', 10, 2)->nullable()->after('employment_type');
            
            // Academic/Professional Information
            $table->string('highest_qualification')->nullable()->after('basic_salary');
            $table->string('institution')->nullable()->after('highest_qualification');
            $table->year('graduation_year')->nullable()->after('institution');
            $table->text('specializations')->nullable()->after('graduation_year');
            $table->text('professional_memberships')->nullable()->after('specializations');
            $table->text('awards_achievements')->nullable()->after('professional_memberships');
            
            // Bank Information
            $table->string('bank_name')->nullable()->after('awards_achievements');
            $table->string('bank_branch')->nullable()->after('bank_name');
            $table->string('account_number')->nullable()->after('bank_branch');
            $table->string('account_holder_name')->nullable()->after('account_number');
            
            // Additional Information
            $table->text('notes')->nullable()->after('account_holder_name');
            $table->boolean('is_active')->default(true)->after('notes');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'first_name', 'middle_name', 'last_name', 'initials', 'date_of_birth', 'gender',
                'national_id', 'passport_number', 'mobile_no', 'home_phone', 'email',
                'emergency_contact_name', 'emergency_contact_phone', 'emergency_contact_relationship',
                'permanent_address', 'current_address', 'city', 'state_province', 'postal_code', 'country',
                'employee_id', 'designation', 'department', 'faculty', 'date_of_appointment',
                'date_of_confirmation', 'employment_status', 'employment_type', 'basic_salary',
                'highest_qualification', 'institution', 'graduation_year', 'specializations',
                'professional_memberships', 'awards_achievements', 'bank_name', 'bank_branch',
                'account_number', 'account_holder_name', 'notes', 'is_active', 'last_login_at'
            ]);
        });
    }
};

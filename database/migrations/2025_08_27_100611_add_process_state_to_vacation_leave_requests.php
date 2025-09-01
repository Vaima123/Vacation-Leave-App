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
            $table->enum('process_state', [
                'editing',           // Stage 1: Initial editing by applicant
                'process_in_ma',     // Stage 2: Processing in MA
                'returned_edit',     // Stage 3: Returned for editing by applicant
                'hod_process',       // Stage 4: HOD processing
                'dean_process',      // Stage 5: Dean processing
                'vc_approve',        // Stage 6: VC approval
                'ma_final_edit',     // Stage 7: MA final edit
                'ma_finalize'        // Stage 8: MA finalize and print
            ])->default('editing')->after('status');
            
            // Add tracking columns
            $table->timestamp('submitted_at')->nullable()->after('process_state');
            $table->timestamp('ma_processed_at')->nullable()->after('submitted_at');
            $table->timestamp('returned_at')->nullable()->after('ma_processed_at');
            $table->timestamp('hod_processed_at')->nullable()->after('returned_at');
            $table->timestamp('dean_processed_at')->nullable()->after('hod_processed_at');
            $table->timestamp('vc_approved_at')->nullable()->after('dean_processed_at');
            $table->timestamp('ma_final_edited_at')->nullable()->after('vc_approved_at');
            $table->timestamp('finalized_at')->nullable()->after('ma_final_edited_at');
            
            // Add comments for tracking
            $table->text('ma_comments')->nullable()->after('finalized_at');
            $table->text('hod_comments')->nullable()->after('ma_comments');
            $table->text('dean_comments')->nullable()->after('hod_comments');
            $table->text('vc_comments')->nullable()->after('dean_comments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            $table->dropColumn([
                'process_state',
                'submitted_at',
                'ma_processed_at',
                'returned_at',
                'hod_processed_at',
                'dean_processed_at',
                'vc_approved_at',
                'ma_final_edited_at',
                'finalized_at',
                'ma_comments',
                'hod_comments',
                'dean_comments',
                'vc_comments'
            ]);
        });
    }
};

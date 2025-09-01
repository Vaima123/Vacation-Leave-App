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
            // Add reference number column
            $table->string('reference_number', 20)->unique()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            $table->dropColumn('reference_number');
        });
    }
};

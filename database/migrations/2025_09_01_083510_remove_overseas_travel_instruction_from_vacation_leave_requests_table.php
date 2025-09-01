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
            $table->dropColumn('overseas_travel_instruction');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vacation_leave_requests', function (Blueprint $table) {
            $table->text('overseas_travel_instruction')->nullable()->after('purpose_remarks');
        });
    }
};

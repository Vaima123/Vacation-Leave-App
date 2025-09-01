<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->string('work_coverage_pdf')->nullable()->after('other_cover_person');
        });
    }

    public function down()
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->dropColumn('work_coverage_pdf');
        });
    }
}; 
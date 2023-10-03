<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('laboral_attendances', function (Blueprint $table) {
            $table->foreignId('branch_office_id')->after('end_work_day')->nullable()->constrained('branch_offices')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('laboral_attendances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_office_id');
        });
    }
};

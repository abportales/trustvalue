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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('limited_attendance')->after('key_phone')->default(1)->nullable();
            $table->foreignId('region_id')->after('limited_attendance')->nullable()->constrained('regions');
            $table->foreignId('brand_id')->after('region_id')->nullable()->constrained('brands');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('brand_id');
            $table->dropConstrainedForeignId('region_id');
            $table->dropColumn('limited_attendance');
        });
    }
};

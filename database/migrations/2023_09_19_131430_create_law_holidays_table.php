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
        Schema::create('law_holidays', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('worked_years'); //años trabajados
            $table->unsignedSmallInteger('days_granted'); //días concedidos/otorgados
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('law_holidays');
    }
};

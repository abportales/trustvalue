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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            $table->string('image')->nullable();
            $table->string('name', 100)->nullable();
            $table->unsignedDecimal('price')->nullable();
            $table->string('concept')->nullable();
            $table->string('ingredients')->nullable();
            $table->string('keywords')->nullable();
            $table->string('last_message')->nullable();
            $table->string('subbrand', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};

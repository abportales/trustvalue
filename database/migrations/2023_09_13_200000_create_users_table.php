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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->nullable();
            $table->string('surnames', 100)->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->foreignId('employee_type_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->string('cell_phone_number', 16)->nullable();
            $table->date('birthdate')->nullable();
            $table->date('start_date')->nullable();
            $table->foreignId('branch_office_id')->nullable()->constrained('branch_offices')->nullOnDelete();
            $table->unsignedSmallInteger('branch_office_number')->nullable();
            $table->string('segment', 100)->nullable();
            $table->string('key_phone')->nullable();
            $table->timestamp('username_verified_at')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};

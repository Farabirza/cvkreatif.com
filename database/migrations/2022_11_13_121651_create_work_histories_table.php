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
        Schema::create('work_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('month_start');
            $table->string('month_end')->nullable();
            $table->integer('year_start');
            $table->integer('year_end')->nullable();
            $table->string('role');
            $table->string('employment')->nullable();
            $table->string('work_place')->nullable();
            $table->text('description')->nullable();
            $table->foreignUuid('user_id');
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
        Schema::dropIfExists('work_histories');
    }
};

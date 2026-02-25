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
        Schema::create('certificate_trainings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('image');
            $table->string('pdf_file')->nullable();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('category')->default('general');
            $table->string('issued_by')->nullable();
            $table->date('date_issued')->nullable();
            $table->date('date_expired')->nullable();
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
        Schema::dropIfExists('certificate_trainings');
    }
};

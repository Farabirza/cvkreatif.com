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
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('image')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('contact')->nullable();
            $table->string('gender')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('address_city')->nullable();
            $table->string('address_province')->nullable();
            $table->integer('address_zip')->nullable();
            $table->string('profession')->nullable();
            $table->text('biodata')->nullable();
            $table->string('prof_email')->nullable();
            $table->string('li_username')->nullable();
            $table->string('li_url')->nullable();
            $table->string('tw_username')->nullable();
            $table->string('tw_url')->nullable();
            $table->string('ig_username')->nullable();
            $table->string('ig_url')->nullable();
            $table->string('fb_username')->nullable();
            $table->string('fb_url')->nullable();
            $table->string('web_name')->nullable();
            $table->string('web_url')->nullable();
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
        Schema::dropIfExists('profiles');
    }
};

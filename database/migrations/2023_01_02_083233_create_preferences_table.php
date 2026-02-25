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
        Schema::create('preferences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('hero_color_1')->nullable();
            $table->string('hero_color_2')->nullable();
            $table->string('hero_color_3')->nullable();
            $table->string('hero_color_4')->nullable();
            $table->string('hero_layer_r')->nullable();
            $table->string('hero_layer_g')->nullable();
            $table->string('hero_layer_b')->nullable();
            $table->string('hero_layer_a')->nullable();
            $table->string('hero_bg_img')->nullable();
            $table->string('hero_bg_pos')->default('center');
            $table->string('hero_bg_repeat')->default('no-repeat');
            $table->string('hero_bg_attch')->default('fixed');
            $table->string('hero_bg_size')->default('cover');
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
        Schema::dropIfExists('preferences');
    }
};

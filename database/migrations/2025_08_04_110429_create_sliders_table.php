<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->smallInteger('user_id')->unsigned()->nullable();
            $table->string('title', 100)->nullable();
            $table->string('text1', 100)->nullable();
            $table->string('text2', 100)->nullable();
            $table->string('image', 250);
            $table->tinyInteger('index')->unsigned();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};

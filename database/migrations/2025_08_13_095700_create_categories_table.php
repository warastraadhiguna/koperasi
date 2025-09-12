<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedSmallInteger('user_id');
            $table->string('name', 100);
            $table->string('note', 250)->nullable();
            $table->tinyInteger('landing_page_displayed')->unsigned()->default(0);
            $table->tinyInteger('navigation_displayed')->unsigned()->default(0);
            $table->tinyInteger('index')->unsigned();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
        });

        DB::table('categories')->insert([
            'user_id' => '1',
            'name' => 'Dummy Category',
            'note' => 'Dummy Note',
            'index' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

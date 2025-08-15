<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name', 200);
            $table->string('application_name', 200);
            $table->string('tagline', 250);
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('description', 500);
            $table->string('phone', 100)->nullable();
            $table->string('email', 250)->nullable();
            $table->string('icon', 250);
            $table->string('image', 250);
            $table->string('google_maps', 250)->nullable();
            $table->string('facebook', 250)->nullable();
            $table->string('youtube', 250)->nullable();
            $table->string('instagram', 250)->nullable();
            $table->text('google_maps_embed')->nullable();
            $table->longText('about_us_content')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
        });

        DB::table('companies')->insert([
            'name' => 'Dummy Company',
            'application_name' => 'Dummy App',
            'tagline' => 'The best dummy company for testing',
            'address' => '123 Dummy Street',
            'city' => 'Dummytown',
            'description' => 'This is a dummy company description used for testing purposes.',
            'phone' => '081234567890',
            'email' => 'dummy@example.com',
            'icon' => 'images/company/icon.png',
            'image' => 'images/company/image.png',
            'google_maps' => 'https://maps.app.goo.gl/JqyYsG5pEwSYECRY6',
            'google_maps_embed' => 'https://maps.app.goo.gl/JqyYsG5pEwSYECRY6',
            'facebook' => '',
            'youtube' => '',
            'instagram' => '',
            'about_us_content' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
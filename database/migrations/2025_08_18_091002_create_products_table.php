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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->smallInteger(column: 'user_id')->unsigned();
            $table->tinyInteger(column: 'subcategory_id')->unsigned();
            $table->tinyInteger(column: 'brand_id')->unsigned();
            $table->tinyInteger(column: 'unit_id')->unsigned();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->text('description');
            $table->decimal('original_price', 15, 0)->default(0);
            $table->decimal('sale_price', 15, 0)->default(0);
            $table->decimal('discounted_sale_price1', 15, 0)->default(0);
            $table->decimal('discounted_sale_price2', 15, 0)->default(0);
            $table->tinyInteger('rating')->unsigned();
            $table->tinyInteger('new_label')->unsigned()->default(0);
            $table->tinyInteger('featured_product')->unsigned()->default(0);

            $table->tinyInteger('index')->unsigned();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('restrict');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('restrict');
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
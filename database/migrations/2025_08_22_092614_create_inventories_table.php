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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            // FK -> users & products (sesuaikan nama tabel kalau beda)
            $table->smallInteger(column: 'user_id')->unsigned();
            $table->bigInteger(column: 'product_id')->unsigned();
            // Data
            $table->unsignedInteger('quantity')->default(0);
            $table->decimal('purchase_price', 15, 0)->default(0);
            $table->string('note', 255)->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
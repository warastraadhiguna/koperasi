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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->smallInteger(column: 'user_id')->unsigned();
            $table->smallInteger(column: 'customer_id')->unsigned()->nullable();
            $table->tinyInteger('transaction_status_id')->unsigned()->default(1);
            $table->string('number', 15)->nullable();
            $table->text('note')->nullable();
            $table->date("transaction_date")->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('transaction_status_id')->references('id')->on('transaction_statuses')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

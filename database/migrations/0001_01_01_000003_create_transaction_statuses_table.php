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
        Schema::create('transaction_statuses', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name', 25);
            $table->tinyInteger('index')->unsigned();
            $table->timestamps();
        });

        $now = now();
        DB::table('transaction_statuses')->insert([
            ['name' => 'Pesan', 'index' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Diproses', 'index' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dikirim', 'index' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Selesai', 'index' => 4, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_statuses');
    }
};

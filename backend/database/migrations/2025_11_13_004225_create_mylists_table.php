<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mylists', function (Blueprint $table) {
            $table->integer('mylistId')->autoIncrement();
            $table->integer('itemId');

            $table->integer('price');
            $table->string('image', 256);
            $table->string('maker', 256);
            $table->dateTime('registdate');

            // 主キー制約の設定
            $table->primary(['mylistId', 'itemId']);

            // 参照制約と外部キー制約の設定
            $table->foreign('itemId')->references('ident')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mylists');
    }
};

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
        Schema::create('items', function (Blueprint $table) {
            // id
            $table->integer('ident')->autoIncrement()->primary();
            
            // 商品名やメーカ、素材
            $table->string('name', 256);
            $table->string('maker', 256);
            $table->string('material', 256);
            
            // サイズや重さなど
            $table->integer('capacity');
            $table->integer('length');
            $table->integer('width');
            $table->integer('height');
            $table->integer('weight');
            $table->integer('price');
            
            // 値段やジャンル、写真やタグ
            $table->string('genre', 256);
            $table->string('image', 256);
            $table->string('tag', 256);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

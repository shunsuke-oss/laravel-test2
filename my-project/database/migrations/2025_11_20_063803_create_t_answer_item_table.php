<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * マイグレーションの実行
     */
    public function up(): void
    {
        Schema::create('t_answer', function (Blueprint $table) {
            $table->id('answer_item_id');
            $table->string('name');
            $table->string('airline');
            $table->timestamps();
            $table->timestamps();
            $table->timestamps();
            $table->timestamps();
            $table->timestamps();
            $table->timestamps();
            $table->timestamps();
        });
    }

    /**
     * 名グレーションをもとに戻す
     */
    public function down(): void
    {
        Schema::drop('flights');
    }
};
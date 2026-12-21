<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });

        // 本とジャンルをつなぐ中間テーブル。1行が「この本はこのジャンル」を表す
        Schema::create('book_genre', function (Blueprint $table) {
            $table->foreignId('book_id')->constrained();
            // ジャンルを消したら、そのジャンルの行も消える
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $table->primary(['book_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_genre');
        Schema::dropIfExists('genres');
    }
};

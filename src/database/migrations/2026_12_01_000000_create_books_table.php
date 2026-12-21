<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            // 本が置いてある棚（A〜E）
            $table->string('shelf');
            $table->unsignedSmallInteger('published_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

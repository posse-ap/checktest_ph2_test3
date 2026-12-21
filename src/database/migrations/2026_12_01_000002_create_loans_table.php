<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 貸し出しの記録。返したあとも行は残る（returned_at に返した日時が入る）
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            // だれが借りたか。ユーザーを消したら、その人の記録も消える
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // どの本を借りたか
            $table->foreignId('book_id')->constrained();
            // 返却期限
            $table->date('due_on');
            // 返した日時。まだ返していないあいだは NULL
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};

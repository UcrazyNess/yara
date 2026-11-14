<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained()
                ->cascadeOnDelete();

            // پیام اصلی: null
            // پاسخ به پیام دیگر: شناسه پیام والد
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('messages')
                ->cascadeOnDelete();

            $table->longText('body');

            $table->string('owner');

            // حسابی که پیام را واقعاً ایجاد کرده است.
            // null می‌تواند نشان‌دهنده پیام تولیدشده توسط سیستم باشد.
            $table->foreignId('writer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['question_id', 'parent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};

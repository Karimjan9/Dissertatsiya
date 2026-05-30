<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('lesson_key', 120);
            $table->unsignedBigInteger('task_id')->nullable()->index();
            $table->string('language', 40);
            $table->longText('source_code');
            $table->longText('stdin')->nullable();
            $table->longText('stdout')->nullable();
            $table->longText('stderr')->nullable();
            $table->longText('compile_output')->nullable();
            $table->string('status')->nullable()->index();
            $table->string('time')->nullable();
            $table->integer('memory')->nullable();
            $table->string('execution_driver')->default('judge0');
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'lesson_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};

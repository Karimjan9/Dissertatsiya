<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('lesson_key')->default('general');
            $table->string('language')->default('javascript');
            $table->longText('source_code');
            $table->longText('stdin')->nullable();
            $table->longText('stdout')->nullable();
            $table->longText('stderr')->nullable();
            $table->longText('compile_output')->nullable();
            $table->string('status')->nullable();
            $table->string('time')->nullable();
            $table->integer('memory')->nullable();
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'lesson_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_sessions');
    }
};

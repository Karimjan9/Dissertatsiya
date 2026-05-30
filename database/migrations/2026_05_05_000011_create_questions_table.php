<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('tests')->cascadeOnDelete();
            $table->string('type', 60)->index();
            $table->string('topic')->nullable()->index();
            $table->text('question_text');
            $table->text('code_snippet')->nullable();
            $table->decimal('points', 8, 2)->default(1);
            $table->unsignedInteger('position')->default(1);
            $table->timestamps();

            $table->index(['test_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};

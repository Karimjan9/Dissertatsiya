<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->longText('input_data');
            $table->longText('expected_output');
            $table->boolean('is_hidden')->default(false)->index();
            $table->decimal('score', 8, 2)->default(1);
            $table->timestamps();

            $table->index(['task_id', 'is_hidden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_cases');
    }
};

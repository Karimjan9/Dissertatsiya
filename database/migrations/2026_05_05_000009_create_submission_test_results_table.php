<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('test_case_id')->constrained('test_cases')->cascadeOnDelete();
            $table->string('status')->index();
            $table->longText('input_data')->nullable();
            $table->longText('expected_output')->nullable();
            $table->longText('actual_output')->nullable();
            $table->longText('stderr')->nullable();
            $table->longText('compile_output')->nullable();
            $table->decimal('score', 8, 2)->default(0);
            $table->decimal('max_score', 8, 2)->default(0);
            $table->string('time')->nullable();
            $table->integer('memory')->nullable();
            $table->boolean('is_hidden')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_test_results');
    }
};

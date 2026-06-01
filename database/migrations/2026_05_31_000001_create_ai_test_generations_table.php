<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->string('source')->default('manual')->after('title')->index();
            $table->string('level')->nullable()->after('source')->index();
            $table->string('status')->default('approved')->after('level')->index();
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->string('difficulty')->nullable()->after('type')->index();
            $table->text('explanation')->nullable()->after('code_snippet');
            $table->boolean('ai_generated')->default(false)->after('explanation')->index();
            $table->unsignedTinyInteger('quality_score')->nullable()->after('ai_generated');
            $table->string('bloom_taxonomy')->nullable()->after('quality_score')->index();
        });

        Schema::create('ai_test_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('test_id')->nullable()->constrained('tests')->nullOnDelete();
            $table->string('topic')->index();
            $table->string('level', 20)->index();
            $table->string('language', 20)->index();
            $table->unsignedInteger('question_count');
            $table->string('question_type', 60)->index();
            $table->string('difficulty_balance')->nullable();
            $table->string('status')->default('draft')->index();
            $table->longText('prompt');
            $table->json('raw_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_test_generations');

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn([
                'difficulty',
                'explanation',
                'ai_generated',
                'quality_score',
                'bloom_taxonomy',
            ]);
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn([
                'source',
                'level',
                'status',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles')->nullOnDelete();
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('lesson_id')->nullable()->after('course_id')->constrained()->nullOnDelete();
            $table->text('description')->nullable()->after('title');
            $table->unsignedInteger('time_limit')->nullable()->after('topic');
            $table->unsignedInteger('memory_limit')->nullable()->after('time_limit');
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->longText('code')->nullable()->after('source_code');
            $table->string('execution_time')->nullable()->after('time');
            $table->integer('memory_used')->nullable()->after('memory');
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('lesson_id')->nullable()->after('course_id')->constrained()->nullOnDelete();
            $table->unsignedInteger('duration')->nullable()->after('duration_minutes');
            $table->decimal('total_score', 8, 2)->default(0)->after('duration');
        });

        Schema::create('submission_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->string('status')->index();
            $table->decimal('score', 8, 2)->default(0);
            $table->decimal('max_score', 8, 2)->default(0);
            $table->unsignedInteger('passed_tests')->default(0);
            $table->unsignedInteger('total_tests')->default(0);
            $table->json('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_results');

        Schema::table('tests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_id');
            $table->dropConstrainedForeignId('lesson_id');
            $table->dropColumn(['duration', 'total_score']);
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['code', 'execution_time', 'memory_used']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_id');
            $table->dropConstrainedForeignId('lesson_id');
            $table->dropColumn(['description', 'time_limit', 'memory_limit']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });
    }
};

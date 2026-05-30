<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            if (! Schema::hasColumn('lessons', 'lesson_type')) {
                $table->string('lesson_type')->default('text')->after('title')->index();
            }

            if (! Schema::hasColumn('lessons', 'file_url')) {
                $table->string('file_url')->nullable()->after('video_url');
            }

            if (! Schema::hasColumn('lessons', 'file_name')) {
                $table->string('file_name')->nullable()->after('file_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            if (Schema::hasColumn('lessons', 'file_name')) {
                $table->dropColumn('file_name');
            }

            if (Schema::hasColumn('lessons', 'file_url')) {
                $table->dropColumn('file_url');
            }

            if (Schema::hasColumn('lessons', 'lesson_type')) {
                $table->dropColumn('lesson_type');
            }
        });
    }
};

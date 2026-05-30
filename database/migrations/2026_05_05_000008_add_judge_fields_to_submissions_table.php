<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->decimal('score', 8, 2)->default(0)->after('memory');
            $table->decimal('max_score', 8, 2)->default(0)->after('score');
            $table->unsignedInteger('passed_tests')->default(0)->after('max_score');
            $table->unsignedInteger('total_tests')->default(0)->after('passed_tests');
            $table->unsignedInteger('attempt_number')->default(1)->after('total_tests');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'score',
                'max_score',
                'passed_tests',
                'total_tests',
                'attempt_number',
            ]);
        });
    }
};

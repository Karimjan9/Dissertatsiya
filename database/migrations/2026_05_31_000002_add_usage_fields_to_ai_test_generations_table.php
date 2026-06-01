<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_test_generations', function (Blueprint $table) {
            $table->string('model')->nullable()->after('status')->index();
            $table->string('response_id')->nullable()->after('model')->index();
            $table->unsignedInteger('input_tokens')->default(0)->after('response_id');
            $table->unsignedInteger('output_tokens')->default(0)->after('input_tokens');
            $table->unsignedInteger('total_tokens')->default(0)->after('output_tokens');
            $table->unsignedInteger('cached_tokens')->default(0)->after('total_tokens');
            $table->string('moderation_status')->default('human_review_required')->after('cached_tokens')->index();
            $table->text('security_notes')->nullable()->after('moderation_status');
            $table->text('error_message')->nullable()->after('security_notes');
        });
    }

    public function down(): void
    {
        Schema::table('ai_test_generations', function (Blueprint $table) {
            $table->dropColumn([
                'model',
                'response_id',
                'input_tokens',
                'output_tokens',
                'total_tokens',
                'cached_tokens',
                'moderation_status',
                'security_notes',
                'error_message',
            ]);
        });
    }
};

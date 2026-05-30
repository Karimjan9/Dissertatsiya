<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('login')->nullable()->unique()->after('name');
        });

        DB::table('users')
            ->select(['id', 'name', 'email'])
            ->orderBy('id')
            ->get()
            ->each(function (object $user): void {
                $source = filled($user->email)
                    ? Str::before($user->email, '@')
                    : $user->name;

                $baseLogin = Str::of($source)
                    ->lower()
                    ->replaceMatches('/[^a-z0-9_.-]+/', '_')
                    ->trim('._-')
                    ->toString();

                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['login' => ($baseLogin ?: 'user').$user->id]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['login']);
            $table->dropColumn('login');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', static function (Blueprint $table): void {
            $table->string('slug', 10)->unique()->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('teams', static function (Blueprint $table): void {
            $table->dropColumn('slug');
        });
    }
};

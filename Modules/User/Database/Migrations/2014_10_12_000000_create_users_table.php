<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->string('username')->nullable();

            $table->string('name')->nullable();
            $table->string('lastname')->nullable();
            $table->string('middlename')->nullable();

            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->bigInteger('telegram_id')->nullable();

            $table->string('password')->nullable();

            $table->rememberToken();
            $table->timestamp('active_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

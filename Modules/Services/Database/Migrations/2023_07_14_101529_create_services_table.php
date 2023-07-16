<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Services\Enums\ServiceProviderEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('services', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->enum('provider', ServiceProviderEnum::cases());

            $table->string('token')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->timestamp('close_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

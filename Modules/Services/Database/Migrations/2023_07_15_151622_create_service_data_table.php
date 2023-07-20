<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Services\Entities\Service;
use Modules\User\Entities\User;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_data', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(Service::class, 'service_id')
                ->constrained('services', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->jsonb('data')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->timestamp('close_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_data');
    }
};

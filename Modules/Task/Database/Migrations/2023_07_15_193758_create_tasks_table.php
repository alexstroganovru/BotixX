<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceData;
use Modules\Task\Enums\TaskAccessEnum;
use Modules\Task\Enums\TaskStatusEnum;
use Modules\User\Entities\User;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->uuidMorphs('ownerable');

            $table->foreignIdFor(Service::class, 'service_id')
                ->constrained('services', 'uuid')
                ->nullOnDelete();

            $table->foreignIdFor(ServiceData::class, 'setting_id')->nullable()
                ->constrained('service_data', 'uuid')
                ->nullOnDelete();

            $table->enum('access', TaskAccessEnum::cases())->default(TaskAccessEnum::PUBLIC);
            $table->enum('status', TaskStatusEnum::cases())->default(TaskStatusEnum::NEW);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('finish_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

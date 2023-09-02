<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSetting;
use Modules\Task\Entities\Task;
use Modules\Task\Enums\Task\TaskAccessEnum;
use Modules\Task\Enums\Task\TaskLogTypeEnum;
use Modules\Task\Enums\Task\TaskStatusEnum;
use Modules\User\Entities\User\User;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(Service::class, 'service_id')
                ->constrained('services', 'uuid')
                ->nullOnDelete();

            $table->foreignIdFor(ServiceSetting::class, 'setting_id')->nullable()
                ->constrained('service_settings', 'uuid')
                ->nullOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status')->default(TaskStatusEnum::NEW->value);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });

        Schema::create('task_data', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Task::class, 'task_id')
                ->constrained('tasks', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('access')->default(TaskAccessEnum::PUBLIC->value);

            $table->smallInteger('provider');
            $table->smallInteger('action');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('task_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Task::class, 'task_id')
                ->constrained('tasks', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('task_logs', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Task::class, 'task_id')
                ->constrained('tasks', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('type')->default(TaskLogTypeEnum::DEFAULT->value);

            $table->jsonb('data')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('task_bindings', static function (Blueprint $table): void {
            $table->foreignIdFor(Task::class, 'task_id')
                ->constrained('tasks', 'uuid')
                ->cascadeOnDelete();

            $table->uuidMorphs('ownerable');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_bindings');
        Schema::dropIfExists('task_logs');
        Schema::dropIfExists('task_statuses');
        Schema::dropIfExists('task_data');
        Schema::dropIfExists('tasks');
    }
};

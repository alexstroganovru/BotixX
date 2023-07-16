<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Task\Entities\Task;
use Modules\Task\Enums\TaskStatusEnum;
use Modules\User\Entities\User;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_statuses', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(Task::class, 'task_id')
                ->constrained('tasks', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->enum('status', TaskStatusEnum::cases());

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_statuses');
    }
};

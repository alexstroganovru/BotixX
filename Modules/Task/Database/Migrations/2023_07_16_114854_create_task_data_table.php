<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Services\Enums\ServiceProviderEnum;
use Modules\Task\Entities\Task;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_data', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(Task::class, 'task_id')
                ->constrained('tasks', 'uuid')
                ->cascadeOnDelete();

            $table->enum('provider', ServiceProviderEnum::cases());
            $table->integer('action');

            $table->jsonb('request')->nullable();
            $table->jsonb('raw')->nullable();
            $table->jsonb('pure')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_data');
    }
};

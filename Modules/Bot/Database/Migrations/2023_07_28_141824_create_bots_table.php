<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotLogTypeEnum;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotStatusEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\User\Entities\User\User;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bots', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status')->default(BotStatusEnum::NEW->value);

            $table->string('slug', 10)->unique();
            $table->smallInteger('type')->default(BotTypeEnum::DEFAULT->value);
            $table->smallInteger('provider')->default(BotProviderEnum::DEFAULT->value);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });

        Schema::create('bot_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Bot::class, 'bot_id')
                ->constrained('bots', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('bot_data', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Bot::class, 'bot_id')
                ->constrained('bots', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('token')->nullable();
            $table->jsonb('config')->nullable();
            $table->jsonb('commands')->nullable();
            $table->jsonb('callback_commands')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('bot_participants', static function (Blueprint $table): void {
            $table->foreignIdFor(Bot::class, 'bot_id')
                ->constrained('bots', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->cascadeOnDelete();

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('bot_logs', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Bot::class, 'bot_id')
                ->constrained('bots', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('type')->default(BotLogTypeEnum::DEFAULT->value);

            $table->jsonb('data')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bot_logs');
        Schema::dropIfExists('bot_participants');
        Schema::dropIfExists('bot_statuses');
        Schema::dropIfExists('bot_data');
        Schema::dropIfExists('bots');
    }
};

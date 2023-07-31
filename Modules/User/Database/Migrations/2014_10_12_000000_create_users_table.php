<?php

use App\Enums\LanguageEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->smallInteger('status')->default(UserStatusEnum::NEW->value);

            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->bigInteger('telegram_id')->nullable();

            $table->string('password')->nullable();

            $table->rememberToken();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });

        Schema::create('user_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(User::class, 'owner_id')
                ->constrained('users', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('user_data', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(User::class, 'user_id')
                ->constrained('users', 'uuid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('username')->nullable();

            $table->string('name')->nullable();
            $table->string('lastname')->nullable();
            $table->string('middlename')->nullable();

            $table->smallInteger('language')->default(LanguageEnum::EN->value);

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_data');
        Schema::dropIfExists('user_statuses');
        Schema::dropIfExists('users');
    }
};

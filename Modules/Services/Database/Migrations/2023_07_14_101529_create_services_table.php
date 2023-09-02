<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSetting;
use Modules\Services\Enums\Service\ServiceLogTypeEnum;
use Modules\Services\Enums\Service\ServiceSettingStatusEnum;
use Modules\Services\Enums\Service\ServiceStatusEnum;
use Modules\User\Entities\User\User;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('services', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status')->default(ServiceStatusEnum::NEW->value);

            $table->smallInteger('provider');

            $table->string('token')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });

        Schema::create('service_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Service::class, 'service_id')
                ->constrained('services', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('service_settings', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(Service::class, 'service_id')
                ->constrained('services', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status')->default(ServiceSettingStatusEnum::NEW->value);

            $table->jsonb('config')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });

        Schema::create('service_setting_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(ServiceSetting::class, 'setting_id')
                ->constrained('service_settings', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('service_logs', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Service::class, 'service_id')
                ->constrained('services', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('type')->default(ServiceLogTypeEnum::DEFAULT->value);

            $table->jsonb('data')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('service_bindings', static function (Blueprint $table): void {
            $table->foreignIdFor(ServiceSetting::class, 'setting_id')
                ->constrained('service_settings', 'uuid')
                ->cascadeOnDelete();

            $table->uuidMorphs('ownerable');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_bindings');
        Schema::dropIfExists('service_logs');
        Schema::dropIfExists('service_setting_statuses');
        Schema::dropIfExists('service_statuses');
        Schema::dropIfExists('service_settings');
        Schema::dropIfExists('services');
    }
};

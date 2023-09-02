<?php

use App\Enums\LanguageEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamLogTypeEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('teams', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->nullOnDelete();

            $table->smallInteger('status')->default(TeamStatusEnum::NEW->value);

            $table->string('slug', 10)->unique();

            $table->smallInteger('provider');
            $table->string('provider_id')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->softDeletes();
        });

        Schema::create('team_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Team::class, 'team_id')
                ->constrained('teams', 'uuid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users', 'uuid')->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('team_data', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Team::class, 'team_id')
                ->constrained('teams', 'uuid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users', 'uuid')->nullOnDelete();

            $table->smallInteger('type')->default(TeamTypeEnum::PRIVATE->value);

            $table->string('title')->nullable();

            $table->smallInteger('language')->default(LanguageEnum::EN->value);

            $table->smallInteger('default_role')->default(TeamParticipantRoleEnum::GUEST->value);

            $table->jsonb('config')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('team_logs', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Team::class, 'team_id')->constrained('teams', 'uuid')->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users', 'uuid')->nullOnDelete();

            $table->smallInteger('type')->default(TeamLogTypeEnum::DEFAULT->value);

            $table->jsonb('data')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_logs');
        Schema::dropIfExists('team_statuses');
        Schema::dropIfExists('team_data');
        Schema::dropIfExists('teams');
    }
};

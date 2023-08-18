<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('team_participants', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->foreignIdFor(Team::class, 'team_id')->constrained('teams', 'uuid')->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->constrained('users', 'uuid')->cascadeOnDelete();

            $table->smallInteger('status')->default(TeamParticipantStatusEnum::ACTIVE->value);

            $table->smallInteger('role')->default(TeamParticipantRoleEnum::GUEST->value);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
        });

        Schema::create('team_participant_statuses', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(TeamParticipant::class, 'participant_id')
                ->constrained('team_participants', 'uuid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users', 'uuid')->nullOnDelete();

            $table->smallInteger('status');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_participant_statuses');
        Schema::dropIfExists('team_participants');
    }
};

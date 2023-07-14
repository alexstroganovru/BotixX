<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Entities\User;
use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Enums\TeamRoleEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('team_participants', static function (Blueprint $table): void {
            $table->uuid();

            $table->foreignIdFor(Team::class, 'team_id')->nullable()
                ->constrained('teams', 'uuid')
                ->cascadeOnDelete();

            $table->foreignIdFor(User::class, 'user_id')->nullable()
                ->constrained('users', 'uuid')
                ->cascadeOnDelete();

            $table->enum('role', TeamRoleEnum::cases())->default(TeamRoleEnum::GUEST);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->timestamp('blocked_at')->nullable();
            $table->timestamp('muted_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_participants');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\UserTeam\Enums\TeamRoleEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('teams', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->smallInteger('type')->default(TeamTypeEnum::P2P->value);

            $table->smallInteger('provider');
            $table->string('provider_id')->nullable();

            $table->string('title')->nullable();

            $table->smallInteger('default_role')->default(TeamRoleEnum::GUEST->value);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate();
            $table->timestamp('close_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};

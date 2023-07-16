<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamRoleEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('teams', static function (Blueprint $table): void {
            $table->uuid()->primary();

            $table->enum('type', TeamTypeEnum::cases())->default(TeamTypeEnum::P2P);

            $table->enum('provider', TeamProviderEnum::cases());
            $table->string('provider_id')->nullable();

            $table->string('title')->nullable();

            $table->enum('default_role', TeamRoleEnum::cases())->default(TeamRoleEnum::GUEST);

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

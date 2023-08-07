<?php

declare(strict_types=1);

namespace Modules\UserTeam\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

class TeamParticipantFactory extends Factory
{
    protected $model = TeamParticipant::class;

    public function definition(): array
    {
        $roles = TeamParticipantRoleEnum::cases();

        return [
            'role' => $roles[array_rand($roles)],
        ];
    }
}

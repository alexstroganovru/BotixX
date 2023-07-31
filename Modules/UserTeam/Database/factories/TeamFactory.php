<?php

declare(strict_types=1);

namespace Modules\UserTeam\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        $providers = TeamProviderEnum::cases();
        $statuses = TeamStatusEnum::cases();

        return [
            'provider_id' => random_int(1000000000000000, 9999999999999999),
            'provider' => $providers[array_rand($providers)],
            'status' => $statuses[array_rand($statuses)],
        ];
    }
}

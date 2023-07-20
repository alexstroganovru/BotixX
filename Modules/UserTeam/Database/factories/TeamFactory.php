<?php

declare(strict_types=1);

namespace Modules\UserTeam\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        $types = TeamTypeEnum::cases();
        $providers = TeamProviderEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'provider' => $providers[array_rand($providers)],
            'title' => $this->faker->sentence(),
        ];
    }
}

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
        return [
            'type' => $this->faker->randomElement(TeamTypeEnum::cases()),
            'provider' => $this->faker->randomElement(TeamProviderEnum::cases()),
            'title' => $this->faker->sentence(),
        ];
    }
}

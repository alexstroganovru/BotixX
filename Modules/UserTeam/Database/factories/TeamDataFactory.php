<?php

declare(strict_types=1);

namespace Modules\UserTeam\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\UserTeam\Entities\Team\TeamData;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

class TeamDataFactory extends Factory
{
    protected $model = TeamData::class;

    public function definition(): array
    {
        $types = TeamTypeEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'title' => $this->faker->sentence(),
        ];
    }
}

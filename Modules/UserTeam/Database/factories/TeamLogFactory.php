<?php

declare(strict_types=1);

namespace Modules\UserTeam\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\UserTeam\Entities\Team\TeamLog;
use Modules\UserTeam\Enums\Team\TeamLogTypeEnum;

class TeamLogFactory extends Factory
{
    protected $model = TeamLog::class;

    public function definition(): array
    {
        $types = TeamLogTypeEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'data' => [],
        ];
    }
}

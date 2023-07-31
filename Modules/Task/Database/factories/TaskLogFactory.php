<?php

declare(strict_types=1);

namespace Modules\Task\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Task\Entities\TaskLog;
use Modules\Task\Enums\Task\TaskLogTypeEnum;

class TaskLogFactory extends Factory
{
    protected $model = TaskLog::class;

    public function definition(): array
    {
        $types = TaskLogTypeEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'data' => [
                'endpoint' => $this->faker->url,
                'request' => [],
                'response' => [],
            ],
        ];
    }
}

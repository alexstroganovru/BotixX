<?php

declare(strict_types=1);

namespace Modules\Task\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Task\Entities\Task;
use Modules\Task\Enums\TaskAccessEnum;
use Modules\Task\Enums\TaskStatusEnum;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'access' => $this->faker->randomElement(TaskAccessEnum::cases()),
            'status' => $this->faker->randomElement(TaskStatusEnum::cases()),
        ];
    }
}

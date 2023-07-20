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
        $accesses = TaskAccessEnum::cases();
        $statuses = TaskStatusEnum::cases();

        return [
            'access' => $accesses[array_rand($accesses)],
            'status' => $statuses[array_rand($statuses)],
        ];
    }
}

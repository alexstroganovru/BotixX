<?php

declare(strict_types=1);

namespace Modules\Task\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Task\Entities\Task;
use Modules\Task\Enums\Task\TaskStatusEnum;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $statuses = TaskStatusEnum::cases();

        return [
            'status' => $statuses[array_rand($statuses)],
        ];
    }
}

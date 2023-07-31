<?php

declare(strict_types=1);

namespace Modules\Task\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Task\Entities\TaskData;
use Modules\Task\Enums\Task\TaskAccessEnum;

class TaskDataFactory extends Factory
{
    protected $model = TaskData::class;

    public function definition(): array
    {
        $accesses = TaskAccessEnum::cases();
        $providers = ServiceProviderEnum::cases();

        return [
            'access' => $accesses[array_rand($accesses)],
            'provider' => $providers[array_rand($providers)],
            'action' => random_int(0, 10),
        ];
    }
}

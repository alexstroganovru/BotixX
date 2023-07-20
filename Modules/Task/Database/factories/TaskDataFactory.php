<?php

declare(strict_types=1);

namespace Modules\Task\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Services\Enums\ServiceProviderEnum;
use Modules\Task\Entities\TaskData;

class TaskDataFactory extends Factory
{
    protected $model = TaskData::class;

    public function definition(): array
    {
        $providers = ServiceProviderEnum::cases();

        return [
            'provider' => $providers[array_rand($providers)],
            'action' => random_int(0, 10),
        ];
    }
}

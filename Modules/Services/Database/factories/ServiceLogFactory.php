<?php

declare(strict_types=1);

namespace Modules\Services\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Services\Entities\ServiceLog;
use Modules\Services\Enums\Service\ServiceLogTypeEnum;

class ServiceLogFactory extends Factory
{
    protected $model = ServiceLog::class;

    public function definition(): array
    {
        $types = ServiceLogTypeEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'data' => [],
        ];
    }
}

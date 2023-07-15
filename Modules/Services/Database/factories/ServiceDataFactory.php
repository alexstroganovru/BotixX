<?php

namespace Modules\Services\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Services\Entities\ServiceData;

final class ServiceDataFactory extends Factory
{
    protected $model = ServiceData::class;

    public function definition(): array
    {
        return [
            'data' => [$this->faker->words(random_int(3, 10), asText: true)],
        ];
    }
}

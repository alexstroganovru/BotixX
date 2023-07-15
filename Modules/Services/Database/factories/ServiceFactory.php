<?php

namespace Modules\Services\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Services\Entities\Service;
use Modules\Services\Enums\ServiceProviderEnum;
use Str;

final class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'provider' => $this->faker->randomElement(ServiceProviderEnum::cases()),
            'token' => Str::random(),
        ];
    }
}

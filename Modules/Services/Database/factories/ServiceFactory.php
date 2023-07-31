<?php

namespace Modules\Services\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Services\Entities\Service;
use Modules\Services\Enums\Service\ServiceProviderEnum;

final class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $providers = ServiceProviderEnum::cases();

        return [
            'provider' => $providers[array_rand($providers)],
            'token' => Str::random(),
        ];
    }
}

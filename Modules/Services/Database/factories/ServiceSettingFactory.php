<?php

namespace Modules\Services\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Services\Entities\ServiceSetting;

final class ServiceSettingFactory extends Factory
{
    protected $model = ServiceSetting::class;

    public function definition(): array
    {
        return [
            'config' => [
                $this->faker->words(random_int(3, 10)),
            ],
        ];
    }
}

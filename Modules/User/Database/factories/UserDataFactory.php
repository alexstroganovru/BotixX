<?php

namespace Modules\User\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Entities\User\UserData;

final class UserDataFactory extends Factory
{
    protected $model = UserData::class;

    public function definition(): array
    {
        return [
            'username' => $this->faker->userName(),

            'name' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
        ];
    }
}

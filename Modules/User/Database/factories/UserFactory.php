<?php

namespace Modules\User\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Entities\User;
use Str;

final class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'username' => $this->faker->userName(),

            'name' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),

            'phone' => '+7999'.random_int(1000000, 9999999),
            'email' => $this->faker->unique()->safeEmail(),

            'telegram_id' => null,

            'password' => Str::random(8),
        ];
    }
}

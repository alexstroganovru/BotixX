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
            'telegram_id' => random_int(1000000000000000, 9999999999999999),

            'phone' => '+7999'.random_int(1000000, 9999999),
            'email' => $this->faker->unique()->safeEmail(),

            'username' => $this->faker->userName(),

            'name' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),

            'password' => Str::random(8),
        ];
    }
}

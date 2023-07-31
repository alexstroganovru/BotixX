<?php

namespace Modules\User\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;
use Str;

final class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $statuses = UserStatusEnum::cases();

        return [
            'telegram_id' => random_int(1000000000000000, 9999999999999999),

            'phone' => '+7999'.random_int(1000000, 9999999),
            'email' => $this->faker->unique()->safeEmail(),

            'password' => Str::random(8),

            'status' => $statuses[array_rand($statuses)],
        ];
    }
}

<?php

namespace Modules\Bot\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Bot\Entities\Bot\BotData;

final class BotDataFactory extends Factory
{
    protected $model = BotData::class;

    public function definition(): array
    {
        return [
            'token' => Str::random(),
            'title' => $this->faker->title,
            'description' => $this->faker->text,
            'config' => [],
            'commands' => [],
        ];
    }
}

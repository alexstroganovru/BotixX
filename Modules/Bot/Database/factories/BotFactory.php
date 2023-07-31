<?php

namespace Modules\Bot\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;

final class BotFactory extends Factory
{
    protected $model = Bot::class;

    public function definition(): array
    {
        $types = BotTypeEnum::cases();
        $providers = BotProviderEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'provider' => $providers[array_rand($providers)],
        ];
    }
}

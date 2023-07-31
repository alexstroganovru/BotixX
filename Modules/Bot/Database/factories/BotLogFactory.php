<?php

declare(strict_types=1);

namespace Modules\Bot\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Bot\Entities\Bot\BotLog;
use Modules\Bot\Enums\Bot\BotLogTypeEnum;

class BotLogFactory extends Factory
{
    protected $model = BotLog::class;

    public function definition(): array
    {
        $types = BotLogTypeEnum::cases();

        return [
            'type' => $types[array_rand($types)],
            'data' => [],
        ];
    }
}

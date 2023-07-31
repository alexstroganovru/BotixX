<?php

namespace Modules\BotixxBot\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;

class BotixxBotDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /** @var Bot $bot */
        $bot = Bot::query()->create([
            'type' => BotTypeEnum::BOTIXX,
            'provider' => BotProviderEnum::TELEGRAM,
        ]);
        $bot->data()->create([
            'token' => config('bot_botixx.token'),
            'title' => 'BotixX.Main',
        ]);
    }
}

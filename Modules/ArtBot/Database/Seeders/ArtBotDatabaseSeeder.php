<?php

namespace Modules\ArtBot\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;

class ArtBotDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /** @var Bot $bot */
        $bot = Bot::query()->create([
            'type' => BotTypeEnum::ART_BOT,
            'provider' => BotProviderEnum::TELEGRAM,
        ]);
        $bot->data()->create([
            'token' => config('bot_artbot.token'),
            'title' => 'BotixX.ArtBot',
        ]);
    }
}

<?php

declare(strict_types=1);

namespace Modules\Services\Enums;

use Modules\Services\Enums\Actions\MidJourney\MidJourneyActionsEnum;
use Modules\Services\Enums\Actions\OpenAI\OpenAiDallEActionsEnum;
use Modules\Services\Enums\Actions\OpenAI\OpenAiGPTActionsEnum;
use Modules\Services\Enums\Actions\Telegram\TelegramActionsEnum;

enum ServiceProviderEnum: int
{
    case Telegram = 0;
    case MidJourney = 1;
    case OpenAI_GPT = 2;
    case OpenAI_DallE = 3;

    public static function allActions(): array
    {
        return [
            self::Telegram->value => TelegramActionsEnum::cases(),
            self::MidJourney->value => MidJourneyActionsEnum::cases(),
            self::OpenAI_GPT->value => OpenAiGPTActionsEnum::cases(),
            self::OpenAI_DallE->value => OpenAiDallEActionsEnum::cases(),
        ];
    }

    public function actions(): array
    {
        return match ($this) {
            self::Telegram => TelegramActionsEnum::cases(),
            self::MidJourney => MidJourneyActionsEnum::cases(),
            self::OpenAI_GPT => OpenAiGPTActionsEnum::cases(),
            self::OpenAI_DallE => OpenAiDallEActionsEnum::cases(),
        };
    }
}

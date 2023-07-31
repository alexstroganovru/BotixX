<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Service;

use InvalidArgumentException;
use Modules\Services\ExtServices\AI\MidJourney\Enums\MidJourneyActionEnum;
use Modules\Services\ExtServices\AI\OpenAI\DallE\Enums\OpenAiDallEActionEnum;
use Modules\Services\ExtServices\AI\OpenAI\GPT\Enums\OpenAiGPTActionEnum;
use Modules\Services\ExtServices\Messages\Discord\Enums\DiscordActionEnum;
use Modules\Services\ExtServices\Messages\Telegram\Enums\TelegramActionEnum;

enum ServiceProviderEnum: int
{
    case TELEGRAM = 0;
    case DISCORD = 1;
    case MID_JOURNEY = 2;
    case OPENAI_GPT = 3;
    case OPENAI_DALL_E = 4;
    case GOOGLE_BARD = 5;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'tg', 'telegram' => self::TELEGRAM,
            'discord' => self::DISCORD,
            'mj', 'midjourney', 'midJourney', 'mid_journey' => self::MID_JOURNEY,
            'gpt', 'gpt-3', 'gpt_3', 'gpt-3.5', 'gpt_3.5',
            'gpt-4', 'gpt_4', 'openai-gpt', 'openai_gpt' => self::OPENAI_GPT,
            'dalle', 'dall-e', 'dall_e', 'openai-dalle', 'openai_dalle', 'openai_dall_e' => self::OPENAI_DALL_E,
            'bard', 'googlebard', 'googleBard', 'google-bard', 'google_bard' => self::GOOGLE_BARD,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::TELEGRAM => 'telegram',
            self::DISCORD => 'discord',
            self::MID_JOURNEY => 'mid_journey',
            self::OPENAI_GPT => 'openai_gpt',
            self::OPENAI_DALL_E => 'openai_dall_e',
            self::GOOGLE_BARD => 'google_bard',
            default => throw new InvalidArgumentException(),
        };
    }

    public static function AllActions(): array
    {
        return [
            self::TELEGRAM->value => TelegramActionEnum::cases(),
            self::DISCORD->value => DiscordActionEnum::cases(),
            self::MID_JOURNEY->value => MidJourneyActionEnum::cases(),
            self::OPENAI_GPT->value => OpenAiGPTActionEnum::cases(),
            self::OPENAI_DALL_E->value => OpenAiDallEActionEnum::cases(),
        ];
    }

    public function actions(): array
    {
        return match ($this) {
            self::TELEGRAM => TelegramActionEnum::cases(),
            self::DISCORD => DiscordActionEnum::cases(),
            self::MID_JOURNEY => MidJourneyActionEnum::cases(),
            self::OPENAI_GPT => OpenAiGPTActionEnum::cases(),
            self::OPENAI_DALL_E => OpenAiDallEActionEnum::cases(),
        };
    }
}

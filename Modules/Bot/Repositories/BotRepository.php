<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\Bot\Contracts\BotConfigContract;
use Modules\Bot\Contracts\BotRepositoryContract;
use Modules\Bot\Enums\BotsEnum;
use Modules\Bot\Exceptions\BotNotFoundException;

final readonly class BotRepository extends BaseRepository implements BotRepositoryContract
{
    public static function getDefaultBot(): BotsEnum
    {
        return config('bot.default');
    }

    public static function getAllBotConfig(): array
    {
        $artConfig = ArtBotRepository::getConfig();

        return [
            $artConfig->getSlug() => $artConfig,
        ];
    }

    public static function getAllBotConfigByArray(): array
    {
        return collect(self::getAllBotConfig())
            ->map(static fn (BotConfigContract $botConfig): array => $botConfig->toArray())
            ->toArray();
    }

    // ---

    public function getById(int $id): BotsEnum
    {
        return BotsEnum::from($id);
    }

    public function getBySlug(string $slug): BotsEnum
    {
        return BotsEnum::fromSlug($slug);
    }

    public function getByToken(string $token): BotsEnum
    {
        /** @var BotConfigContract $botConfig */
        $botConfig = collect(self::getAllBotConfig())
            ->firstWhere(fn (BotConfigContract $botConfig) => $botConfig->token === $token);

        ! $botConfig && throw new BotNotFoundException();

        return $botConfig->getBot();
    }
}

<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\Bot\Contracts\BotConfigContract;
use Modules\Bot\Contracts\BotRepositoryContract;
use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Exceptions\BotNotFoundException;

final readonly class BotRepository extends BaseRepository implements BotRepositoryContract
{
    public static function getDefaultBot(): BotEnum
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

    public static function getCommandGroups(): array
    {
        return [
        ];
    }

    // ---

    public function getById(int $id): BotEnum
    {
        return BotEnum::from($id);
    }

    public function getBySlug(string $slug): BotEnum
    {
        return BotEnum::fromSlug($slug);
    }

    public function getByToken(string $token): BotEnum
    {
        /** @var BotConfigContract $botConfig */
        $botConfig = collect(self::getAllBotConfig())
            ->firstWhere(fn (BotConfigContract $botConfig) => $botConfig->token === $token);

        ! $botConfig && throw new BotNotFoundException();

        return $botConfig->getBot();
    }
}

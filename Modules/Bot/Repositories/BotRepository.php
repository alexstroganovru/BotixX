<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\Bot\Commands\AI\MidJourney\InitMidJourneyCommand;
use Modules\Bot\Commands\Base\ChatsCommand;
use Modules\Bot\Commands\Base\DevCommand;
use Modules\Bot\Commands\Base\HelpCommand;
use Modules\Bot\Commands\Base\StartCommand;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotConfigContract;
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

    public static function getCommands(): array
    {
        return [
            StartCommand::class,
            ChatsCommand::class,
            HelpCommand::class,
            DevCommand::class,
        ];
    }

    public static function getCommandGroups(): array
    {
        return [
            'midJourney' => [
                InitMidJourneyCommand::class,
            ],
        ];
    }

    public static function getSharedCommands(): array
    {
        return [
            'dev' => DevCommand::class,
        ];
    }

    // ---

    public function findById(int $id): BotEnum
    {
        return BotEnum::from($id);
    }

    public function findBySlug(string $slug): BotEnum
    {
        return BotEnum::fromSlug($slug);
    }

    public function findByToken(string $token): BotEnum
    {
        /** @var BotConfigContract $botConfig */
        $botConfig = collect(self::getAllBotConfig())
            ->firstWhere(fn (BotConfigContract $botConfig) => $botConfig->token === $token);

        ! $botConfig && throw new BotNotFoundException();

        return $botConfig->getBot();
    }
}

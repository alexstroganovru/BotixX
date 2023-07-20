<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\Bot\Commands\AI\MidJourney\InitCommand as MidJourneyInitCommand;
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

    public static function getCommandGroups(): array
    {
        return [
            'midJourney' => [
                MidJourneyInitCommand::class,
            ],
            /* // Group Type: 1
               'commmon' => [
                    Acme\Project\Commands\TodoCommand::class,
                    Acme\Project\Commands\TaskCommand::class,
               ],
            */

            /* // Group Type: 2
               'subscription' => [
                    'start', // Shared Command Name.
                    'stop', // Shared Command Name.
               ],
            */

            /* // Group Type: 3
                'auth' => [
                    Acme\Project\Commands\LoginCommand::class,
                    Acme\Project\Commands\SomeCommand::class,
                ],

                'stats' => [
                    Acme\Project\Commands\UserStatsCommand::class,
                    Acme\Project\Commands\SubscriberStatsCommand::class,
                    Acme\Project\Commands\ReportsCommand::class,
                ],

                'admin' => [
                    'auth', // Command Group Name.
                    'stats' // Command Group Name.
                ],
            */

            /* // Group Type: 4
               'myBot' => [
                    'admin', // Command Group Name.
                    'subscription', // Command Group Name.
                    'status', // Shared Command Name.
                    'Acme\Project\Commands\BotCommand' // Full Path to Command Class.
               ],
            */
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

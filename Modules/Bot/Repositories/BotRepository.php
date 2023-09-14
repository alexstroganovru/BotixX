<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Modules\Bot\Commands\AI\MidJourney\MidJourneyAutoCommand;
use Modules\Bot\Commands\AI\MidJourney\MidJourneyCommand;
use Modules\Bot\Commands\AI\MidJourney\MidJourneyInitCommand;
use Modules\Bot\Commands\AI\OpenAi\GPT\v3\OpenAiGpt3AutoCommand;
use Modules\Bot\Commands\AI\OpenAi\GPT\v3\OpenAiGpt3Command;
use Modules\Bot\Commands\AI\OpenAi\GPT\v3\OpenAiGpt3InitCommand;
use Modules\Bot\Commands\AI\OpenAi\GPT\v4\OpenAiGpt4AutoCommand;
use Modules\Bot\Commands\AI\OpenAi\GPT\v4\OpenAiGpt4Command;
use Modules\Bot\Commands\AI\OpenAi\GPT\v4\OpenAiGpt4InitCommand;
use Modules\Bot\Commands\Base\DevCommand;
use Modules\Bot\Commands\Base\HelpCommand;
use Modules\Bot\Commands\Base\StopCommand;
use Modules\Bot\Contracts\Data\Entity\Bot\AddBotLogRequestContract;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotRequestContract;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotWithDataRequestContract;
use Modules\Bot\Contracts\Repository\BotDataRepositoryContract;
use Modules\Bot\Contracts\Repository\BotLogRepositoryContract;
use Modules\Bot\Contracts\Repository\BotParticipantRepositoryContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Repository\Trait\HasStatus;
use Modules\Bot\Contracts\Service\BotConfigContract;
use Modules\Bot\Data\Model\Bot\CreateBotDataRequest;
use Modules\Bot\Data\Model\Bot\CreateBotRequest;
use Modules\Bot\Data\Model\Bot\CreateBotWithDataRequest;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotLog;
use Modules\Bot\Exceptions\Model\Bot\BotNotCreated;
use Modules\Bot\Exceptions\Model\Bot\BotNotFound;
use Modules\Bot\Repositories\Traits\HasStatus as HasStatusTrait;
use Throwable;

readonly class BotRepository extends BaseRepository implements BotRepositoryContract, HasStatus
{
    use HasStatusTrait;

    public function __construct(
        public BotParticipantRepositoryContract $participant,
        public BotDataRepositoryContract $data,
        public BotLogRepositoryContract $log,
    ) {
    }

    public static function getAllBotConfig(): array
    {
        return Bot::query()->with('data')->get()
            ->mapWithKeys(static fn (Bot $bot): array => [$bot->slug => $bot->config])
            ->filter()->toArray();
    }

    public static function getAllBotConfigByArray(): array
    {
        return collect(self::getAllBotConfig())
            ->map(static fn (BotConfigContract $bot): array => $bot->toArray())
            ->toArray();
    }

    // ---

    public static function getCommandList(): array
    {
        return [
            HelpCommand::class,
            DevCommand::class,
            StopCommand::class,
        ];
    }

    public static function getCallbackCommandList(): array
    {
        return [
        ];
    }

    public static function getCallbackCommandCommand(string $command): ?array
    {
        return self::getCallbackCommandList()[$command] ?? null;
    }

    public static function getGroupCommandList(): array
    {
        return [
            'midJourney' => [
                MidJourneyCommand::class,
                MidJourneyInitCommand::class,
                MidJourneyAutoCommand::class,
            ],
            'gpt3' => [
                OpenAiGpt3Command::class,
                OpenAiGpt3InitCommand::class,
                OpenAiGpt3AutoCommand::class,
            ],
            'gtp4' => [
                OpenAiGpt4Command::class,
                OpenAiGpt4InitCommand::class,
                OpenAiGpt4AutoCommand::class,
            ],
        ];
    }

    public static function getGroupCommand(string $command): ?array
    {
        return self::getGroupCommandList()[$command] ?? null;
    }

    public static function getSharedCommandList(): array
    {
        return [
            'dev' => DevCommand::class,
        ];
    }

    public static function getSharedCommand(string $command): ?string
    {
        return self::getSharedCommandList()[$command] ?? null;
    }

    // ---

    public function participant(): BotParticipantRepositoryContract
    {
        return $this->participant;
    }

    public function data(): BotDataRepositoryContract
    {
        return $this->data;
    }

    public function log(): BotLogRepositoryContract
    {
        return $this->log;
    }

    // ---

    public function existsBy(int|string|Bot $bot): bool
    {
        if ($bot instanceof Bot) {
            return $this->existsByEntity($bot);
        }

        if (isUuid($bot)) {
            return $this->existsById($bot);
        }

        if (is_string($bot)) {
            return $this->existsByToken($bot);
        }

        return false;
    }

    public function existsById(string $bot_id): bool
    {
        return Bot::query()->whereKey($bot_id)->exists();
    }

    public function existsByEntity(Bot $bot): bool
    {
        return $this->existsById($bot->getKey());
    }

    public function existsBySlug(string $slug): bool
    {
        return Bot::query()->whereHas('data', static fn (Builder $query): Builder => $query->where('slug', $slug))
            ->exists();
    }

    public function existsByToken(string $token): bool
    {
        return Bot::query()->whereHas('data', static fn (Builder $query): Builder => $query->where('token', $token))
            ->exists();
    }

    public function findBy(int|string|Bot $bot): Bot
    {
        if ($bot instanceof Bot) {
            return $this->findByEntity($bot);
        }

        if (isUuid($bot)) {
            return $this->findById($bot);
        }

        if (is_string($bot)) {
            return $this->findByToken($bot);
        }

        throw new BotNotFound();
    }

    public function findById(string $bot_id): Bot
    {
        return Bot::query()->findOr($bot_id, static fn () => throw new BotNotFound());
    }

    public function findByEntity(Bot $bot): Bot
    {
        return $this->findById($bot->getKey());
    }

    public function findBySlug(string $slug): Bot
    {
        return Bot::query()->whereHas('data', static fn (Builder $query): Builder => $query->where('slug', $slug))
            ->firstOr(static fn () => throw new BotNotFound());
    }

    public function findByToken(string $token): Bot
    {
        return Bot::query()->whereHas('data', static fn (Builder $query): Builder => $query->where('token', $token))
            ->firstOr(static fn () => throw new BotNotFound());
    }

    public function create(array|CreateBotRequestContract $request): Bot
    {
        is_array($request) && $request = CreateBotRequest::from($request);

        try {
            return DB::transaction(static fn (): Bot => Bot::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new BotNotCreated();
        }
    }

    public function createWithData(array|CreateBotWithDataRequestContract $request): Bot
    {
        is_array($request) && $request = CreateBotWithDataRequest::from($request);

        try {
            return DB::transaction(function () use ($request): Bot {
                $bot = $this->create(CreateBotRequest::from($request));

                $this->data()->create($bot, CreateBotDataRequest::from($request));

                return $bot;
            });
        } catch (Throwable) {
            throw new BotNotCreated();
        }
    }

    public function addLog(Bot $bot, array|AddBotLogRequestContract $request): ?BotLog
    {
        return $this->log()->add($bot, $request);
    }
}

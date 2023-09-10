<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Contracts\Data\Entity\Bot\AddBotLogRequestContract;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotRequestContract;
use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotWithDataRequestContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotLog;

interface BotRepositoryContract
{
    public function participant(): BotParticipantRepositoryContract;

    public function data(): BotDataRepositoryContract;

    public function log(): BotLogRepositoryContract;

    // ---

    public static function getAllBotConfig(): array;

    public static function getAllBotConfigByArray(): array;

    public static function getCommandList(): array;

    public static function getCallbackCommandList(): array;

    public static function getGroupCommandList(): array;

    public static function getGroupCommand(string $command, bool $cache = true): ?array;

    public static function getSharedCommandList(): array;

    public static function getSharedCommand(string $command, bool $cache = true): ?string;

    public function existsBy(int|string|Bot $bot): bool;

    public function existsById(string $bot_id): bool;

    public function existsByEntity(Bot $bot): bool;

    public function existsBySlug(string $slug): bool;

    public function existsByToken(string $token): bool;

    public function findBy(int|string|Bot $bot): Bot;

    public function findById(string $bot_id): Bot;

    public function findByEntity(Bot $bot): Bot;

    public function findBySlug(string $slug): Bot;

    public function findByToken(string $token): Bot;

    public function create(array|CreateBotRequestContract $request): Bot;

    public function createWithData(array|CreateBotWithDataRequestContract $request): Bot;

    public function addLog(Bot $bot, array|AddBotLogRequestContract $request): ?BotLog;
}

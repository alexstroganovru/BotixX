<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Contracts\Data\Bot\AddBotLogRequestContract;
use Modules\Bot\Contracts\Data\Bot\CreateBotRequestContract;
use Modules\Bot\Contracts\Data\Bot\CreateBotWithDataRequestContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotLog;

interface BotRepositoryContract
{
    public static function getAllBotConfig(): array;

    public static function getAllBotConfigByArray(): array;

    public static function getCommands(): array;

    public static function getCommandGroups(): array;

    public static function getSharedCommands(): array;

    public function findBy(int|string|Bot $bot): Bot;

    public function findById(string $bot_id): Bot;

    public function findByEntity(Bot $bot): Bot;

    public function findBySlug(string $slug): Bot;

    public function findByToken(string $token): Bot;

    public function create(array|CreateBotRequestContract $request): Bot;

    public function createWithData(array|CreateBotWithDataRequestContract $request): Bot;

    public function addLog(Bot $bot, array|AddBotLogRequestContract $request): ?BotLog;
}

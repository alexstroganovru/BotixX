<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Enums\BotEnum;

interface BotRepositoryContract
{
    public static function getDefaultBot(): BotEnum;

    public static function getAllBotConfig(): array;

    public static function getAllBotConfigByArray(): array;

    public static function getCommands(): array;

    public static function getCommandGroups(): array;

    public static function getSharedCommands(): array;

    public function findById(int $id): BotEnum;

    public function findBySlug(string $slug): BotEnum;

    public function findByToken(string $token): BotEnum;
}

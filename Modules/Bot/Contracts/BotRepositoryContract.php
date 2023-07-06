<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

use Modules\Bot\Enums\BotEnum;

interface BotRepositoryContract
{
    public static function getDefaultBot(): BotEnum;

    public static function getAllBotConfig(): array;

    public static function getAllBotConfigByArray(): array;

    public function getById(int $id): BotEnum;

    public function getBySlug(string $slug): BotEnum;

    public function getByToken(string $token): BotEnum;
}

<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

use Modules\Bot\Enums\BotsEnum;

interface BotRepositoryContract
{
    public static function getDefaultBot(): BotsEnum;

    public static function getAllBotConfig(): array;

    public static function getAllBotConfigByArray(): array;

    public function getById(int $id): BotsEnum;

    public function getBySlug(string $slug): BotsEnum;

    public function getByToken(string $token): BotsEnum;
}

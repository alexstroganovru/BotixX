<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

interface BaseBotRepositoryContract
{
    public function auth(): void;
}

<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Action\Traits;

trait MenuCommands
{
    public function getMenuCommands(): array
    {
        return $this->client->getMyCommands();
    }
}

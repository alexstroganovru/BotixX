<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

use Illuminate\Support\Collection;

interface ListMessageContract extends KeyboardMessageContract, MessageContract
{
    public function setList(array|Collection $list): self;

    public function getList(): Collection;
}

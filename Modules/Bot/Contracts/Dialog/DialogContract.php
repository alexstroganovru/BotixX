<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Dialog;

interface DialogContract
{
    public function run(): void;
}

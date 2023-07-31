<?php

declare(strict_types=1);

namespace App\Contracts\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

interface HasLog
{
    public function logList(): HasMany;

    public function log(): HasOne;
}

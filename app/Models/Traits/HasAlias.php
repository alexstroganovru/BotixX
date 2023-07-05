<?php

namespace App\Models\Traits;

trait HasAlias
{
    public function getAlias(): string
    {
        return self::MORPH_ALIAS;
    }
}

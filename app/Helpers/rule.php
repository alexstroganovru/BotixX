<?php

if (! function_exists('enumRule')) {
    function enumRule(string $enumClassname): string
    {
        return 'in:'.implode(',', array_map(static fn ($item) => $item->value, $enumClassname::cases()));
    }
}

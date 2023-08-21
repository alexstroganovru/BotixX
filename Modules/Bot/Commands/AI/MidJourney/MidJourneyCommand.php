<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\MidJourney;

class MidJourneyCommand extends AbstractMidJourneyCommand
{
    protected string $name = 'midjourney';

    protected array $aliases = ['mj'];

    protected string $description = 'Mid-Journey';

    protected string $pattern = '{command} {text}';
}

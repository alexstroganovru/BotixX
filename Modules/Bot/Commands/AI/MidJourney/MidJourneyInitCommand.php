<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\AI\MidJourney;

class MidJourneyInitCommand extends AbstractMidJourneyCommand
{
    protected string $name = 'mji';

    protected string $description = 'Init Mid-Journey';

    protected string $pattern = '{apiKey} {channel_id} {?user_id} {?guild_id}';
}

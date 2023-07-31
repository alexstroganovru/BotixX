<?php

declare(strict_types=1);

namespace Modules\DefaultBot\Repositories;

use Modules\Bot\Repositories\AbstractBotRepository;
use Modules\DefaultBot\Contracts\Repository\DefaultBotRepositoryContract;

final readonly class DefaultBotRepository extends AbstractBotRepository implements DefaultBotRepositoryContract
{
}

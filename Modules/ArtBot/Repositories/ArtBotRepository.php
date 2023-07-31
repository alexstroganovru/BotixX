<?php

declare(strict_types=1);

namespace Modules\ArtBot\Repositories;

use Modules\ArtBot\Contracts\Repository\ArtBotRepositoryContract;
use Modules\Bot\Repositories\AbstractBotRepository;

final readonly class ArtBotRepository extends AbstractBotRepository implements ArtBotRepositoryContract
{
}

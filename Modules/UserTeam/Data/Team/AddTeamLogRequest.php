<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use App\Data\BaseData;
use Modules\UserTeam\Contracts\Data\Team\AddTeamLogRequestContract;
use Modules\UserTeam\Enums\Team\TeamLogTypeEnum;

final class AddTeamLogRequest extends BaseData implements AddTeamLogRequestContract
{
    public function __construct(
        public readonly ?TeamLogTypeEnum $type = TeamLogTypeEnum::DEFAULT,
        public readonly array $data = [],
    ) {
    }
}

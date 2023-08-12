<?php

namespace Modules\UserTeam\Jobs;

use App\Jobs\AbstractJob;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Data\Team\AddTeamLogRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamLogTypeEnum;

final class AddLogToTeam extends AbstractJob
{
    public function __construct(
        public readonly Team $team,
        public readonly array $data,
        public readonly ?TeamLogTypeEnum $type = TeamLogTypeEnum::DEFAULT,
    ) {
    }

    public function handle(TeamRepositoryContract $repository): void
    {
        $repository->addLog(
            $this->team,
            AddTeamLogRequest::from([
                'type' => $this->type,
                'data' => $this->data,
            ])
        );
    }
}

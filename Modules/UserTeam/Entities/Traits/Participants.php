<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;

trait Participants
{
    public function owners(): Builder
    {
        return $this->participantList()->owner();
    }

    public function admins(): Builder
    {
        return $this->participantList()->admin();
    }

    public function moderators(): Builder
    {
        return $this->participantList()->moderator();
    }

    public function promptEngineers(): Builder
    {
        return $this->participantList()->promptEngineer();
    }

    public function users(): Builder
    {
        return $this->participantList()->user();
    }

    public function guests(): Builder
    {
        return $this->participantList()->guest();
    }

    public function participant(): HasOne
    {
        return $this->participantList()->one();
    }

    public function participantList(): HasMany
    {
        return $this->hasMany(TeamParticipant::class, 'team_id')->latest();
    }
}

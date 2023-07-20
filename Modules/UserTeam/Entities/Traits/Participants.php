<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\UserTeam\Entities\TeamParticipant;

trait Participants
{
    public function owner(): Builder
    {
        return $this->participant()->owner();
    }

    public function admins(): Builder
    {
        return $this->participants()->admin();
    }

    public function moderators(): Builder
    {
        return $this->participants()->moderator();
    }

    public function prompt_engineers(): Builder
    {
        return $this->participants()->prompt_engineer();
    }

    public function users(): Builder
    {
        return $this->participants()->user();
    }

    public function guests(): Builder
    {
        return $this->participants()->guest();
    }

    public function participant(): HasOne
    {
        return $this->participants()->one();
    }

    public function participants(): HasMany
    {
        return $this->hasMany(TeamParticipant::class, 'team_id')->latest();
    }
}

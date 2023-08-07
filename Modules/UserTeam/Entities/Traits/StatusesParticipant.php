<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipantStatus;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;

/**
 * @method static byStatus(TeamParticipantStatusEnum $status)
 * @method static active()
 * @method static muted()
 * @method static demoted()
 * @method static banned()
 */
trait StatusesParticipant
{
    public function initializeStatusesParticipant(): void
    {
        $this->fillable[] = 'status';
        $this->casts['status'] = TeamParticipantStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(TeamParticipantStatus::class, 'participant_id')->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamParticipantStatusEnum::ACTIVE);
    }

    public function scopeMuted(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamParticipantStatusEnum::MUTED);
    }

    public function scopeDemoted(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamParticipantStatusEnum::DEMOTED);
    }

    public function scopeBanned(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamParticipantStatusEnum::MUTED);
    }

    protected static function bootStatusesParticipant(): void
    {
        static::saved(static function (TeamParticipant $participant): void {
            $participant->isDirty('status') &&
            $participant->statusList()->create(['status' => $participant->status]);
        });
    }

    private function scopeByStatus(Builder $query, TeamParticipantStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}

<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use App\Models\Traits\Language;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamDataRequestContract;
use Modules\UserTeam\Database\factories\TeamDataFactory;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

class TeamData extends BaseModel
{
    use CreatedAt;
    use HasFactory;
    use HasUser;
    use Language;

    public const CACHE_SETTING_TIME = (60 * 15);

    protected $fillable = [
        'type',

        'title',
        'default_role',

        'config',
    ];

    protected $guarded = ['uuid', 'team_id', 'user_id', 'type'];

    protected $hidden = ['uuid', 'config', 'team_id', 'user_id', 'pivot'];

    protected $casts = [
        'type' => TeamTypeEnum::class,
        'default_role' => TeamParticipantRoleEnum::class,
        'config' => 'array',
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    protected $appends = ['setting'];

    public function getSettingAttribute(): ?CreateTeamDataRequestContract
    {
        return Cache::remember(
            'team.'.$this->getKey().'.setting',
            self::CACHE_SETTING_TIME,
            fn (): ?CreateTeamDataRequestContract => $this->getSetting(),
        );
    }

    public function getSetting(): ?CreateTeamDataRequestContract
    {
        return null; // TODO: Add change array to Data
    }

    protected static function boot(): void
    {
        parent::boot();

        self::saving(static function (self $model): void {
            // TODO: An incomprehensible error when appends adds fields to the query when adding
            unset($model->setting);
        });
    }

    protected static function newFactory(): TeamDataFactory
    {
        return TeamDataFactory::new();
    }
}

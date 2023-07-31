<?php

declare(strict_types=1);

namespace Modules\Bot\Entities\Bot;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Modules\Bot\Enums\Bot\BotStatusEnum;

class BotStatus extends BaseModel
{
    use CreatedAt;
    use HasUser;

    protected $fillable = ['status'];

    protected $casts = ['status' => BotStatusEnum::class];
}

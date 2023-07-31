<?php

declare(strict_types=1);

namespace Modules\User\Entities\User;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Modules\User\Enums\User\UserStatusEnum;

class UserStatus extends BaseModel
{
    use CreatedAt;
    use HasUser;

    protected $fillable = ['status'];

    protected $casts = ['status' => UserStatusEnum::class];
}

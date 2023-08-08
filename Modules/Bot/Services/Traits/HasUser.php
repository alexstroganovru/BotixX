<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Traits;

use Modules\User\Entities\User\User;

trait HasUser
{
    public function setUser(User $user): self
    {
        $this->user = $user;

        auth()->login($user);

        return $this;
    }
}

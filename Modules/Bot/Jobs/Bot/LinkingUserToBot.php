<?php

namespace Modules\Bot\Jobs\Bot;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Bot\Contracts\Repository\BotParticipantRepositoryContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Entities\User\User;

final class LinkingUserToBot implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(BotParticipantRepositoryContract $repository, Bot $bot, User $user): void
    {
        ! $repository->exists($bot, $user) &&
        $repository->attach($bot, $user);
    }
}

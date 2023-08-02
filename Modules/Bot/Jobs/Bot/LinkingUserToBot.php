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

final readonly class LinkingUserToBot implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private BotParticipantRepositoryContract $repository,
    ) {
    }

    public function handle(Bot $bot, User $user): void
    {
        ! $this->repository->exists($bot, $user) &&
        $this->repository->attach($bot, $user);
    }
}

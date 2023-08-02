<?php

declare(strict_types=1);

namespace Modules\Bot\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Bot\Contracts\Repository\BotParticipantRepositoryContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Entities\User\User;
use Throwable;

readonly class BotParticipantRepository extends BaseRepository implements BotParticipantRepositoryContract
{
    public function exists(Bot $bot, User $user): bool
    {
        return $bot->participantList()->where('user_id', $user->getKey())->exists();
    }

    public function attach(Bot $bot, User $user): void
    {
        try {
            DB::transaction(static fn () => $bot->participantList()->attach($user, ['created_at' => now()]));
        } catch (Throwable $e) {
            report($e);
        }
    }
}

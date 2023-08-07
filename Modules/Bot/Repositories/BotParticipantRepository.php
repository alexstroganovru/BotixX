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
    public function existsBy(Bot $bot, string|User $user): bool
    {
        if ($user instanceof User) {
            return $this->existsByEntity($bot, $user);
        }

        return $this->existsById($bot, $user);
    }

    public function existsById(Bot $bot, string $userId): bool
    {
        return $bot->participantList()->where('user_id', $userId)->exists();
    }

    public function existsByEntity(Bot $bot, User $user): bool
    {
        return $this->existsById($bot, $user->getKey());
    }

    public function attach(Bot $bot, User $user): void
    {
        try {
            DB::transaction(static fn () => $bot->participantList()->attach($user));
        } catch (Throwable $e) {
            report($e);
        }
    }
}

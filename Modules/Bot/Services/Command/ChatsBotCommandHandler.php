<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command;

use AlexStroganovRu\TelegramBotDialogs\Laravel\Stores\RedisStoreAdapter;
use AlexStroganovRu\TelegramBotDialogs\Storages\Store as DialogStore;
use Modules\ArtBot\Exceptions\Command\ChatAutoServiceOnNotFound;
use Modules\ArtBot\Exceptions\Command\ChatDialogOnNotFound;
use Modules\Bot\Contracts\Service\Command\ChatsBotCommandHandlerContract;
use Modules\UserTeam\Entities\Team\Team;

class ChatsBotCommandHandler implements ChatsBotCommandHandlerContract
{
    use Traits\CommandHandler;

    public function closeChatDialogs(Team $team): void
    {
        $store = $this->makeRedisDialogStore();

        ! $store->has($team->provider_id) && throw new ChatDialogOnNotFound();

        $store->delete($team->provider_id);
    }

    public function disablingChatAutoService(Team $team): void
    {
        // TODO: Add disabling auto-service

        throw new ChatAutoServiceOnNotFound();
    }

    private function makeRedisDialogStore(): DialogStore
    {
        $connection = app()->make('redis')->connection(config('telegramdialogs.stores.redis.connection'));

        return new RedisStoreAdapter($connection);
    }
}

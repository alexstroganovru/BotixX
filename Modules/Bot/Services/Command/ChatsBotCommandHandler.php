<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command;

use AlexStroganovRu\TelegramBotDialogs\Laravel\Stores\RedisStoreAdapter;
use AlexStroganovRu\TelegramBotDialogs\Storages\Store as DialogStore;
use Modules\Bot\Contracts\Data\Job\Bot\Dialoging\OpenDialogRequestContract;
use Modules\Bot\Contracts\Service\Command\ChatsBotCommandHandlerContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Exceptions\Command\Stop\ChatAutoServiceOnNotFound;
use Modules\Bot\Exceptions\Command\Stop\ChatDialogOnNotFound;
use Modules\Bot\Services\Provider\BotProviderManager;
use Modules\UserTeam\Entities\Team\Team;

class ChatsBotCommandHandler implements ChatsBotCommandHandlerContract
{
    use Traits\CommandHandler;

    public function startDialog(OpenDialogRequestContract $request): void
    {
        $this->makeBotProvider()->dialoging()->openDialog($request);
    }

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

    private function makeBotProvider(): BotProviderContract
    {
        return BotProviderManager::bot($this->getBot());
    }

    private function makeRedisDialogStore(): DialogStore
    {
        $connection = app()->make('redis')->connection(config('telegramdialogs.stores.redis.connection'));

        return new RedisStoreAdapter($connection);
    }
}

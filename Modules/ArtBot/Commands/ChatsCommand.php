<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands;

use Modules\ArtBot\Data\Chats\GetChatRequest;
use Modules\ArtBot\Data\Chats\GetChatsRequest;
use Modules\ArtBot\Dialogs\Chats\AddNewServiceDialog;
use Modules\ArtBot\Dialogs\Chats\ChatServiceListDialog;
use Modules\ArtBot\Dialogs\Chats\ChatSettingsDialog;
use Modules\ArtBot\Enums\Command\ChatsMethodEnum;
use Modules\ArtBot\Exceptions\Command\ChatMethodNotFound;
use Modules\ArtBot\Messages\Alert\Chat\ChatStatisticNotImplementedAlert;
use Modules\ArtBot\Messages\Chats\ChatListMessage;
use Modules\ArtBot\Messages\Chats\ChatMessage;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Contracts\Command\CommandForPrivate;

class ChatsCommand extends AbstractCommand implements CommandForPrivate
{
    protected string $name = 'chats';

    protected string $description = 'Shows chats that the user can manage';

    protected string $pattern = '{slug} {method}';

    protected bool $removeReplyMessage = true;

    public function runToPrivate(): void
    {
        $this->typing();

        $arguments = GetChatsRequest::validateAndCreate($this->getArguments());

        if (! empty($arguments->slug)) {
            $this->getChatMessage(GetChatRequest::from($arguments));
            return;
        }

        $this->getChatListMessage();
    }

    private function getChatListMessage(): void
    {
        $chats = $this->botService->commandHandler()->chats()->getChats($this->user);

        $this->sendMessage(new ChatListMessage(list: $chats));
    }

    private function getChatMessage(GetChatRequest $request): void
    {
        $chat = $this->botService->commandHandler()->chats()->getChat($this->user, $request);

        if ($request->method) {
            $this->getChatMessageMethod($request->method);
            return;
        }

        $this->sendMessage(
            (new ChatMessage())->setReplace(['title' => $chat->data->title])
                ->setReplaceButtons(['ID' => $chat->getSlug()])
        );
    }

    private function getChatMessageMethod(ChatsMethodEnum $method): void
    {
        match ($method) {
            ChatsMethodEnum::ADD_SERVICE => $this->openDialog(dialog: AddNewServiceDialog::class),
            ChatsMethodEnum::ALL_SERVICES => $this->openDialog(dialog: ChatServiceListDialog::class),
            ChatsMethodEnum::STATISTIC => $this->sendMessage(new ChatStatisticNotImplementedAlert()),
            ChatsMethodEnum::SETTING => $this->openDialog(dialog: ChatSettingsDialog::class),
            default => throw new ChatMethodNotFound(),
        };
    }
}

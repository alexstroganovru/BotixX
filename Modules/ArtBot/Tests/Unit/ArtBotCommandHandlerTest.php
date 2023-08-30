<?php

use Modules\ArtBot\Contracts\Service\Command\ChatsArtBotCommandHandlerContract;
use Modules\ArtBot\Data\Chats\GetChatRequest;
use Modules\ArtBot\Exceptions\Command\ChatsListIsEmpty;
use Modules\Bot\Services\BotManager;
use Modules\User\Enums\User\UserStatusEnum;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-bot', 'artbot', 'services', 'testNow');

beforeEach(function (): void {
    $this->botEntity = createArtBot();

    $this->user = createUser();
    $this->team = createTeamWithParticipant($this->user, role: TeamParticipantRoleEnum::OWNER);
    createTeamWithParticipant($this->user, role: TeamParticipantRoleEnum::OWNER);
    createTeamWithParticipant($this->user, role: TeamParticipantRoleEnum::ADMIN);
    createTeamWithParticipant($this->user, role: TeamParticipantRoleEnum::USER);

    $this->user->forceFill(['status' => UserStatusEnum::ACTIVE]);
    $this->team->forceFill(['status' => TeamStatusEnum::ACTIVE]);

    /** @var ChatsArtBotCommandHandlerContract $chatsService */
    $chatsService = BotManager::bot($this->botEntity)->commandHandler()->chats();
    $this->chatsCommand = $chatsService;
});

test('get a list of chats that the user can manage', function (): void {
    $chats = $this->chatsCommand->getChats($this->user);

    expect($chats)->toHaveCount(2);
});

test('error output if the user does not have chats for manage', function (): void {
    $this->chatsCommand->getChats(createUser());
})->throws(ChatsListIsEmpty::class);

test('get a chat that the user can manage bySlug/byIndex', function (): void {
    $chatId = $this->team->getKey();

    $chatBySlug = $this->chatsCommand->getChat($this->user, GetChatRequest::from(['slug' => $this->team->getSlug()]));
    $chatByIndex = $this->chatsCommand->getChat($this->user, GetChatRequest::from(['slug' => 0]));

    expect($chatBySlug->getKey())->toBe($chatId)
        ->and($chatByIndex->getKey())->toBe($chatId);
});

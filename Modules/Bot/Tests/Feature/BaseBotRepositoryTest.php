<?php

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotFound;

uses(Modules\Bot\Tests\TestCase::class);

uses()->group('module-bot', 'repositories');

beforeEach(function (): void {
    $this->baseBotRepository = app()->make(BaseBotRepositoryContract::class);
});

it('throw identification if the user is not a participant of this team', function (): void {
    $user = createUser();
    $team = createTeam();

    $this->baseBotRepository->identification($team, $user);
})->throws(TeamParticipantNotFound::class);

it('successful identification user', function (): void {
    $user = createUser();
    $team = createTeamWithParticipant($user);

    $teamResponse = $this->baseBotRepository->identification($team, $user);

    expect($teamResponse)->toBeInstanceOf(Team::class)
        ->and($teamResponse->getKey())->toBe($team->getKey())
        ->and($teamResponse->participant->user->getKey())->toBe($user->getKey());
});

it('successful identification and add of a participant to the team if he is not found', function (): void {
    $user = createUser();
    $team = createTeam();

    $teamResponse = $this->baseBotRepository->identificationAndAddParticipantIfNotFound($team, $user);

    expect($teamResponse)->toBeInstanceOf(Team::class)
        ->and($teamResponse->getKey())->toBe($team->getKey())
        ->and($teamResponse->participant->user->getKey())->toBe($user->getKey());
});

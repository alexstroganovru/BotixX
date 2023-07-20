<?php

use Modules\UserTeam\Services\Team\TeamManager;

uses(Modules\UserTeam\Tests\TestCase::class);

uses()->group('module-team', 'services');

beforeEach(function (): void {
    $this->teamEntity = createTeam();

    $this->teamService = TeamManager::team($this->teamEntity);
});

<?php

use Modules\User\Services\User\UserManager;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'services');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userService = UserManager::user($this->userEntity);
});

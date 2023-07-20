<?php

use Modules\Task\Services\Task\TaskManager;

uses(Modules\Task\Tests\TestCase::class);

uses()->group('module-services', 'services');

beforeEach(function (): void {
    $this->taskEntity = createTask();

    $this->taskService = TaskManager::task($this->taskEntity);
});

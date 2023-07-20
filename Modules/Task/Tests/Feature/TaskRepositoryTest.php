<?php

use Modules\Task\Contracts\Data\CreateTaskLongRequestContract;
use Modules\Task\Contracts\Data\CreateTaskRequestContract;
use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Data\Task\CreateTaskLongRequest;
use Modules\Task\Data\Task\CreateTaskRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskData;

uses(Modules\Task\Tests\TestCase::class);

uses()->group('module-task', 'repositories');

beforeEach(function (): void {
    $this->taskEntity = createTask();

    $this->taskRepository = app()->make(TaskRepositoryContract::class);
});

it('find task byId/byEntity', function (): void {
    $taskId = $this->taskEntity->getKey();

    $taskById = $this->taskRepository->findById($this->taskEntity->getKey());
    $taskByEntity = $this->taskRepository->findByEntity($this->taskEntity);

    expect($taskById->getKey())->toBe($taskId, message: 'Task byId is not found')
        ->and($taskByEntity->getKey())->toBe($taskId, message: 'Task byEntity is not found');
});

it('create new task [SHORT]', function (): void {
    $taskRequest = createTaskRequest();

    $taskEntity = $this->taskRepository->create($taskRequest);

    expect($taskEntity)->toBeInstanceOf(Task::class);
});

it('create new task [LONG]', function (): void {
    $taskLongRequest = createTaskLongRequest();

    $taskEntity = $this->taskRepository->createLong($taskLongRequest);

    expect($taskEntity)->toBeInstanceOf(Task::class);
});

function createTask(): Task
{
    return Task::factory()->create(makeTask());
}
function makeTask(): array
{
    return array_merge(Task::factory()->make()->toArray(), [
        'service_id' => createService()->getKey(),
    ]);
}
function makeTaskData(): array
{
    return TaskData::factory()->make()->toArray();
}

function createTaskRequest(): CreateTaskRequestContract
{
    return CreateTaskRequest::from(makeTask());
}
function createTaskLongRequest(): CreateTaskLongRequestContract
{
    $data = array_merge(makeTask(), makeTaskData());

    return CreateTaskLongRequest::from($data);
}

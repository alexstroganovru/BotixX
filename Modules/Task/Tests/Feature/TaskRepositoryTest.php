<?php

use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Data\Task\AddTaskLogRequest;
use Modules\Task\Data\Task\CreateTaskRequest;
use Modules\Task\Data\Task\CreateTaskWithDataRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskData;
use Modules\Task\Entities\TaskLog;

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

it('create new task', function (): void {
    $taskRequest = createTaskRequest();

    $taskEntity = $this->taskRepository->create($taskRequest);

    expect($taskEntity)->toBeInstanceOf(Task::class);
});

it('create new task with data', function (): void {
    $taskLongRequest = createTaskWithDataRequest();

    $taskEntity = $this->taskRepository->createWithData($taskLongRequest);

    expect($taskEntity)->toBeInstanceOf(Task::class);
});

it('add a new log to a task', function (): void {
    $taskLogRequest = addTaskLogRequest();

    $taskLogEntity = $this->taskRepository->addLog($this->taskEntity, $taskLogRequest);

    expect($taskLogEntity)->toBeInstanceOf(TaskLog::class);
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

function makeTaskWithData(): array
{
    return array_merge(makeTask(), makeTaskData());
}

function makeTaskLog(): array
{
    return TaskLog::factory()->make([
        'date' => [
            'endpoint' => fake()->url,
            'request' => fake()->words(random_int(1, 10)),
            'response' => fake()->words(random_int(1, 10)),
        ],
    ])->toArray();
}

function createTaskRequest(): CreateTaskRequest
{
    return CreateTaskRequest::from(makeTask());
}

function createTaskWithDataRequest(): CreateTaskWithDataRequest
{
    return CreateTaskWithDataRequest::from(makeTaskWithData());
}

function addTaskLogRequest(): AddTaskLogRequest
{
    return AddTaskLogRequest::from(makeTaskLog());
}

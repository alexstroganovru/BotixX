<?php

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Data\User\CreateUserWithDataRequest;
use Modules\User\Entities\User\User;
use Modules\User\Entities\User\UserData;
use Modules\User\Enums\User\UserStatusEnum;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('exists user byId/byEntity/byEmail/byPhone/byTelegram', function (): void {
    $existsById = $this->userRepository->existsById($this->userEntity->getKey());
    $existsByEntity = $this->userRepository->existsByEntity($this->userEntity);
    $existsByEmail = $this->userRepository->existsByEmail($this->userEntity->email);
    $existsByPhone = $this->userRepository->existsByPhone($this->userEntity->phone);
    $existsByTelegram = $this->userRepository->existsByTelegram($this->userEntity->telegram_id);

    expect($existsById)->toBe(true, message: 'User byId is not exists')
        ->and($existsByEntity)->toBe(true, message: 'User byEntity is not exists')
        ->and($existsByEmail)->toBe(true, message: 'User byEmail is not exists')
        ->and($existsByPhone)->toBe(true, message: 'User byPhone is not exists')
        ->and($existsByTelegram)->toBe(true, message: 'User byTelegram is not exists');
});

it('find user byId/byEntity/byEmail/byPhone/byTelegram', function (): void {
    $userId = $this->userEntity->getKey();

    $userById = $this->userRepository->findById($this->userEntity->getKey());
    $userByEntity = $this->userRepository->findByEntity($this->userEntity);
    $userByEmail = $this->userRepository->findByEmail($this->userEntity->email);
    $userByPhone = $this->userRepository->findByPhone($this->userEntity->phone);
    $userByTelegram = $this->userRepository->findByTelegram($this->userEntity->telegram_id);

    expect($userById->getKey())->toBe($userId, message: 'User byId is not found')
        ->and($userByEntity->getKey())->toBe($userId, message: 'User byEntity is not found')
        ->and($userByEmail->getKey())->toBe($userId, message: 'User byEmail is not found')
        ->and($userByPhone->getKey())->toBe($userId, message: 'User byPhone is not found')
        ->and($userByTelegram->getKey())->toBe($userId, message: 'User byTelegram is not found');
});

it('create new user', function (): void {
    $userRequest = createUserRequest();

    $userEntity = $this->userRepository->create($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->email->toBe($userRequest->email, message: 'Email is not the same')
        ->phone->toBe($userRequest->phone, message: 'Phone is not the same')
        ->telegram_id->toBe($userRequest->telegram_id, message: 'Telegram is not the same');
});

it('create new user with data', function (): void {
    $userRequest = createUserWithDataRequest();

    $userEntity = $this->userRepository->createWithData($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->email->toBe($userRequest->email, message: 'Email is not the same')
        ->phone->toBe($userRequest->phone, message: 'Phone is not the same')
        ->telegram_id->toBe($userRequest->telegram_id, message: 'Telegram is not the same');
});

it('successfully change all user statuses', function (): void {
    $user = createUser();

    $this->userRepository->changeStatusToQueue($user);
    expect($user->status)->toBe(UserStatusEnum::QUEUE);

    $this->userRepository->changeStatusToProcessing($user);
    expect($user->status)->toBe(UserStatusEnum::PROCESSING);

    $this->userRepository->changeStatusToActive($user);
    expect($user->status)->toBe(UserStatusEnum::ACTIVE);

    $this->userRepository->changeStatusToPaused($user);
    expect($user->status)->toBe(UserStatusEnum::PAUSED);

    $this->userRepository->changeStatusToStopped($user);
    expect($user->status)->toBe(UserStatusEnum::STOPPED);

    $this->userRepository->changeStatusToFailed($user);
    expect($user->status)->toBe(UserStatusEnum::FAILED);

    $this->userRepository->changeStatusToBlocked($user);
    expect($user->status)->toBe(UserStatusEnum::BLOCKED);

    $this->userRepository->changeStatusToClosed($user);
    expect($user->status)->toBe(UserStatusEnum::CLOSED);
});

function createUser(): User
{
    return User::factory()->has(UserData::factory(), 'data')->create(makeUser());
}

function makeUser(): array
{
    return User::factory()->make()->toArray();
}

function makeUserData(): array
{
    return UserData::factory()->make()->toArray();
}

function makeUserWithData(): array
{
    return array_merge(makeUser(), makeUserData());
}

function createUserRequest(): CreateUserRequest
{
    return CreateUserRequest::from(makeUser());
}

function createUserWithDataRequest(): CreateUserWithDataRequest
{
    return CreateUserWithDataRequest::from(makeUserWithData());
}

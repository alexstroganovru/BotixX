<?php

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Data\User\CreateUserWithDataRequest;
use Modules\User\Entities\User\User;
use Modules\User\Entities\User\UserData;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('find user byId/byEntity', function (): void {
    $userId = $this->userEntity->getKey();

    $userById = $this->userRepository->findById($this->userEntity->getKey());
    $userByEntity = $this->userRepository->findByEntity($this->userEntity);

    expect($userById->getKey())->toBe($userId, message: 'User byId is not found')
        ->and($userByEntity->getKey())->toBe($userId, message: 'User byEntity is not found');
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

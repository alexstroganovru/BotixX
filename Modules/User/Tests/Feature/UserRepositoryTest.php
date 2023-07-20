<?php

use Modules\User\Contracts\Data\CreateUserRequestContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\CreateUserByEmailRequest;
use Modules\User\Data\User\CreateUserByPhoneRequest;
use Modules\User\Data\User\CreateUserByTelegramRequest;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Entities\User;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('find user byId/byEntity byTelegramId/byPhone/byEmail', function (): void {
    $userId = $this->userEntity->getKey();

    $userById = $this->userRepository->findById($this->userEntity->getKey());
    $userByEntity = $this->userRepository->findByEntity($this->userEntity);
    $userByTelegramId = $this->userRepository->findByTelegramId($this->userEntity->telegram_id);
    $userByPhone = $this->userRepository->findByPhone($this->userEntity->phone);
    $userByEmail = $this->userRepository->findByEmail($this->userEntity->email);

    expect($userById->getKey())->toBe($userId, message: 'User byId is not found')
        ->and($userByEntity->getKey())->toBe($userId, message: 'User byEntity is not found')
        ->and($userByTelegramId->getKey())->toBe($userId, message: 'User byTelegramId is not found')
        ->and($userByPhone->getKey())->toBe($userId, message: 'User byPhone is not found')
        ->and($userByEmail->getKey())->toBe($userId, message: 'User byEmail is not found');
});

it('create new user', function (): void {
    $userRequest = createUserRequest();

    $userEntity = $this->userRepository->create($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->email->toBe($userRequest->email, message: 'Email is not the same')
        ->phone->toBe($userRequest->phone, message: 'Phone is not the same')
        ->telegram_id->toBe($userRequest->telegram_id, message: 'Telegram is not the same');
});

it('create new user by Telegram', function (): void {
    $userRequest = createUserByTelegramRequest();

    $userEntity = $this->userRepository->create($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->telegram_id->toBe($userRequest->telegram_id, message: 'Telegram is not the same');
});

it('create new user by Phone', function (): void {
    $userRequest = createUserByPhoneRequest();

    $userEntity = $this->userRepository->create($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->phone->toBe($userRequest->phone, message: 'Phone is not the same');
});

it('create new user by Email', function (): void {
    $userRequest = createUserByEmailRequest();

    $userEntity = $this->userRepository->create($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->email->toBe($userRequest->email, message: 'Email is not the same');
});

function createUser(): User
{
    return User::factory()->create(makeUser());
}
function makeUser(): array
{
    return User::factory()->make()->toArray();
}

function createUserRequest(): CreateUserRequestContract
{
    return CreateUserRequest::from(makeUser());
}
function createUserByTelegramRequest(): CreateUserRequestContract
{
    return CreateUserByTelegramRequest::from(makeUser());
}
function createUserByPhoneRequest(): CreateUserRequestContract
{
    return CreateUserByPhoneRequest::from(makeUser());
}
function createUserByEmailRequest(): CreateUserRequestContract
{
    return CreateUserByEmailRequest::from(makeUser());
}

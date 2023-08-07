<?php

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('exists user by Telegram', function (): void {
    $exists = $this->userRepository->existsByTelegram($this->userEntity->telegram_id);

    expect($exists)->toBe(true, message: 'User byTelegram is not exists');
});

it('find user by Telegram', function (): void {
    $userId = $this->userEntity->getKey();

    $userByTelegramId = $this->userRepository->findByTelegram($this->userEntity->telegram_id);

    expect($userByTelegramId->getKey())->toBe($userId, message: 'User by Telegram is not found');
});

it('create new user by Telegram', function (): void {
    $userRequest = createUserByTelegramRequest();

    $userEntity = $this->userRepository->createByTelegram($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->telegram_id->toBe($userRequest->telegram_id, message: 'Telegram is not the same');
});

it('create new user with data by Telegram', function (): void {
    $userRequest = createUserWithDataByTelegramRequest();

    $userEntity = $this->userRepository->createWithDataByTelegram($userRequest);

    expect($userEntity)->toBeInstanceOf(User::class)
        ->telegram_id->toBe((string) $userRequest->telegram_id, message: 'Telegram is not the same');
});

function createUserByTelegramRequest(): CreateUserByTelegramRequest
{
    return CreateUserByTelegramRequest::from(makeUser());
}

function createUserWithDataByTelegramRequest(): CreateUserWithDataByTelegramRequest
{
    return CreateUserWithDataByTelegramRequest::from(makeUserWithData());
}
